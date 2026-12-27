<?php
/**
 * Google Reviews Integration (Places API New) & Live Customer Review Submission
 *
 * Security & Honesty Guarantees:
 * - Zero hardcoded/dummy customer reviews, names, quotes, or star ratings.
 * - Google Places API key is stored server-side only (WP Option) and NEVER printed to HTML/JS.
 * - Server-side requests are cached via WordPress Transients (12h) to protect API quota.
 * - Customer review submissions require nonce verification, honeypot check, validation,
 *   IP rate limiting, and enter WordPress moderation queue ('comment_approved' => 0).
 *
 * @package NeoLife_Ayurveda
 * @version 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY = 'neolife_google_reviews_cache_v1';

/**
 * Get configured Google Place ID (WP Admin option or Customizer fallback).
 */
function neolife_get_google_place_id(): string {
	$opt = trim( (string) get_option( 'neolife_google_place_id', '' ) );
	if ( '' !== $opt ) {
		return sanitize_text_field( $opt );
	}
	return trim( sanitize_text_field( (string) get_theme_mod( 'nl_google_place_id', '' ) ) );
}

/**
 * Get safe Google "Write a Review" URL.
 * Prefers explicitly configured URL, otherwise builds canonical Google link from Place ID.
 */
function neolife_get_google_write_review_url(): string {
	$custom = trim( (string) get_option( 'neolife_google_review_url', '' ) );
	if ( '' === $custom ) {
		$custom = trim( (string) get_theme_mod( 'nl_google_review_url', '' ) );
	}
	if ( '' !== $custom ) {
		$safe = esc_url_raw( $custom, [ 'https' ] );
		if ( '' !== $safe ) {
			return $safe;
		}
	}

	$place_id = neolife_get_google_place_id();
	if ( '' !== $place_id ) {
		return 'https://search.google.com/local/writereview?placeid=' . rawurlencode( $place_id );
	}

	return '';
}

/**
 * Fetch live Google Reviews from Google Places API (New) with 12-hour transient cache.
 *
 * @param bool $force_refresh Skip transient cache when requested by an admin.
 * @return array{
 *   configured: bool,
 *   displayName: string,
 *   rating: float,
 *   userRatingCount: int,
 *   googleMapsUri: string,
 *   writeReviewUri: string,
 *   reviews: array<int, array<string, mixed>>,
 *   fetchedAt: string,
 *   error: string
 * }
 */
