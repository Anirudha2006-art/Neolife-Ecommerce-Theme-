<?php
/**
 * Live Shiprocket PIN Code Serviceability & "Check Location" Module
 *
 * Fetches real-time delivery availability, estimated delivery date (ETD),
 * courier partners, freight charges, and COD eligibility directly from the
 * official Shiprocket External API (`apiv2.shiprocket.in`).
 *
 * Security & Honesty Safeguards:
 * - Credentials stay strictly server-side (wp-config.php constants or WP Admin
 *   options). Passwords and JWT tokens are NEVER sent to the browser.
 * - Zero fabricated delivery dates, fake rates, or guessed serviceability.
 * - Nonce verification, strict 6-digit Indian PIN regex, per-IP rate limiting,
 *   15-minute transient caching, and full output escaping on every field.
 *
 * @package NeoLife_Ayurveda
 * @version 2.22.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NEOLIFE_SR_TOKEN_TRANSIENT  = 'neolife_sr_jwt_v1';
const NEOLIFE_SR_API_BASE         = 'https://apiv2.shiprocket.in/v1/external';
const NEOLIFE_POSTAL_API_BASE     = 'https://api.postalpincode.in/pincode/';

/**
 * Retrieve Shiprocket API email strictly on the server.
 */
function neolife_sr_get_email(): string {
	if ( defined( 'NEOLIFE_SHIPROCKET_EMAIL' ) && is_string( NEOLIFE_SHIPROCKET_EMAIL ) && '' !== trim( NEOLIFE_SHIPROCKET_EMAIL ) ) {
		return sanitize_email( trim( NEOLIFE_SHIPROCKET_EMAIL ) );
	}
	return sanitize_email( trim( (string) get_option( 'neolife_shiprocket_email', '' ) ) );
}

/**
 * Retrieve Shiprocket API password strictly on the server.
 */
function neolife_sr_get_password(): string {
	if ( defined( 'NEOLIFE_SHIPROCKET_PASSWORD' ) && is_string( NEOLIFE_SHIPROCKET_PASSWORD ) && '' !== trim( NEOLIFE_SHIPROCKET_PASSWORD ) ) {
		return (string) NEOLIFE_SHIPROCKET_PASSWORD;
	}
	return (string) get_option( 'neolife_shiprocket_password', '' );
}

/**
 * Retrieve origin/pickup 6-digit Indian PIN code.
 * Falls back cleanly to WooCommerce Store Address postcode when unset.
 */
function neolife_sr_get_pickup_pincode(): string {
	$candidates = [];
	if ( defined( 'NEOLIFE_SHIPROCKET_PICKUP_PIN' ) ) {
		$candidates[] = (string) NEOLIFE_SHIPROCKET_PICKUP_PIN;
	}
	$candidates[] = (string) get_option( 'neolife_shiprocket_pickup_pincode', '' );
	$candidates[] = (string) get_option( 'woocommerce_store_postcode', '' );

	foreach ( $candidates as $raw ) {
		$clean = preg_replace( '/\D/', '', $raw ) ?? '';
		if ( 1 === preg_match( '/^[1-9][0-9]{5}$/', $clean ) ) {
			return $clean;
		}
	}
	return '';
}

/**
 * Determine whether live Shiprocket API credentials + pickup PIN are configured.
 */
function neolife_sr_is_configured(): bool {
	if ( defined( 'NEOLIFE_SHIPROCKET_TOKEN' ) && is_string( NEOLIFE_SHIPROCKET_TOKEN ) && '' !== trim( NEOLIFE_SHIPROCKET_TOKEN ) ) {
		return '' !== neolife_sr_get_pickup_pincode();
	}
	return '' !== neolife_sr_get_email()
		&& '' !== neolife_sr_get_password()
		&& '' !== neolife_sr_get_pickup_pincode();
}

/**
 * Obtain a cached Shiprocket JWT bearer token (valid ~10 days; cached 8 days).
 *
 * @param bool $force_refresh Force a fresh login request to Shiprocket.
 * @return string|WP_Error
 */
