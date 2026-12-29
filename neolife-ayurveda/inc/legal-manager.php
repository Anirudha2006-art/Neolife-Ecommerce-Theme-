<?php
/**
 * Legal & Policies Centre — WordPress Admin Manager & WooCommerce Integration
 *
 * - Idempotently creates missing WordPress policy pages as DRAFTS (reuses
 *   existing equivalent pages and never overwrites edited page content).
 * - Provides Appearance → Legal & Policies admin screen for editable business,
 *   statutory, refund/shipping window, and Grievance Officer details.
 * - Replaces [PLACEHOLDER] tokens cleanly at render time without losing
 *   visibility of unverified fields.
 * - Connects safely to WordPress Privacy, WooCommerce Terms, Order
 *   Confirmation, and My Account pages via official hooks only.
 *
 * @package NeoLife_Ayurveda
 * @version 1.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Find an existing WordPress page matching a registry key or its alt_slugs.
 */
function neolife_find_legal_page_id( string $slug ): int {
	$registry = function_exists( 'neolife_get_legal_pages_registry' ) ? neolife_get_legal_pages_registry() : [];
	$entry    = $registry[ $slug ] ?? null;

	// Check core WordPress / WooCommerce pointers first.
	if ( 'privacy-policy' === $slug ) {
		$wp_priv = (int) get_option( 'wp_page_for_privacy_policy' );
		if ( $wp_priv > 0 && 'trash' !== get_post_status( $wp_priv ) ) {
			return $wp_priv;
		}
	}
	if ( 'terms-and-conditions' === $slug && class_exists( 'WooCommerce' ) ) {
		$wc_terms = (int) get_option( 'woocommerce_terms_page_id' );
		if ( $wc_terms > 0 && 'trash' !== get_post_status( $wc_terms ) ) {
			return $wc_terms;
		}
	}

	$candidates = [ $slug ];
	if ( is_array( $entry ) && ! empty( $entry['alt_slugs'] ) ) {
		$candidates = array_merge( $candidates, $entry['alt_slugs'] );
	}

	foreach ( $candidates as $candidate ) {
		$page = get_page_by_path( $candidate, OBJECT, 'page' );
		if ( $page instanceof WP_Post && 'trash' !== $page->post_status ) {
			return (int) $page->ID;
		}
	}

	// Fallback: check meta marker written by the installer.
	$marked = get_posts(
		[
			'post_type'      => 'page',
			'post_status'    => [ 'publish', 'draft', 'pending', 'private' ],
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_neolife_legal_slug',
			'meta_value'     => $slug,
		]
	);
	if ( ! empty( $marked ) ) {
		return (int) $marked[0];
	}

	return 0;
}

/**
 * Get the permalink for a legal page, falling back cleanly if not created yet.
 */