function neolife_get_google_reviews( bool $force_refresh = false ): array {
	$place_id   = neolife_get_google_place_id();
	$api_key    = trim( (string) get_option( 'neolife_google_places_api_key', '' ) );
	$write_link = neolife_get_google_write_review_url();

	$base = [
		'configured'      => false,
		'displayName'     => '',
		'rating'          => 0.0,
		'userRatingCount' => 0,
		'googleMapsUri'   => '',
		'writeReviewUri'  => $write_link,
		'reviews'         => [],
		'fetchedAt'       => '',
		'error'           => '',
	];

	if ( '' === $place_id || '' === $api_key ) {
		return $base;
	}

	$base['configured'] = true;

	if ( ! $force_refresh ) {
		$cached = get_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY );
		if ( is_array( $cached ) ) {
			$cached['writeReviewUri'] = $write_link;
			return $cached;
		}
	}

	$endpoint = 'https://places.googleapis.com/v1/places/' . rawurlencode( $place_id );
	$response = wp_remote_get(
		$endpoint,
		[
			'timeout' => 10,
			'headers' => [
				'X-Goog-Api-Key'   => $api_key,
				'X-Goog-FieldMask' => 'displayName,rating,userRatingCount,googleMapsUri,reviews,photos',
				'Accept'           => 'application/json',
			],
		]
	);

	if ( is_wp_error( $response ) ) {
		$base['error'] = __( 'Unable to connect to Google Places API right now.', 'neolife-ayurveda' );
		set_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY, $base, 15 * MINUTE_IN_SECONDS );
		return $base;
	}

	$code = (int) wp_remote_retrieve_response_code( $response );
	$body = json_decode( (string) wp_remote_retrieve_body( $response ), true );

	if ( 200 !== $code || ! is_array( $body ) ) {
		$base['error'] = sprintf(
			/* translators: %d: HTTP status code */
			__( 'Google Places API returned HTTP %d. Verify Place ID, API key restrictions, and billing.', 'neolife-ayurveda' ),
			$code
		);
		set_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY, $base, 15 * MINUTE_IN_SECONDS );
		return $base;
	}

	$sanitized_reviews = [];
	if ( ! empty( $body['reviews'] ) && is_array( $body['reviews'] ) ) {
		foreach ( array_slice( $body['reviews'], 0, 6 ) as $rev ) {
			if ( ! is_array( $rev ) ) {
				continue;
			}
			$author_obj  = isset( $rev['authorAttribution'] ) && is_array( $rev['authorAttribution'] ) ? $rev['authorAttribution'] : [];
			$text_obj    = isset( $rev['text'] ) && is_array( $rev['text'] ) ? $rev['text'] : [];
			$orig_obj    = isset( $rev['originalText'] ) && is_array( $rev['originalText'] ) ? $rev['originalText'] : [];
			$author_name = sanitize_text_field( (string) ( $author_obj['displayName'] ?? '' ) );
			$author_uri  = esc_url_raw( (string) ( $author_obj['uri'] ?? '' ), [ 'https' ] );
			$photo_uri   = esc_url_raw( (string) ( $author_obj['photoUri'] ?? '' ), [ 'https' ] );
			$rev_text    = sanitize_textarea_field( (string) ( $text_obj['text'] ?? ( $orig_obj['text'] ?? '' ) ) );
			$rev_rating  = isset( $rev['rating'] ) ? max( 1, min( 5, (int) $rev['rating'] ) ) : 0;
			$rel_time    = sanitize_text_field( (string) ( $rev['relativePublishTimeDescription'] ?? '' ) );
			$pub_time    = sanitize_text_field( (string) ( $rev['publishTime'] ?? '' ) );
			$google_uri  = esc_url_raw( (string) ( $rev['googleMapsUri'] ?? '' ), [ 'https' ] );

			if ( '' === $author_name || '' === $rev_text || $rev_rating <= 0 ) {
				continue;
			}

			$sanitized_reviews[] = [
				'id'           => md5( $author_name . $pub_time . substr( $rev_text, 0, 32 ) ),
				'author'       => $author_name,
				'authorUri'    => $author_uri,
				'photoUri'     => $photo_uri,
				'rating'       => $rev_rating,
				'text'         => $rev_text,
				'relativeTime' => $rel_time,
				'publishTime'  => $pub_time,
				'googleUri'    => $google_uri,
			];
		}
	}

	$display_name = '';
	if ( isset( $body['displayName'] ) && is_array( $body['displayName'] ) ) {
		$display_name = sanitize_text_field( (string) ( $body['displayName']['text'] ?? '' ) );
	}

	$sanitized_photos = [];
	if ( ! empty( $body['photos'] ) && is_array( $body['photos'] ) ) {
		foreach ( array_slice( $body['photos'], 0, 6 ) as $ph ) {
			if ( ! is_array( $ph ) || empty( $ph['name'] ) ) {
				continue;
			}
			$ph_name = sanitize_text_field( (string) $ph['name'] );
			if ( ! preg_match( '#^places/[A-Za-z0-9_-]+/photos/[A-Za-z0-9_-]+$#', $ph_name ) ) {
				continue;
			}
			$attr        = isset( $ph['authorAttributions'][0] ) && is_array( $ph['authorAttributions'][0] ) ? $ph['authorAttributions'][0] : [];
			$author_name = sanitize_text_field( (string) ( $attr['displayName'] ?? '' ) );
			$author_uri  = esc_url_raw( (string) ( $attr['uri'] ?? '' ), [ 'https' ] );
			$sanitized_photos[] = [
				'name'       => $ph_name,
				'authorName' => $author_name,
				'authorUri'  => $author_uri,
				'proxyUrl'   => add_query_arg(
					[
						'ref' => $ph_name,
						'w'   => 1000,
					],
					rest_url( 'neolife/v1/google-photo' )
				),
			];
		}
	}

	$result = [
		'configured'      => true,
		'displayName'     => $display_name,
		'rating'          => isset( $body['rating'] ) ? round( (float) $body['rating'], 1 ) : 0.0,
		'userRatingCount' => isset( $body['userRatingCount'] ) ? absint( $body['userRatingCount'] ) : 0,
		'googleMapsUri'   => esc_url_raw( (string) ( $body['googleMapsUri'] ?? '' ), [ 'https' ] ),
		'writeReviewUri'  => $write_link,
		'reviews'         => $sanitized_reviews,
		'photos'          => $sanitized_photos,
		'fetchedAt'       => gmdate( 'c' ),
		'error'           => '',
	];

	set_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY, $result, 12 * HOUR_IN_SECONDS );
	return $result;
}