function neolife_sr_get_token( bool $force_refresh = false ) {
	if ( defined( 'NEOLIFE_SHIPROCKET_TOKEN' ) && is_string( NEOLIFE_SHIPROCKET_TOKEN ) && '' !== trim( NEOLIFE_SHIPROCKET_TOKEN ) ) {
		return trim( NEOLIFE_SHIPROCKET_TOKEN );
	}

	if ( ! $force_refresh ) {
		$cached = get_transient( NEOLIFE_SR_TOKEN_TRANSIENT );
		if ( is_string( $cached ) && '' !== $cached ) {
			return $cached;
		}
	}

	$email = neolife_sr_get_email();
	$pass  = neolife_sr_get_password();
	if ( '' === $email || '' === $pass ) {
		return new WP_Error(
			'neolife_sr_unconfigured',
			__( 'Shiprocket API credentials are not configured yet.', 'neolife-ayurveda' )
		);
	}

	$response = wp_remote_post(
		NEOLIFE_SR_API_BASE . '/auth/login',
		[
			'timeout'   => 10,
			'sslverify' => true,
			'headers'   => [
				'Content-Type' => 'application/json',
				'Accept'       => 'application/json',
			],
			'body'      => wp_json_encode(
				[
					'email'    => $email,
					'password' => $pass,
				]
			),
		]
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error(
			'neolife_sr_auth_network',
			__( 'Could not reach Shiprocket authentication service. Please try again.', 'neolife-ayurveda' )
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || ! is_array( $body ) || empty( $body['token'] ) || ! is_string( $body['token'] ) ) {
		$msg = ( is_array( $body ) && ! empty( $body['message'] ) )
			? sanitize_text_field( (string) $body['message'] )
			: __( 'Shiprocket authentication failed. Please verify your API user email and password.', 'neolife-ayurveda' );
		return new WP_Error( 'neolife_sr_auth_failed', $msg );
	}

	$token = trim( $body['token'] );
	set_transient( NEOLIFE_SR_TOKEN_TRANSIENT, $token, 8 * DAY_IN_SECONDS );
	return $token;
}

/**
 * Fetch real City/District & State name for a validated 6-digit Indian PIN code
 * via India Post's public lookup API (cached 7 days). Strictly informational;
 * never overrides Shiprocket serviceability.
 *
 * @return array{city: string, state: string}
 */
function neolife_sr_lookup_india_post_location( string $pincode ): array {
	$empty = [
		'city'  => '',
		'state' => '',
	];
	if ( 1 !== preg_match( '/^[1-9][0-9]{5}$/', $pincode ) ) {
		return $empty;
	}

	$cache_key = 'neolife_pin_loc_' . $pincode;
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) && isset( $cached['city'], $cached['state'] ) ) {
		return [
			'city'  => sanitize_text_field( (string) $cached['city'] ),
			'state' => sanitize_text_field( (string) $cached['state'] ),
		];
	}

	$response = wp_remote_get(
		NEOLIFE_POSTAL_API_BASE . rawurlencode( $pincode ),
		[
			'timeout'   => 3,
			'sslverify' => true,
			'headers'   => [ 'Accept' => 'application/json' ],
		]
	);
	if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
		return $empty;
	}

	$json = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( ! is_array( $json ) || empty( $json[0]['Status'] ) || 'Success' !== $json[0]['Status'] || empty( $json[0]['PostOffice'][0] ) ) {
		return $empty;
	}

	$po    = $json[0]['PostOffice'][0];
	$city  = sanitize_text_field( (string) ( $po['District'] ?? ( $po['Name'] ?? '' ) ) );
	$state = sanitize_text_field( (string) ( $po['State'] ?? '' ) );
	$out   = [
		'city'  => $city,
		'state' => $state,
	];

	if ( '' !== $city || '' !== $state ) {
		set_transient( $cache_key, $out, 7 * DAY_IN_SECONDS );
	}
	return $out;
}

/**
 * Call Shiprocket `/courier/serviceability/` endpoint with automatic single retry on 401.
 *
 * @return array<int, array<string, mixed>>|WP_Error List of raw courier rows from Shiprocket.
 */
function neolife_sr_call_serviceability_api(
	string $pickup_pin,
	string $delivery_pin,
	float $weight_kg,
	int $cod,
	bool $is_retry = false
) {
	$token = neolife_sr_get_token( $is_retry );
	if ( is_wp_error( $token ) ) {
		return $token;
	}

	$url = add_query_arg(
		[
			'pickup_postcode'   => $pickup_pin,
			'delivery_postcode' => $delivery_pin,
			'weight'            => number_format( max( 0.1, $weight_kg ), 2, '.', '' ),
			'cod'               => $cod ? 1 : 0,
		],
		NEOLIFE_SR_API_BASE . '/courier/serviceability/'
	);

	$response = wp_remote_get(
		$url,
		[
			'timeout'   => 10,
			'sslverify' => true,
			'headers'   => [
				'Authorization' => 'Bearer ' . $token,
				'Content-Type'  => 'application/json',
				'Accept'        => 'application/json',
			],
		]
	);

	if ( is_wp_error( $response ) ) {
		return new WP_Error(
			'neolife_sr_network',
			__( 'Unable to contact Shiprocket right now. Please try again in a moment.', 'neolife-ayurveda' )
		);
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 401 === $code && ! $is_retry && ! defined( 'NEOLIFE_SHIPROCKET_TOKEN' ) ) {
		delete_transient( NEOLIFE_SR_TOKEN_TRANSIENT );
		return neolife_sr_call_serviceability_api( $pickup_pin, $delivery_pin, $weight_kg, $cod, true );
	}

	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );
	if ( 200 !== $code || ! is_array( $body ) ) {
		$msg = ( is_array( $body ) && ! empty( $body['message'] ) )
			? sanitize_text_field( (string) $body['message'] )
			: __( 'Shiprocket could not verify this PIN code right now.', 'neolife-ayurveda' );
		return new WP_Error( 'neolife_sr_api_error', $msg );
	}

	// Shiprocket returns status=404 inside 200 JSON when a PIN is unserviceable.
	if ( isset( $body['status'] ) && 200 !== (int) $body['status'] ) {
		return [];
	}

	$couriers = $body['data']['available_courier_companies'] ?? [];
	return is_array( $couriers ) ? $couriers : [];
}