function neolife_get_legal_page_url( string $slug ): string {
	$page_id = neolife_find_legal_page_id( $slug );
	if ( $page_id > 0 ) {
		$url = get_permalink( $page_id );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Check if the current page belongs to our Legal & Policies registry.
 */
function neolife_get_current_legal_slug(): string {
	if ( ! is_page() ) {
		return '';
	}
	$post_id = get_queried_object_id();
	if ( $post_id <= 0 ) {
		return '';
	}
	$marked = (string) get_post_meta( $post_id, '_neolife_legal_slug', true );
	if ( '' !== $marked ) {
		return $marked;
	}
	$slug = (string) get_post_field( 'post_name', $post_id );
	foreach ( neolife_get_legal_pages_registry() as $key => $entry ) {
		if ( $slug === $key ) {
			return $key;
		}
		if ( ! empty( $entry['alt_slugs'] ) && in_array( $slug, $entry['alt_slugs'], true ) ) {
			return $key;
		}
	}
	return '';
}

/**
 * Build map of [TOKEN] => value (or empty string if administrator has not filled it yet).
 *
 * @return array<string, string>
 */
function neolife_get_legal_placeholder_map(): array {
	$s = neolife_get_legal_settings();

	return [
		'LEGAL_BUSINESS_NAME'          => $s['legal_business_name'],
		'BRAND_NAME'                   => $s['brand_name'],
		'WEBSITE_URL'                  => $s['website_url'],
		'CIN_NUMBER'                   => $s['cin_number'],
		'GSTIN_NUMBER'                 => $s['gstin_number'],
		'PAN_NUMBER'                   => $s['pan_number'] ?? '',
		'TAN_NUMBER'                   => $s['tan_number'] ?? '',
		'UDYAM_NUMBER'                 => $s['udyam_number'] ?? '',
		'INCORPORATION_DATE'           => $s['incorporation_date'] ?? '',
		'GST_REGISTRATION_DATE'        => $s['gst_registration_date'] ?? '',
		'DIRECTORS_LIST'               => $s['directors_list'] ?? '',
		'NIC_CODES'                    => $s['nic_codes'] ?? '',
		'DRUG_LICENCE_OR_AYUSH_INFO'   => $s['drug_licence_info'],
		'REGISTERED_OFFICE_ADDRESS'    => $s['registered_office_address'],
		'PRINCIPAL_BUSINESS_ADDRESS'   => $s['principal_business_address'],
		'SUPPORT_EMAIL'                => $s['support_email'],
		'SUPPORT_PHONE'                => $s['support_phone'],
		'SUPPORT_HOURS'                => $s['support_hours'],
		'GRIEVANCE_OFFICER_NAME'       => $s['grievance_officer_name'],
		'GRIEVANCE_OFFICER_DESIGNATION'=> $s['grievance_officer_title'],
		'GRIEVANCE_OFFICER_ADDRESS'    => $s['grievance_officer_address'],
		'GRIEVANCE_OFFICER_EMAIL'      => $s['grievance_officer_email'],
		'GRIEVANCE_OFFICER_PHONE'      => $s['grievance_officer_phone'],
		'GRIEVANCE_ACK_WINDOW'         => $s['grievance_ack_window'],
		'GRIEVANCE_RESOLUTION_WINDOW'  => $s['grievance_res_window'],
		'ORDER_DISPATCH_WINDOW'        => $s['dispatch_window'],
		'ESTIMATED_DELIVERY_WINDOW'    => $s['delivery_window'],
		'FREE_SHIPPING_THRESHOLD_NOTE' => $s['free_shipping_note'],
		'INTERNATIONAL_SHIPPING_STATUS'=> $s['international_shipping'],
		'RTO_HANDLING_POLICY'          => $s['rto_policy'],
		'RETURN_REQUEST_WINDOW'        => $s['return_window'],
		'UNOPENED_RETURN_POLICY'       => $s['unopened_return_policy'],
		'REFUND_PROCESSING_WINDOW'     => $s['refund_window'],
		'DATA_RETENTION_PERIOD_SUMMARY'=> $s['data_retention_summary'],
		'GOVERNING_JURISDICTION_CITY_STATE' => $s['governing_jurisdiction'],
		'PRESCRIPTION_POLICY_STATUS'   => $s['prescription_status'],
		'WARRANTY_POLICY_STATUS'       => $s['warranty_status'],
		'CONTACT_PAGE_URL'             => neolife_get_legal_page_url( 'contact-us' ),
		'GRIEVANCE_PAGE_URL'           => neolife_get_legal_page_url( 'grievance-redressal-policy' ),
		'COOKIE_PAGE_URL'              => neolife_get_legal_page_url( 'cookie-policy' ),
		'AYURVEDIC_DISCLAIMER_URL'     => neolife_get_legal_page_url( 'ayurvedic-product-disclaimer' ),
	];
}

/**
 * Replace [PLACEHOLDER] tokens inside legal pages at render time.
 * Populated values render safely escaped; unfilled tokens render with a clear
 * visual badge so administrators can easily identify remaining placeholders.
 */
function neolife_filter_legal_placeholders( string $content ): string {
	if ( ! is_page() ) {
		return $content;
	}
	$template = (string) get_page_template_slug( get_queried_object_id() );
	if ( ! in_array( $template, [ 'page-templates/page-legal.php', 'page-templates/page-legal-centre.php' ], true ) ) {
		return $content;
	}

	$map = neolife_get_legal_placeholder_map();
	foreach ( $map as $token => $value ) {
		$needle = '[' . $token . ']';
		if ( false === strpos( $content, $needle ) ) {
			continue;
		}
		if ( '' !== trim( $value ) ) {
			// Leave URL tokens plain for href attributes; escape text tokens.
			if ( str_ends_with( $token, '_URL' ) || 'WEBSITE_URL' === $token ) {
				$replacement = esc_url( $value );
			} else {
				$replacement = esc_html( $value );
			}
		} else {
			$label       = ucwords( strtolower( str_replace( '_', ' ', $token ) ) );
			$replacement = '<span class="nl-placeholder">[' . esc_html( $label ) . ']</span>';
		}
		$content = str_replace( $needle, $replacement, $content );
	}

	return $content;
}
add_filter( 'the_content', 'neolife_filter_legal_placeholders', 20 );

/**
 * Shortcode helper: [neolife_legal_field key="support_email"]
 *
 * @param array<string, string>|string $atts Shortcode attributes.
 */
function neolife_legal_field_shortcode( $atts ): string {
	$args     = shortcode_atts( [ 'key' => '' ], is_array( $atts ) ? $atts : [], 'neolife_legal_field' );
	$key      = sanitize_key( (string) $args['key'] );
	$settings = neolife_get_legal_settings();
	$val      = trim( (string) ( $settings[ $key ] ?? '' ) );

	if ( '' !== $val ) {
		return esc_html( $val );
	}
	return '<span class="nl-placeholder">[' . esc_html( ucwords( str_replace( '_', ' ', $key ) ) ) . ']</span>';
}
add_shortcode( 'neolife_legal_field', 'neolife_legal_field_shortcode' );

/**
 * Create missing legal & policy WordPress pages as DRAFTS (idempotent).
 * Never deletes or overwrites already-existing pages!
 *
 * @return array{created: int, skipped: int}
 */
function neolife_install_missing_legal_pages(): array {
	$registry = neolife_get_legal_pages_registry();
	$created  = 0;
	$skipped  = 0;

	foreach ( $registry as $slug => $entry ) {
		$existing_id = neolife_find_legal_page_id( $slug );
		if ( $existing_id > 0 ) {
			// Ensure template/meta marker exists only if empty, preserving user edits.
			if ( '' === (string) get_post_meta( $existing_id, '_neolife_legal_slug', true ) ) {
				update_post_meta( $existing_id, '_neolife_legal_slug', $slug );
			}
			++$skipped;
			continue;
		}

		$page_id = wp_insert_post(
			[
				'post_title'   => $entry['title'],
				'post_name'    => $slug,
				'post_content' => $entry['content'],
				'post_excerpt' => $entry['excerpt'],
				'post_status'  => 'draft', // Draft until verified & legally reviewed!
				'post_type'    => 'page',
				'meta_input'   => [
					'_wp_page_template'   => $entry['template'],
					'_neolife_legal_slug' => $slug,
				],
			],
			true
		);

		if ( ! is_wp_error( $page_id ) && $page_id > 0 ) {
			++$created;
		}
	}

	return [
		'created' => $created,
		'skipped' => $skipped,
	];
}

/**
 * Link Privacy Policy and Terms & Conditions to WordPress & WooCommerce settings
 * ONLY when those options are currently empty (never breaks existing config).
 *
 * @return array{privacy: bool, terms: bool}
 */
function neolife_connect_wp_wc_legal_settings(): array {
	$result = [
		'privacy' => false,
		'terms'   => false,
	];

	if ( 0 === (int) get_option( 'wp_page_for_privacy_policy' ) ) {
		$priv_id = neolife_find_legal_page_id( 'privacy-policy' );
		if ( $priv_id > 0 ) {
			update_option( 'wp_page_for_privacy_policy', $priv_id );
			$result['privacy'] = true;
		}
	}

	if ( class_exists( 'WooCommerce' ) && 0 === (int) get_option( 'woocommerce_terms_page_id' ) ) {
		$terms_id = neolife_find_legal_page_id( 'terms-and-conditions' );
		if ( $terms_id > 0 ) {
			update_option( 'woocommerce_terms_page_id', $terms_id );
			$result['terms'] = true;
		}
	}

	return $result;
}

/**
 * Register Appearance → Legal & Policies admin screen.
 */
function neolife_register_legal_admin_page(): void {
	add_theme_page(
		__( 'NeoLives Legal & Policies Centre', 'neolife-ayurveda' ),
		__( 'Legal & Policies', 'neolife-ayurveda' ),
		'manage_options',
		'neolife-legal-centre',
		'neolife_render_legal_admin_page'
	);
}
add_action( 'admin_menu', 'neolife_register_legal_admin_page' );

/**
 * Render Appearance → Legal & Policies admin screen.
 */
function neolife_render_legal_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage legal policies.', 'neolife-ayurveda' ) );
	}

	$notice = '';

	// Handle "Create Missing Legal Pages" action.
	if ( isset( $_POST['neolife_action'] ) && 'create_pages' === $_POST['neolife_action'] ) {
		check_admin_referer( 'neolife_legal_admin_nonce' );
		$res    = neolife_install_missing_legal_pages();
		$notice = sprintf(
			/* translators: 1: created count, 2: skipped count */
			__( 'Created %1$d new draft policy page(s). Skipped %2$d existing page(s) to preserve your edits.', 'neolife-ayurveda' ),
			$res['created'],
			$res['skipped']
		);
	}

	// Handle "Connect WP/WooCommerce Policy Settings" action.
	if ( isset( $_POST['neolife_action'] ) && 'connect_wc' === $_POST['neolife_action'] ) {
		check_admin_referer( 'neolife_legal_admin_nonce' );
		$linked = neolife_connect_wp_wc_legal_settings();
		$parts  = [];
		if ( $linked['privacy'] ) {
			$parts[] = __( 'WordPress Privacy Policy page linked', 'neolife-ayurveda' );
		}
		if ( $linked['terms'] ) {
			$parts[] = __( 'WooCommerce Terms & Conditions page linked', 'neolife-ayurveda' );
		}
		$notice = ! empty( $parts )
			? implode( ' · ', $parts ) . '.'
			: __( 'Existing WordPress/WooCommerce policy links were kept unchanged (or missing pages must be created first).', 'neolife-ayurveda' );
	}

	// Handle saving administrator-editable legal/company settings.
	if ( isset( $_POST['neolife_action'] ) && 'save_settings' === $_POST['neolife_action'] ) {
		check_admin_referer( 'neolife_legal_admin_nonce' );
		$defaults = neolife_get_legal_settings_defaults();
		$clean    = [];
		foreach ( $defaults as $key => $default ) {
			$raw = isset( $_POST['nl_legal'][ $key ] ) ? wp_unslash( $_POST['nl_legal'][ $key ] ) : '';
			if ( str_contains( $key, 'email' ) ) {
				$clean[ $key ] = sanitize_email( (string) $raw );
			} elseif ( 'website_url' === $key ) {
				$clean[ $key ] = esc_url_raw( (string) $raw );
			} elseif ( str_contains( $key, 'address' ) || str_contains( $key, 'summary' ) || str_contains( $key, 'policy' ) ) {
				$clean[ $key ] = sanitize_textarea_field( (string) $raw );
			} elseif ( 'review_status' === $key ) {
				$clean[ $key ] = in_array( $raw, [ 'draft', 'verified' ], true ) ? (string) $raw : 'draft';
			} else {
				$clean[ $key ] = sanitize_text_field( (string) $raw );
			}
		}
		update_option( 'neolife_legal_settings', $clean );
		$notice = __( 'Company, compliance, and Grievance Officer details saved.', 'neolife-ayurveda' );
	}

	$settings = neolife_get_legal_settings();
	$registry = neolife_get_legal_pages_registry();
	$groups   = neolife_get_legal_groups();

	$field_labels = [
		'legal_business_name'        => __( 'Legal Business Name', 'neolife-ayurveda' ),
		'brand_name'                 => __( 'Customer-Facing Brand Name', 'neolife-ayurveda' ),
		'website_url'                => __( 'Website URL', 'neolife-ayurveda' ),
		'cin_number'                 => __( 'CIN / Registration Number', 'neolife-ayurveda' ),
		'gstin_number'               => __( 'GSTIN (Form GST REG-06)', 'neolife-ayurveda' ),
		'pan_number'                 => __( 'Company PAN', 'neolife-ayurveda' ),
		'tan_number'                 => __( 'Company TAN', 'neolife-ayurveda' ),
		'udyam_number'               => __( 'Udyam Registration Number (MSME)', 'neolife-ayurveda' ),
		'incorporation_date'         => __( 'Date of Incorporation', 'neolife-ayurveda' ),
		'gst_registration_date'      => __( 'GST Effective Registration Date', 'neolife-ayurveda' ),
		'directors_list'             => __( 'Board of Directors', 'neolife-ayurveda' ),
		'nic_codes'                  => __( 'NIC Classification Codes (Udyam)', 'neolife-ayurveda' ),
		'drug_licence_info'          => __( 'Verified Manufacturer / AYUSH / Drug Licence Info (leave blank if pending)', 'neolife-ayurveda' ),
		'registered_office_address'  => __( 'Registered Office Address', 'neolife-ayurveda' ),
		'principal_business_address' => __( 'Principal Business / Dispatch Address', 'neolife-ayurveda' ),
		'support_email'              => __( 'Customer Support Email', 'neolife-ayurveda' ),
		'support_phone'              => __( 'Customer Support Phone', 'neolife-ayurveda' ),
		'support_hours'              => __( 'Support Operating Hours', 'neolife-ayurveda' ),
		'grievance_officer_name'     => __( 'Grievance Officer Name', 'neolife-ayurveda' ),
		'grievance_officer_title'    => __( 'Grievance Officer Designation', 'neolife-ayurveda' ),
		'grievance_officer_address'  => __( 'Grievance Officer Official Address', 'neolife-ayurveda' ),
		'grievance_officer_email'    => __( 'Grievance Officer Email', 'neolife-ayurveda' ),
		'grievance_officer_phone'    => __( 'Grievance Officer Phone', 'neolife-ayurveda' ),
		'grievance_ack_window'       => __( 'Grievance Acknowledgement SLA (e.g., within 48 hours)', 'neolife-ayurveda' ),
		'grievance_res_window'       => __( 'Grievance Resolution SLA (e.g., within 1 month)', 'neolife-ayurveda' ),
		'dispatch_window'            => __( 'Order Dispatch Window (verified operations)', 'neolife-ayurveda' ),
		'delivery_window'            => __( 'Estimated Delivery Period (verified courier range)', 'neolife-ayurveda' ),
		'free_shipping_note'         => __( 'Free Shipping Threshold Note (match WooCommerce)', 'neolife-ayurveda' ),
		'international_shipping'     => __( 'International Shipping Status', 'neolife-ayurveda' ),
		'rto_policy'                 => __( 'RTO / Failed Delivery Policy Summary', 'neolife-ayurveda' ),
		'return_window'              => __( 'Return / Claim Request Window', 'neolife-ayurveda' ),
		'unopened_return_policy'     => __( 'Unopened Return Eligibility Rule', 'neolife-ayurveda' ),
		'refund_window'              => __( 'Refund Processing Window', 'neolife-ayurveda' ),
		'data_retention_summary'     => __( 'Data Retention Period Summary', 'neolife-ayurveda' ),
		'governing_jurisdiction'     => __( 'Governing Court Jurisdiction (City, State)', 'neolife-ayurveda' ),
		'prescription_status'        => __( 'Prescription Verification Applicability Status', 'neolife-ayurveda' ),
		'warranty_status'            => __( 'Durable Accessories Warranty Applicability Status', 'neolife-ayurveda' ),
		'last_updated_override'      => __( 'Optional Policy Revision Date Label', 'neolife-ayurveda' ),
	];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NeoLives Mart — Legal & Policies Centre', 'neolife-ayurveda' ); ?></h1>
		<p>
			<?php esc_html_e( 'All generated policy pages are saved as DRAFTS with clear placeholders. Verify every business fact and obtain qualified Indian legal review before publishing.', 'neolife-ayurveda' ); ?>
		</p>

		<?php if ( '' !== $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<div style="display:flex;gap:12px;flex-wrap:wrap;margin:18px 0;">
			<form method="post">
				<?php wp_nonce_field( 'neolife_legal_admin_nonce' ); ?>
				<input type="hidden" name="neolife_action" value="create_pages">
				<button type="submit" class="button button-primary">
					<?php esc_html_e( 'Create Missing Legal Pages (as Drafts)', 'neolife-ayurveda' ); ?>
				</button>
			</form>

			<form method="post">
				<?php wp_nonce_field( 'neolife_legal_admin_nonce' ); ?>
				<input type="hidden" name="neolife_action" value="connect_wc">
				<button type="submit" class="button button-secondary">
					<?php esc_html_e( 'Link Empty WP Privacy & WC Terms Settings', 'neolife-ayurveda' ); ?>
				</button>
			</form>
		</div>

		<h2><?php esc_html_e( '1. Policy Pages Status (Hub + 22 Individual Pages)', 'neolife-ayurveda' ); ?></h2>
		<table class="widefat striped" style="max-width:1100px;margin-bottom:28px;">
			<thead>
				<tr>
					<th><?php esc_html_e( 'Page Title', 'neolife-ayurveda' ); ?></th>
					<th><?php esc_html_e( 'Group', 'neolife-ayurveda' ); ?></th>
					<th><?php esc_html_e( 'Status', 'neolife-ayurveda' ); ?></th>
					<th><?php esc_html_e( 'Review Flag', 'neolife-ayurveda' ); ?></th>
					<th><?php esc_html_e( 'Actions', 'neolife-ayurveda' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $registry as $slug => $entry ) : ?>
					<?php
					$pid        = neolife_find_legal_page_id( $slug );
					$group_name = 'hub' === $entry['group'] ? __( 'Landing Hub', 'neolife-ayurveda' ) : ( $groups[ $entry['group'] ]['title'] ?? '' );
					?>
					<tr>
						<td><strong><?php echo esc_html( $entry['title'] ); ?></strong></td>
						<td><?php echo esc_html( $group_name ); ?></td>
						<td>
							<?php
							if ( $pid > 0 ) {
								echo esc_html( ucfirst( (string) get_post_status( $pid ) ) );
							} else {
								echo '<span style="color:#a00;">' . esc_html__( 'Not created yet', 'neolife-ayurveda' ) . '</span>';
							}
							?>
						</td>
						<td>
							<?php if ( ! empty( $entry['review_flag'] ) ) : ?>
								<span style="color:#8a5600;font-weight:600;"><?php esc_html_e( 'Legal Review Recommended', 'neolife-ayurveda' ); ?></span>
							<?php else : ?>
								<span style="color:#555;"><?php esc_html_e( 'Verify Business Facts', 'neolife-ayurveda' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<?php if ( $pid > 0 ) : ?>
								<a href="<?php echo esc_url( (string) get_edit_post_link( $pid ) ); ?>"><?php esc_html_e( 'Edit', 'neolife-ayurveda' ); ?></a>
								&nbsp;|&nbsp;
								<a href="<?php echo esc_url( (string) get_permalink( $pid ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View', 'neolife-ayurveda' ); ?></a>
							<?php else : ?>
								—
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<h2><?php esc_html_e( '2. Company, Statutory & Grievance Officer Placeholders', 'neolife-ayurveda' ); ?></h2>
		<p class="description" style="max-width:850px;">
			<?php esc_html_e( 'Leaving any field empty keeps a clearly highlighted [PLACEHOLDER] on the policy page so unverified details are never misrepresented. Save verified details here to populate all legal pages automatically.', 'neolife-ayurveda' ); ?>
		</p>

		<form method="post" style="max-width:900px;">
			<?php wp_nonce_field( 'neolife_legal_admin_nonce' ); ?>
			<input type="hidden" name="neolife_action" value="save_settings">
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="nl_review_status"><?php esc_html_e( 'Draft Notice Status', 'neolife-ayurveda' ); ?></label></th>
					<td>
						<select id="nl_review_status" name="nl_legal[review_status]">
							<option value="draft" <?php selected( $settings['review_status'], 'draft' ); ?>>
								<?php esc_html_e( 'Draft — Display Legal Review Banner on Policy Pages', 'neolife-ayurveda' ); ?>
							</option>
							<option value="verified" <?php selected( $settings['review_status'], 'verified' ); ?>>
								<?php esc_html_e( 'Verified & Reviewed — Hide Public Draft Banner', 'neolife-ayurveda' ); ?>
							</option>
						</select>
					</td>
				</tr>
				<?php foreach ( $field_labels as $key => $label ) : ?>
					<tr>
						<th scope="row"><label for="nl_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
						<td>
							<?php if ( str_contains( $key, 'address' ) || str_contains( $key, 'summary' ) || str_contains( $key, 'policy' ) ) : ?>
								<textarea id="nl_<?php echo esc_attr( $key ); ?>" name="nl_legal[<?php echo esc_attr( $key ); ?>]" rows="2" class="large-text"><?php echo esc_textarea( $settings[ $key ] ); ?></textarea>
							<?php else : ?>
								<input id="nl_<?php echo esc_attr( $key ); ?>" type="text" name="nl_legal[<?php echo esc_attr( $key ); ?>]" value="<?php echo esc_attr( $settings[ $key ] ); ?>" class="regular-text">
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button( __( 'Save Legal Centre Settings', 'neolife-ayurveda' ) ); ?>
		</form>
	</div>
	<?php
}

/**
 * Display subtle policy links strip on WooCommerce Order Confirmation (thankyou)
 * and My Account Dashboard without altering core checkout behavior.
 */
function neolife_wc_policy_links_block(): void {
	$links = [
		'shipping-delivery-policy'   => __( 'Shipping & Delivery', 'neolife-ayurveda' ),
		'return-refund-policy'       => __( 'Returns & Refunds', 'neolife-ayurveda' ),
		'order-cancellation-policy'  => __( 'Order Cancellation', 'neolife-ayurveda' ),
		'privacy-policy'             => __( 'Privacy Policy', 'neolife-ayurveda' ),
		'grievance-redressal-policy' => __( 'Grievance Redressal', 'neolife-ayurveda' ),
	];
	?>
	<nav class="nl-order-policy-links" aria-label="<?php esc_attr_e( 'Store policies', 'neolife-ayurveda' ); ?>">
		<span class="nl-order-policy-links__label"><?php esc_html_e( 'Helpful Policies:', 'neolife-ayurveda' ); ?></span>
		<?php foreach ( $links as $slug => $label ) : ?>
			<a href="<?php echo esc_url( neolife_get_legal_page_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
		<?php endforeach; ?>
	</nav>
	<?php
}
add_action( 'woocommerce_thankyou', 'neolife_wc_policy_links_block', 25 );
add_action( 'woocommerce_account_dashboard', 'neolife_wc_policy_links_block', 25 );