/**
 * Expose read-only public REST endpoint returning ONLY cached Google Reviews (never the API key).
 * URL: /wp-json/neolife/v1/google-reviews
 */
function neolife_register_google_reviews_rest(): void {
	register_rest_route(
		'neolife/v1',
		'/google-reviews',
		[
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => static function (): WP_REST_Response {
				$data = neolife_get_google_reviews( false );
				// Never leak internal error diagnostics publicly beyond a neutral boolean.
				return new WP_REST_Response(
					[
						'configured'      => $data['configured'],
						'displayName'     => $data['displayName'],
						'rating'          => $data['rating'],
						'userRatingCount' => $data['userRatingCount'],
						'googleMapsUri'   => $data['googleMapsUri'],
						'writeReviewUri'  => $data['writeReviewUri'],
						'reviews'         => $data['reviews'],
						'photos'          => isset( $data['photos'] ) && is_array( $data['photos'] ) ? $data['photos'] : [],
						'fetchedAt'       => $data['fetchedAt'],
					],
					200
				);
			},
		]
	);

	// Allowlisted server-side proxy for Google Place photos (never exposes API key).
	register_rest_route(
		'neolife/v1',
		'/google-photo',
		[
			'methods'             => WP_REST_Server::READABLE,
			'permission_callback' => '__return_true',
			'callback'            => static function ( WP_REST_Request $request ) {
				$ref   = sanitize_text_field( (string) $request->get_param( 'ref' ) );
				$width = min( 1600, max( 200, absint( $request->get_param( 'w' ) ?: 1000 ) ) );

				$data    = neolife_get_google_reviews( false );
				$allowed = [];
				if ( ! empty( $data['photos'] ) && is_array( $data['photos'] ) ) {
					foreach ( $data['photos'] as $ph ) {
						if ( is_array( $ph ) && ! empty( $ph['name'] ) ) {
							$allowed[] = (string) $ph['name'];
						}
					}
				}
				if ( '' === $ref || ! in_array( $ref, $allowed, true ) ) {
					return new WP_REST_Response( [ 'error' => 'Photo reference not allowed.' ], 404 );
				}

				$api_key = trim( (string) get_option( 'neolife_google_places_api_key', '' ) );
				if ( '' === $api_key ) {
					return new WP_REST_Response( [ 'error' => 'Places API not configured.' ], 503 );
				}

				$cache_key  = 'nl_gphoto_' . md5( $ref . ':' . $width );
				$cached_url = get_transient( $cache_key );
				if ( is_string( $cached_url ) && '' !== $cached_url ) {
					$cached_host = strtolower( (string) wp_parse_url( $cached_url, PHP_URL_HOST ) );
					if ( str_ends_with( $cached_host, '.googleusercontent.com' ) || str_ends_with( $cached_host, '.googleapis.com' ) ) {
						// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Host strictly allowlisted to Google CDN domains above.
						wp_redirect( $cached_url, 302 );
						exit;
					}
				}

				$media_url = 'https://places.googleapis.com/v1/' . $ref . '/media?maxWidthPx=' . $width . '&skipHttpRedirect=true';
				$resp      = wp_remote_get(
					$media_url,
					[
						'timeout' => 10,
						'headers' => [
							'X-Goog-Api-Key' => $api_key,
							'Accept'         => 'application/json',
						],
					]
				);
				if ( is_wp_error( $resp ) || 200 !== (int) wp_remote_retrieve_response_code( $resp ) ) {
					return new WP_REST_Response( [ 'error' => 'Unable to retrieve photo.' ], 502 );
				}
				$body = json_decode( (string) wp_remote_retrieve_body( $resp ), true );
				$uri  = is_array( $body ) ? esc_url_raw( (string) ( $body['photoUri'] ?? '' ), [ 'https' ] ) : '';
				$host = strtolower( (string) wp_parse_url( $uri, PHP_URL_HOST ) );
				$ok_host = (
					'' !== $uri &&
					( str_ends_with( $host, '.googleusercontent.com' ) || str_ends_with( $host, '.googleapis.com' ) )
				);
				if ( ! $ok_host ) {
					return new WP_REST_Response( [ 'error' => 'Photo URI unavailable.' ], 404 );
				}
				set_transient( $cache_key, $uri, 6 * HOUR_IN_SECONDS );
				// phpcs:ignore WordPress.Security.SafeRedirect.wp_redirect_wp_redirect -- Host strictly allowlisted to Google CDN domains above.
				wp_redirect( $uri, 302 );
				exit;
			},
		]
	);
}
add_action( 'rest_api_init', 'neolife_register_google_reviews_rest' );