/**
 * Resolve shipment weight (kg) from an optional WooCommerce product ID.
 */
function neolife_sr_resolve_weight( int $product_id ): float {
	if ( $product_id > 0 && class_exists( 'WooCommerce' ) && function_exists( 'wc_get_product' ) ) {
		$product = wc_get_product( $product_id );
		if ( $product instanceof WC_Product ) {
			$raw = (float) $product->get_weight();
			if ( $raw > 0 ) {
				// Convert to kg when store weight unit differs.
				$unit = strtolower( (string) get_option( 'woocommerce_weight_unit', 'kg' ) );
				if ( 'g' === $unit ) {
					$raw /= 1000;
				} elseif ( 'lbs' === $unit ) {
					$raw *= 0.453592;
				} elseif ( 'oz' === $unit ) {
					$raw *= 0.0283495;
				}
				return max( 0.1, round( $raw, 2 ) );
			}
		}
	}
	$default_w = (float) get_option( 'neolife_shiprocket_default_weight', 0.5 );
	return $default_w > 0 ? max( 0.1, round( $default_w, 2 ) ) : 0.5;
}

/**
 * Perform full live Shiprocket serviceability lookup with transient caching.
 *
 * @return array<string, mixed>|WP_Error
 */
function neolife_sr_check_pincode_live( string $delivery_pin, float $weight_kg = 0.5, bool $bypass_cache = false ) {
	$delivery_pin = preg_replace( '/\D/', '', $delivery_pin ) ?? '';
	if ( 1 !== preg_match( '/^[1-9][0-9]{5}$/', $delivery_pin ) ) {
		return new WP_Error(
			'neolife_invalid_pin',
			__( 'Please enter a valid 6-digit Indian PIN code (e.g. 576101).', 'neolife-ayurveda' )
		);
	}

	$pickup_pin = neolife_sr_get_pickup_pincode();
	$weight_kg  = max( 0.1, round( $weight_kg, 2 ) );
	$cache_key  = 'neolife_sr_pin_' . md5( $pickup_pin . '|' . $delivery_pin . '|' . $weight_kg );

	if ( ! $bypass_cache ) {
		$cached = get_transient( $cache_key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	// 1. Check COD-enabled couriers first (covers most dual COD + Prepaid partners).
	$cod_couriers = neolife_sr_call_serviceability_api( $pickup_pin, $delivery_pin, $weight_kg, 1 );
	if ( is_wp_error( $cod_couriers ) ) {
		return $cod_couriers;
	}

	$cod_available     = ! empty( $cod_couriers );
	$all_couriers      = $cod_couriers;
	$prepaid_available = ! empty( $cod_couriers );

	// 2. If no COD couriers returned, verify Prepaid-only serviceability accurately.
	if ( empty( $all_couriers ) ) {
		$prepaid_couriers = neolife_sr_call_serviceability_api( $pickup_pin, $delivery_pin, $weight_kg, 0 );
		if ( is_wp_error( $prepaid_couriers ) ) {
			return $prepaid_couriers;
		}
		$all_couriers      = $prepaid_couriers;
		$prepaid_available = ! empty( $prepaid_couriers );
	}

	// Enrich with real City/State from India Post (informational display only).
	$location = neolife_sr_lookup_india_post_location( $delivery_pin );

	if ( empty( $all_couriers ) ) {
		$result = [
			'configured'        => true,
			'serviceable'       => false,
			'pincode'           => $delivery_pin,
			'pickup_pincode'    => $pickup_pin,
			'city'              => $location['city'],
			'state'             => $location['state'],
			'cod_available'     => false,
			'prepaid_available' => false,
			'etd'               => '',
			'etd_days'          => '',
			'lowest_rate'       => null,
			'courier_count'     => 0,
			'recommended'       => null,
			'couriers'          => [],
			'weight_kg'         => $weight_kg,
			'checked_at'        => wp_date( 'd M Y, h:i A' ),
			'source'            => 'shiprocket_live',
			'message'           => __( 'This PIN code is currently not serviceable via our active Shiprocket courier partners.', 'neolife-ayurveda' ),
		];
		set_transient( $cache_key, $result, 10 * MINUTE_IN_SECONDS );
		return $result;
	}

	// Normalize courier rows strictly from Shiprocket's real JSON response.
	$normalized = [];
	foreach ( $all_couriers as $row ) {
		if ( ! is_array( $row ) ) {
			continue;
		}
		$name = sanitize_text_field( (string) ( $row['courier_name'] ?? '' ) );
		if ( '' === $name ) {
			continue;
		}
		$rate = isset( $row['rate'] ) && is_numeric( $row['rate'] ) ? round( (float) $row['rate'], 2 ) : null;
		$days_raw = isset( $row['estimated_delivery_days'] ) ? sanitize_text_field( (string) $row['estimated_delivery_days'] ) : '';
		$etd_raw  = isset( $row['etd'] ) ? sanitize_text_field( (string) $row['etd'] ) : '';
		$etd_fmt  = $etd_raw;
		if ( '' !== $etd_raw ) {
			$ts = strtotime( $etd_raw );
			if ( false !== $ts ) {
				$etd_fmt = wp_date( 'D, d M Y', $ts );
			}
		}
		$is_cod = ! empty( $row['cod'] ) && ( 1 === (int) $row['cod'] || true === $row['cod'] );
		$is_air = ! empty( $row['air'] ) && ( 1 === (int) $row['air'] || true === $row['air'] );
		$rating = isset( $row['rating'] ) && is_numeric( $row['rating'] ) ? round( (float) $row['rating'], 1 ) : null;

		$normalized[] = [
			'name'     => $name,
			'rate'     => $rate,
			'cod'      => $is_cod,
			'mode'     => $is_air ? 'Air' : 'Surface',
			'rating'   => $rating,
			'etd'      => $etd_fmt,
			'etd_days' => $days_raw,
			'sort_days'=> is_numeric( $days_raw ) ? (int) $days_raw : ( preg_match( '/\d+/', $days_raw, $m ) ? (int) $m[0] : 99 ),
		];
	}

	// Sort couriers by fastest estimated delivery days, then lowest freight rate.
	usort(
		$normalized,
		static function ( array $a, array $b ): int {
			if ( $a['sort_days'] !== $b['sort_days'] ) {
				return $a['sort_days'] <=> $b['sort_days'];
			}
			$ra = $a['rate'] ?? 99999.0;
			$rb = $b['rate'] ?? 99999.0;
			return $ra <=> $rb;
		}
	);

	$lowest_rate = null;
	foreach ( $normalized as $c ) {
		if ( null !== $c['rate'] && ( null === $lowest_rate || $c['rate'] < $lowest_rate ) ) {
			$lowest_rate = $c['rate'];
		}
		if ( $c['cod'] ) {
			$cod_available = true;
		}
	}

	$top_couriers = [];
	foreach ( array_slice( $normalized, 0, 3 ) as $c ) {
		unset( $c['sort_days'] );
		$top_couriers[] = $c;
	}

	$recommended = ! empty( $top_couriers ) ? $top_couriers[0] : null;
	$etd_display = $recommended ? $recommended['etd'] : '';
	$days_disp   = $recommended ? $recommended['etd_days'] : '';

	$result = [
		'configured'        => true,
		'serviceable'       => true,
		'pincode'           => $delivery_pin,
		'pickup_pincode'    => $pickup_pin,
		'city'              => $location['city'],
		'state'             => $location['state'],
		'cod_available'     => $cod_available,
		'prepaid_available' => $prepaid_available,
		'etd'               => $etd_display,
		'etd_days'          => $days_disp,
		'lowest_rate'       => $lowest_rate,
		'courier_count'     => count( $normalized ),
		'recommended'       => $recommended,
		'couriers'          => $top_couriers,
		'weight_kg'         => $weight_kg,
		'checked_at'        => wp_date( 'd M Y, h:i A' ),
		'source'            => 'shiprocket_live',
		'message'           => $cod_available
			? __( 'Delivery available with Cash on Delivery & Prepaid options.', 'neolife-ayurveda' )
			: __( 'Delivery available for Prepaid orders (UPI, Cards & Net Banking).', 'neolife-ayurveda' ),
	];

	set_transient( $cache_key, $result, 15 * MINUTE_IN_SECONDS );
	return $result;
}

/**
 * Public AJAX endpoint: `wp_ajax_neolife_check_pincode` / `wp_ajax_nopriv_neolife_check_pincode`.
 */
function neolife_ajax_check_pincode(): void {
	check_ajax_referer( 'neolife_storefront_nonce', 'nonce' );

	$raw_pin    = isset( $_POST['pincode'] ) ? wp_unslash( (string) $_POST['pincode'] ) : ( isset( $_GET['pincode'] ) ? wp_unslash( (string) $_GET['pincode'] ) : '' );
	$pincode    = preg_replace( '/\D/', '', $raw_pin ) ?? '';
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : ( isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0 );

	if ( 1 !== preg_match( '/^[1-9][0-9]{5}$/', $pincode ) ) {
		wp_send_json_error(
			[
				'code'    => 'invalid_pincode',
				'message' => __( 'Please enter a valid 6-digit Indian PIN code (e.g. 576101).', 'neolife-ayurveda' ),
			],
			400
		);
	}

	// Lightweight per-IP rate limiting (25 requests / 60s) to protect Shiprocket API quota.
	$ip_raw   = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) wp_unslash( $_SERVER['REMOTE_ADDR'] ) : 'unknown';
	$rate_key = 'neolife_sr_rl_' . md5( $ip_raw );
	$hits     = (int) get_transient( $rate_key );
	if ( $hits >= 25 ) {
		wp_send_json_error(
			[
				'code'    => 'rate_limited',
				'message' => __( 'Too many PIN checks. Please wait a minute and try again.', 'neolife-ayurveda' ),
			],
			429
		);
	}
	set_transient( $rate_key, $hits + 1, MINUTE_IN_SECONDS );

	// Honest response when Shiprocket API credentials are not yet connected.
	if ( ! neolife_sr_is_configured() ) {
		$location = neolife_sr_lookup_india_post_location( $pincode );
		wp_send_json_success(
			[
				'configured'  => false,
				'serviceable' => null,
				'pincode'     => $pincode,
				'city'        => $location['city'],
				'state'       => $location['state'],
				'message'     => __( 'Live Shiprocket courier rates will be enabled once the store connects its Shiprocket API user under Appearance → Shiprocket PIN Check. Full delivery verification runs at checkout.', 'neolife-ayurveda' ),
			]
		);
	}

	$weight_kg = neolife_sr_resolve_weight( $product_id );
	$result    = neolife_sr_check_pincode_live( $pincode, $weight_kg );
	if ( is_wp_error( $result ) ) {
		wp_send_json_error(
			[
				'code'    => $result->get_error_code(),
				'message' => $result->get_error_message(),
			],
			502
		);
	}

	wp_send_json_success( $result );
}
add_action( 'wp_ajax_neolife_check_pincode', 'neolife_ajax_check_pincode' );
add_action( 'wp_ajax_nopriv_neolife_check_pincode', 'neolife_ajax_check_pincode' );

/**
 * Render the reusable attractive Check Location / Delivery PIN card markup.
 *
 * @param array{context?: string, product_id?: int, compact?: bool, heading?: string} $args Options.
 */
function neolife_render_pincode_checker_widget( array $args = [] ): string {
	$context    = isset( $args['context'] ) ? sanitize_html_class( (string) $args['context'] ) : 'pdp';
	$product_id = isset( $args['product_id'] ) ? absint( $args['product_id'] ) : 0;
	$compact    = ! empty( $args['compact'] );
	$heading    = isset( $args['heading'] ) && '' !== trim( (string) $args['heading'] )
		? (string) $args['heading']
		: __( 'Check Delivery & Location', 'neolife-ayurveda' );
	$input_id   = 'nl-pin-input-' . $context . '-' . ( $product_id > 0 ? $product_id : 'global' );
	$is_live    = neolife_sr_is_configured();

	ob_start();
	?>
	<div
		class="nl-pin-card nl-pin-card--<?php echo esc_attr( $context ); ?><?php echo $compact ? ' is-compact' : ''; ?>"
		data-nl-pin-widget
		data-product-id="<?php echo esc_attr( (string) $product_id ); ?>"
		data-context="<?php echo esc_attr( $context ); ?>"
	>
		<div class="nl-pin-card__head">
			<span class="nl-pin-card__icon" aria-hidden="true">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
					<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
					<circle cx="12" cy="10" r="3"></circle>
				</svg>
			</span>
			<div class="nl-pin-card__titles">
				<label class="nl-pin-card__title" for="<?php echo esc_attr( $input_id ); ?>">
					<?php echo esc_html( $heading ); ?>
				</label>
				<span class="nl-pin-card__sub">
					<?php
					echo $is_live
						? esc_html__( 'Live Shiprocket courier availability, ETD & COD check', 'neolife-ayurveda' )
						: esc_html__( 'Enter your 6-digit Indian PIN code to check delivery location', 'neolife-ayurveda' );
					?>
				</span>
			</div>
			<?php if ( $is_live ) : ?>
				<span class="nl-pin-card__live" title="<?php esc_attr_e( 'Connected to Shiprocket API', 'neolife-ayurveda' ); ?>">
					<span class="nl-pin-card__pulse" aria-hidden="true"></span>
					<?php esc_html_e( 'Live', 'neolife-ayurveda' ); ?>
				</span>
			<?php endif; ?>
		</div>

		<form class="nl-pin-form" data-nl-pin-form novalidate>
			<div class="nl-pin-input-wrap">
				<input
					id="<?php echo esc_attr( $input_id ); ?>"
					type="text"
					inputmode="numeric"
					maxlength="6"
					pattern="[1-9][0-9]{5}"
					autocomplete="postal-code"
					class="nl-pin-input"
					data-nl-pin-input
					placeholder="<?php esc_attr_e( 'Enter 6-digit PIN (e.g. 576101)', 'neolife-ayurveda' ); ?>"
					aria-describedby="<?php echo esc_attr( $input_id ); ?>-result"
				>
				<button type="button" class="nl-pin-clear" data-nl-pin-clear aria-label="<?php esc_attr_e( 'Clear PIN code', 'neolife-ayurveda' ); ?>" hidden>&times;</button>
			</div>
			<button type="submit" class="nl-pin-submit" data-nl-pin-submit>
				<span class="nl-pin-submit__label"><?php esc_html_e( 'Check', 'neolife-ayurveda' ); ?></span>
				<span class="nl-pin-submit__spinner" aria-hidden="true"></span>
			</button>
		</form>

		<div
			id="<?php echo esc_attr( $input_id ); ?>-result"
			class="nl-pin-result"
			data-nl-pin-result
			role="status"
			aria-live="polite"
			hidden
		></div>

		<?php if ( ! $compact ) : ?>
			<div class="nl-pin-card__foot">
				<span class="nl-pin-card__hint">
					<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<rect x="1" y="3" width="15" height="13"></rect>
						<polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
						<circle cx="5.5" cy="18.5" r="2.5"></circle>
						<circle cx="18.5" cy="18.5" r="2.5"></circle>
					</svg>
					<?php esc_html_e( 'Free Pan-India shipping on orders above ₹999', 'neolife-ayurveda' ); ?>
				</span>
			</div>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Shortcode `[neolife_pincode_checker]` for any WordPress or Elementor page.
 *
 * @param array<string, mixed>|string $atts Shortcode attributes.
 */
function neolife_pincode_checker_shortcode( $atts = [] ): string {
	$parsed = shortcode_atts(
		[
			'context' => 'shortcode',
			'heading' => __( 'Check Delivery Availability Across India', 'neolife-ayurveda' ),
		],
		is_array( $atts ) ? $atts : [],
		'neolife_pincode_checker'
	);
	return neolife_render_pincode_checker_widget(
		[
			'context' => (string) $parsed['context'],
			'heading' => (string) $parsed['heading'],
		]
	);
}
add_shortcode( 'neolife_pincode_checker', 'neolife_pincode_checker_shortcode' );

/**
 * Render global Check Location modal once in the footer so the header trigger works everywhere.
 */
function neolife_render_pincode_modal(): void {
	?>
	<div id="nl-pincode-modal" class="nl-pin-modal" role="dialog" aria-modal="true" aria-labelledby="nl-pin-modal-title" aria-hidden="true">
		<div class="nl-pin-modal__dialog">
			<div class="nl-pin-modal__banner">
				<div class="nl-pin-modal__banner-copy">
					<span class="nl-pin-modal__eyebrow"><?php esc_html_e( 'Pan-India Shipping', 'neolife-ayurveda' ); ?></span>
					<h2 id="nl-pin-modal-title" class="nl-pin-modal__title"><?php esc_html_e( 'Select Delivery Location', 'neolife-ayurveda' ); ?></h2>
					<p class="nl-pin-modal__desc"><?php esc_html_e( 'Verify real Shiprocket courier availability, estimated arrival date, and Cash on Delivery eligibility for your PIN code.', 'neolife-ayurveda' ); ?></p>
				</div>
				<button type="button" class="nl-pin-modal__close" data-nl-pin-close aria-label="<?php esc_attr_e( 'Close location checker', 'neolife-ayurveda' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
						<line x1="18" y1="6" x2="6" y2="18"></line>
						<line x1="6" y1="6" x2="18" y2="18"></line>
					</svg>
				</button>
			</div>
			<div class="nl-pin-modal__body">
				<?php
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all output.
				echo neolife_render_pincode_checker_widget(
					[
						'context' => 'modal',
						'heading' => __( 'Enter Your 6-Digit PIN Code', 'neolife-ayurveda' ),
					]
				);
				?>
			</div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'neolife_render_pincode_modal', 22 );

/**
 * Show compact Check Location card on WooCommerce Cart totals area.
 */
function neolife_wc_cart_pincode_checker(): void {
	if ( ! is_cart() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all output.
	echo neolife_render_pincode_checker_widget(
		[
			'context' => 'cart',
			'compact' => true,
			'heading' => __( 'Check Delivery to Your PIN Code', 'neolife-ayurveda' ),
		]
	);
}
add_action( 'woocommerce_before_cart_totals', 'neolife_wc_cart_pincode_checker', 8 );

/**
 * Register WP Admin settings screen: Appearance → Shiprocket PIN Check.
 */
function neolife_sr_register_admin_page(): void {
	add_theme_page(
		__( 'Shiprocket PIN Check Settings', 'neolife-ayurveda' ),
		__( 'Shiprocket PIN Check', 'neolife-ayurveda' ),
		'manage_options',
		'neolife-shiprocket-pin',
		'neolife_sr_render_admin_page'
	);
}
add_action( 'admin_menu', 'neolife_sr_register_admin_page' );

/**
 * Render Appearance → Shiprocket PIN Check admin configuration & connection tester.
 */
function neolife_sr_render_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice_type = '';
	$notice_msg  = '';
	$test_result = null;

	// Handle form save.
	if ( isset( $_POST['neolife_sr_save'] ) && check_admin_referer( 'neolife_sr_settings_action', 'neolife_sr_settings_nonce' ) ) {
		$email = isset( $_POST['neolife_shiprocket_email'] ) ? sanitize_email( wp_unslash( (string) $_POST['neolife_shiprocket_email'] ) ) : '';
		$pass  = isset( $_POST['neolife_shiprocket_password'] ) ? (string) wp_unslash( (string) $_POST['neolife_shiprocket_password'] ) : '';
		$pin   = isset( $_POST['neolife_shiprocket_pickup_pincode'] ) ? ( preg_replace( '/\D/', '', wp_unslash( (string) $_POST['neolife_shiprocket_pickup_pincode'] ) ) ?? '' ) : '';
		$wt    = isset( $_POST['neolife_shiprocket_default_weight'] ) ? (float) wp_unslash( (string) $_POST['neolife_shiprocket_default_weight'] ) : 0.5;

		update_option( 'neolife_shiprocket_email', $email, false );
		if ( '' !== trim( $pass ) ) {
			update_option( 'neolife_shiprocket_password', $pass, false );
			delete_transient( NEOLIFE_SR_TOKEN_TRANSIENT );
		}
		if ( '' === $pin || 1 === preg_match( '/^[1-9][0-9]{5}$/', $pin ) ) {
			update_option( 'neolife_shiprocket_pickup_pincode', $pin, false );
		} else {
			$notice_type = 'warning';
			$notice_msg  = __( 'Settings saved, but Pickup PIN Code must be a valid 6-digit Indian PIN code.', 'neolife-ayurveda' );
		}
		update_option( 'neolife_shiprocket_default_weight', max( 0.1, round( $wt, 2 ) ), false );

		if ( '' === $notice_msg ) {
			$notice_type = 'success';
			$notice_msg  = __( 'Shiprocket API settings saved. Token cache refreshed.', 'neolife-ayurveda' );
		}
	}

	// Handle clearing saved password.
	if ( isset( $_POST['neolife_sr_clear_pass'] ) && check_admin_referer( 'neolife_sr_settings_action', 'neolife_sr_settings_nonce' ) ) {
		delete_option( 'neolife_shiprocket_password' );
		delete_transient( NEOLIFE_SR_TOKEN_TRANSIENT );
		$notice_type = 'info';
		$notice_msg  = __( 'Stored Shiprocket password removed and cached token cleared.', 'neolife-ayurveda' );
	}

	// Handle live API test.
	if ( isset( $_POST['neolife_sr_test'] ) && check_admin_referer( 'neolife_sr_settings_action', 'neolife_sr_settings_nonce' ) ) {
		$test_pin = isset( $_POST['neolife_sr_test_pin'] ) ? ( preg_replace( '/\D/', '', wp_unslash( (string) $_POST['neolife_sr_test_pin'] ) ) ?? '' ) : '560001';
		delete_transient( NEOLIFE_SR_TOKEN_TRANSIENT );
		$res = neolife_sr_check_pincode_live( $test_pin, neolife_sr_resolve_weight( 0 ), true );
		if ( is_wp_error( $res ) ) {
			$notice_type = 'error';
			$notice_msg  = $res->get_error_message();
		} else {
			$test_result = $res;
			$notice_type = 'success';
			$notice_msg  = sprintf(
				/* translators: 1: PIN code, 2: courier count */
				__( 'Live Shiprocket connection succeeded for PIN %1$s (%2$d courier option(s) returned).', 'neolife-ayurveda' ),
				$test_pin,
				(int) ( $res['courier_count'] ?? 0 )
			);
		}
	}

	$has_const_email = defined( 'NEOLIFE_SHIPROCKET_EMAIL' ) && '' !== trim( (string) NEOLIFE_SHIPROCKET_EMAIL );
	$has_const_pass  = defined( 'NEOLIFE_SHIPROCKET_PASSWORD' ) && '' !== trim( (string) NEOLIFE_SHIPROCKET_PASSWORD );
	$saved_email     = (string) get_option( 'neolife_shiprocket_email', '' );
	$has_saved_pass  = '' !== (string) get_option( 'neolife_shiprocket_password', '' );
	$saved_pickup    = (string) get_option( 'neolife_shiprocket_pickup_pincode', '' );
	$effective_pin   = neolife_sr_get_pickup_pincode();
	$saved_weight    = (float) get_option( 'neolife_shiprocket_default_weight', 0.5 );
	$configured      = neolife_sr_is_configured();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NeoLives Mart — Live Shiprocket PIN Check', 'neolife-ayurveda' ); ?></h1>
		<p>
			<?php esc_html_e( 'Connect your Shiprocket API user (Shiprocket Dashboard → Settings → API → Configure → Create an API User) so customers see real courier availability, estimated delivery dates, shipping charges, and COD eligibility.', 'neolife-ayurveda' ); ?>
		</p>

		<?php if ( '' !== $notice_msg ) : ?>
			<div class="notice notice-<?php echo esc_attr( $notice_type ?: 'info' ); ?> is-dismissible">
				<p><?php echo esc_html( $notice_msg ); ?></p>
			</div>
		<?php endif; ?>

		<div class="card" style="max-width:740px;padding:18px 24px;">
			<h2 style="margin-top:0;">
				<?php echo $configured ? '&#10003; ' . esc_html__( 'Status: Ready for Live Shiprocket Lookups', 'neolife-ayurveda' ) : esc_html__( 'Status: Waiting for Shiprocket API User Credentials', 'neolife-ayurveda' ); ?>
			</h2>

			<form method="post">
				<?php wp_nonce_field( 'neolife_sr_settings_action', 'neolife_sr_settings_nonce' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="neolife_shiprocket_email"><?php esc_html_e( 'Shiprocket API User Email', 'neolife-ayurveda' ); ?></label></th>
						<td>
							<input type="email" id="neolife_shiprocket_email" name="neolife_shiprocket_email" value="<?php echo esc_attr( $saved_email ); ?>" class="regular-text" <?php disabled( $has_const_email ); ?> autocomplete="off">
							<?php if ( $has_const_email ) : ?>
								<p class="description"><?php esc_html_e( 'Managed via NEOLIFE_SHIPROCKET_EMAIL constant in wp-config.php.', 'neolife-ayurveda' ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="neolife_shiprocket_password"><?php esc_html_e( 'Shiprocket API User Password', 'neolife-ayurveda' ); ?></label></th>
						<td>
							<input type="password" id="neolife_shiprocket_password" name="neolife_shiprocket_password" value="" class="regular-text" <?php disabled( $has_const_pass ); ?> autocomplete="new-password" placeholder="<?php echo $has_saved_pass ? esc_attr__( 'Saved (leave blank to keep current)', 'neolife-ayurveda' ) : esc_attr__( 'Enter API user password', 'neolife-ayurveda' ); ?>">
							<?php if ( $has_const_pass ) : ?>
								<p class="description"><?php esc_html_e( 'Managed via NEOLIFE_SHIPROCKET_PASSWORD constant in wp-config.php.', 'neolife-ayurveda' ); ?></p>
							<?php else : ?>
								<p class="description"><?php esc_html_e( 'Stored server-side only and never sent to browsers. For extra security, you may define NEOLIFE_SHIPROCKET_EMAIL and NEOLIFE_SHIPROCKET_PASSWORD in wp-config.php.', 'neolife-ayurveda' ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="neolife_shiprocket_pickup_pincode"><?php esc_html_e( 'Warehouse / Pickup PIN Code', 'neolife-ayurveda' ); ?></label></th>
						<td>
							<input type="text" id="neolife_shiprocket_pickup_pincode" name="neolife_shiprocket_pickup_pincode" value="<?php echo esc_attr( $saved_pickup ); ?>" maxlength="6" class="small-text" placeholder="576101">
							<p class="description">
								<?php
								printf(
									/* translators: %s: active pickup PIN */
									esc_html__( 'Active pickup PIN: %s (falls back to WooCommerce Store Postcode when blank).', 'neolife-ayurveda' ),
									'' !== $effective_pin ? esc_html( $effective_pin ) : esc_html__( 'Not set yet', 'neolife-ayurveda' )
								);
								?>
							</p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="neolife_shiprocket_default_weight"><?php esc_html_e( 'Default Parcel Weight (kg)', 'neolife-ayurveda' ); ?></label></th>
						<td>
							<input type="number" step="0.1" min="0.1" id="neolife_shiprocket_default_weight" name="neolife_shiprocket_default_weight" value="<?php echo esc_attr( (string) $saved_weight ); ?>" class="small-text">
							<p class="description"><?php esc_html_e( 'Used when a product does not have a weight saved. Product pages automatically use each product’s real weight.', 'neolife-ayurveda' ); ?></p>
						</td>
					</tr>
				</table>

				<p class="submit" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
					<button type="submit" name="neolife_sr_save" class="button button-primary"><?php esc_html_e( 'Save Settings', 'neolife-ayurveda' ); ?></button>
					<?php if ( $has_saved_pass && ! $has_const_pass ) : ?>
						<button type="submit" name="neolife_sr_clear_pass" class="button"><?php esc_html_e( 'Clear Saved Password', 'neolife-ayurveda' ); ?></button>
					<?php endif; ?>
				</p>

				<hr>
				<h3><?php esc_html_e( 'Test Live Shiprocket Lookup', 'neolife-ayurveda' ); ?></h3>
				<p style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
					<label for="neolife_sr_test_pin"><?php esc_html_e( 'Delivery PIN:', 'neolife-ayurveda' ); ?></label>
					<input type="text" id="neolife_sr_test_pin" name="neolife_sr_test_pin" value="560001" maxlength="6" class="small-text">
					<button type="submit" name="neolife_sr_test" class="button"><?php esc_html_e( 'Run Live Test', 'neolife-ayurveda' ); ?></button>
				</p>
			</form>

			<?php if ( is_array( $test_result ) ) : ?>
				<div style="margin-top:12px;padding:12px 14px;background:#F8F6EF;border-left:4px solid #0C5138;border-radius:4px;">
					<strong><?php echo esc_html( 'PIN ' . (string) ( $test_result['pincode'] ?? '' ) ); ?></strong>
					<?php if ( ! empty( $test_result['city'] ) ) : ?>
						— <?php echo esc_html( (string) $test_result['city'] . ( ! empty( $test_result['state'] ) ? ', ' . (string) $test_result['state'] : '' ) ); ?>
					<?php endif; ?>
					<br>
					<?php esc_html_e( 'Serviceable:', 'neolife-ayurveda' ); ?> <strong><?php echo ! empty( $test_result['serviceable'] ) ? esc_html__( 'Yes', 'neolife-ayurveda' ) : esc_html__( 'No', 'neolife-ayurveda' ); ?></strong>
					<?php if ( ! empty( $test_result['etd'] ) ) : ?>
						· <?php esc_html_e( 'ETD:', 'neolife-ayurveda' ); ?> <strong><?php echo esc_html( (string) $test_result['etd'] ); ?></strong>
					<?php endif; ?>
					· <?php esc_html_e( 'COD:', 'neolife-ayurveda' ); ?> <strong><?php echo ! empty( $test_result['cod_available'] ) ? esc_html__( 'Available', 'neolife-ayurveda' ) : esc_html__( 'Not Available', 'neolife-ayurveda' ); ?></strong>
				</div>
			<?php endif; ?>
		</div>

		<p style="margin-top:16px;color:#555;">
			<?php esc_html_e( 'Tip: Place shortcode [neolife_pincode_checker] anywhere in WordPress or Elementor. The interactive Check Location popup is also built into your header and Product Pages automatically.', 'neolife-ayurveda' ); ?>
		</p>
	</div>
	<?php
}