/**
 * Handle live customer review submission into WordPress / WooCommerce moderation queue.
 */
function neolife_ajax_submit_review(): void {
	check_ajax_referer( 'neolife_storefront_nonce', 'nonce' );

	// Silent honeypot check for spam bots.
	$honeypot = isset( $_POST['nl_website'] ) ? trim( (string) wp_unslash( $_POST['nl_website'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_success( [ 'message' => __( 'Thank you. Your review has been submitted for moderation.', 'neolife-ayurveda' ) ] );
	}

	// Simple IP-based rate limit (5 reviews per hour).
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( (string) $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rate_key = 'nl_rev_rl_' . md5( $ip );
	$hits     = (int) get_transient( $rate_key );
	if ( $hits >= 5 ) {
		wp_send_json_error( [ 'message' => __( 'Too many review submissions from your connection. Please try again later.', 'neolife-ayurveda' ) ], 429 );
	}

	$author  = isset( $_POST['author'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['author'] ) ) ) : '';
	$email   = isset( $_POST['email'] ) ? trim( sanitize_email( wp_unslash( (string) $_POST['email'] ) ) ) : '';
	$rating  = isset( $_POST['rating'] ) ? absint( $_POST['rating'] ) : 0;
	$content = isset( $_POST['comment'] ) ? trim( sanitize_textarea_field( wp_unslash( (string) $_POST['comment'] ) ) ) : '';
	$city    = isset( $_POST['city'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['city'] ) ) ) : '';
	$prod_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;

	$author_len  = function_exists( 'mb_strlen' ) ? mb_strlen( $author ) : strlen( $author );
	$content_len = function_exists( 'mb_strlen' ) ? mb_strlen( $content ) : strlen( $content );

	if ( '' === $author || $author_len < 2 ) {
		wp_send_json_error( [ 'message' => __( 'Please enter your name.', 'neolife-ayurveda' ) ], 400 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( [ 'message' => __( 'Please enter a valid email address.', 'neolife-ayurveda' ) ], 400 );
	}
	if ( $rating < 1 || $rating > 5 ) {
		wp_send_json_error( [ 'message' => __( 'Please select a star rating between 1 and 5.', 'neolife-ayurveda' ) ], 400 );
	}
	if ( $content_len < 15 ) {
		wp_send_json_error( [ 'message' => __( 'Please write at least 15 characters describing your experience.', 'neolife-ayurveda' ) ], 400 );
	}

	// Ensure review attaches strictly to a published WooCommerce product (or the front page for general store reviews).
	$target_post_id = 0;
	$comment_type   = 'review';
	if ( $prod_id > 0 && 'product' === get_post_type( $prod_id ) && 'publish' === get_post_status( $prod_id ) ) {
		$target_post_id = $prod_id;
	} else {
		$front_id = (int) get_option( 'page_on_front' );
		if ( $front_id > 0 && 'publish' === get_post_status( $front_id ) ) {
			$target_post_id = $front_id;
			$comment_type   = 'comment';
		}
	}

	if ( $target_post_id <= 0 ) {
		wp_send_json_error( [ 'message' => __( 'Please choose a published product to review.', 'neolife-ayurveda' ) ], 400 );
	}

	$comment_data = [
		'comment_post_ID'      => $target_post_id,
		'comment_author'       => $author,
		'comment_author_email' => $email,
		'comment_author_IP'    => $ip,
		'comment_content'      => $content,
		'comment_type'         => $comment_type,
		'comment_approved'     => 0, // Always held for admin moderation.
		'user_id'              => get_current_user_id(),
	];

	$comment_id = wp_insert_comment( $comment_data );
	if ( ! $comment_id ) {
		wp_send_json_error( [ 'message' => __( 'Could not save your review right now. Please try again.', 'neolife-ayurveda' ) ], 500 );
	}

	add_comment_meta( $comment_id, 'rating', $rating, true );
	if ( '' !== $city ) {
		add_comment_meta( $comment_id, 'neolife_reviewer_city', $city, true );
	}
	if ( 'review' === $comment_type ) {
		add_comment_meta( $comment_id, 'verified', 0, true );
	}

	set_transient( $rate_key, $hits + 1, HOUR_IN_SECONDS );

	wp_send_json_success(
		[
			'message' => __( 'Thank you for your genuine feedback! Your review has been submitted and will appear once approved by our team.', 'neolife-ayurveda' ),
		]
	);
}
add_action( 'wp_ajax_neolife_submit_review', 'neolife_ajax_submit_review' );
add_action( 'wp_ajax_nopriv_neolife_submit_review', 'neolife_ajax_submit_review' );

/**
 * Add WP Admin Settings screen: Settings → NeoLives Google Reviews.
 */
function neolife_register_google_reviews_admin_page(): void {
	add_options_page(
		__( 'NeoLives Google Reviews', 'neolife-ayurveda' ),
		__( 'NeoLives Google Reviews', 'neolife-ayurveda' ),
		'manage_options',
		'neolife-google-reviews',
		'neolife_render_google_reviews_admin_page'
	);
}
add_action( 'admin_menu', 'neolife_register_google_reviews_admin_page' );

/**
 * Render the Google Reviews admin configuration page.
 */
function neolife_render_google_reviews_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notice = '';
	if ( isset( $_POST['neolife_gr_action'] ) && check_admin_referer( 'neolife_google_reviews_save', 'neolife_gr_nonce' ) ) {
		$action = sanitize_text_field( wp_unslash( (string) $_POST['neolife_gr_action'] ) );

		if ( 'save' === $action ) {
			$place_id   = isset( $_POST['neolife_google_place_id'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['neolife_google_place_id'] ) ) ) : '';
			$review_url = isset( $_POST['neolife_google_review_url'] ) ? trim( esc_url_raw( wp_unslash( (string) $_POST['neolife_google_review_url'] ), [ 'https' ] ) ) : '';
			$api_key    = isset( $_POST['neolife_google_places_api_key'] ) ? trim( sanitize_text_field( wp_unslash( (string) $_POST['neolife_google_places_api_key'] ) ) ) : '';

			update_option( 'neolife_google_place_id', $place_id );
			update_option( 'neolife_google_review_url', $review_url );

			if ( '' !== $api_key ) {
				update_option( 'neolife_google_places_api_key', $api_key );
			} elseif ( isset( $_POST['neolife_clear_api_key'] ) && '1' === (string) $_POST['neolife_clear_api_key'] ) {
				delete_option( 'neolife_google_places_api_key' );
			}

			delete_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY );
			$notice = __( 'Google Reviews settings saved and cache cleared.', 'neolife-ayurveda' );
		} elseif ( 'refresh' === $action ) {
			delete_transient( NEOLIFE_GOOGLE_REVIEWS_CACHE_KEY );
			$refreshed = neolife_get_google_reviews( true );
			$notice    = '' !== $refreshed['error']
				? $refreshed['error']
				: sprintf(
					/* translators: %d: review count */
					__( 'Live Google Reviews cache refreshed (%d reviews retrieved).', 'neolife-ayurveda' ),
					count( $refreshed['reviews'] )
				);
		}
	}

	$place_id   = (string) get_option( 'neolife_google_place_id', '' );
	$review_url = (string) get_option( 'neolife_google_review_url', '' );
	$has_key    = '' !== trim( (string) get_option( 'neolife_google_places_api_key', '' ) );
	$live       = neolife_get_google_reviews( false );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NeoLives Mart — Google Reviews Settings', 'neolife-ayurveda' ); ?></h1>
		<p><?php esc_html_e( 'Connect your verified Google Business Profile to display live customer reviews via the Google Places API (New) and enable the direct "Write a Google Review" button on your storefront. Your API key is stored strictly on the server and never exposed to browsers.', 'neolife-ayurveda' ); ?></p>

		<?php if ( '' !== $notice ) : ?>
			<div class="notice notice-info is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="">
			<?php wp_nonce_field( 'neolife_google_reviews_save', 'neolife_gr_nonce' ); ?>
			<input type="hidden" name="neolife_gr_action" value="save">
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="neolife_google_place_id"><?php esc_html_e( 'Google Place ID', 'neolife-ayurveda' ); ?></label></th>
					<td>
						<input name="neolife_google_place_id" id="neolife_google_place_id" type="text" class="regular-text" value="<?php echo esc_attr( $place_id ); ?>" placeholder="ChIJ...">
						<p class="description"><?php esc_html_e( 'Find your Place ID using the official Google Place ID Finder for NeoLife Wellness / NeoLives Mart.', 'neolife-ayurveda' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="neolife_google_review_url"><?php esc_html_e( 'Direct Write-a-Review URL (Optional)', 'neolife-ayurveda' ); ?></label></th>
					<td>
						<input name="neolife_google_review_url" id="neolife_google_review_url" type="url" class="large-text" value="<?php echo esc_attr( $review_url ); ?>" placeholder="https://g.page/r/.../review">
						<p class="description"><?php esc_html_e( 'Leave blank to auto-generate https://search.google.com/local/writereview?placeid=YOUR_PLACE_ID.', 'neolife-ayurveda' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="neolife_google_places_api_key"><?php esc_html_e( 'Google Places API Key (Server-Side)', 'neolife-ayurveda' ); ?></label></th>
					<td>
						<input name="neolife_google_places_api_key" id="neolife_google_places_api_key" type="password" class="regular-text" value="" autocomplete="new-password" placeholder="<?php echo $has_key ? esc_attr__( 'Key saved — enter new key to replace', 'neolife-ayurveda' ) : esc_attr__( 'Enter restricted Places API (New) key', 'neolife-ayurveda' ); ?>">
						<?php if ( $has_key ) : ?>
							<p>
								<label><input type="checkbox" name="neolife_clear_api_key" value="1"> <?php esc_html_e( 'Remove saved API key', 'neolife-ayurveda' ); ?></label>
							</p>
						<?php endif; ?>
						<p class="description"><?php esc_html_e( 'Enable Places API (New) in Google Cloud Console and restrict this key to your server IP and Places API.', 'neolife-ayurveda' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button( __( 'Save Google Reviews Settings', 'neolife-ayurveda' ) ); ?>
		</form>

		<hr>
		<h2><?php esc_html_e( 'Live Feed Status', 'neolife-ayurveda' ); ?></h2>
		<?php if ( $live['configured'] && '' === $live['error'] && $live['userRatingCount'] > 0 ) : ?>
			<p>
				<strong><?php echo esc_html( $live['displayName'] ?: 'Google Business Profile' ); ?></strong> —
				<?php
				printf(
					/* translators: 1: rating, 2: total count, 3: fetched reviews */
					esc_html__( '%1$s / 5 stars from %2$d Google reviews (%3$d latest reviews cached).', 'neolife-ayurveda' ),
					esc_html( number_format_i18n( $live['rating'], 1 ) ),
					(int) $live['userRatingCount'],
					count( $live['reviews'] )
				);
				?>
			</p>
		<?php elseif ( '' !== $live['error'] ) : ?>
			<p style="color:#b32d2e;"><strong><?php echo esc_html( $live['error'] ); ?></strong></p>
		<?php else : ?>
			<p><?php esc_html_e( 'Google Places API is not yet configured. Only live WooCommerce approved reviews will appear until you add your Place ID and API key above.', 'neolife-ayurveda' ); ?></p>
		<?php endif; ?>

		<?php if ( $live['configured'] ) : ?>
			<form method="post" action="">
				<?php wp_nonce_field( 'neolife_google_reviews_save', 'neolife_gr_nonce' ); ?>
				<input type="hidden" name="neolife_gr_action" value="refresh">
				<?php submit_button( __( 'Refresh Google Reviews Now', 'neolife-ayurveda' ), 'secondary' ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
