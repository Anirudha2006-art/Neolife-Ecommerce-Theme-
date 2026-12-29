<?php
/**
 * Proprietary Brand Protection, Signature Styling & Security Hardening
 *
 * Owner: Neolives Wellness Center Private Limited (https://neolivesmart.store)
 * Unauthorized copying, cloning, resale, or redistribution of this theme is
 * strictly prohibited under applicable intellectual property laws.
 *
 * Note: Client-side deterrence discourages casual copying and scraping while
 * preserving full accessibility, form usability, SEO, and WooCommerce checkout.
 *
 * @package NeoLife_Ayurveda
 * @version 2.13.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEOLIFE_PROPRIETARY_OWNER', 'Neolives Wellness Center Private Limited' );
define( 'NEOLIFE_PROPRIETARY_ORIGIN', 'https://neolivesmart.store' );
define( 'NEOLIFE_THEME_FINGERPRINT', strtoupper( substr( hash( 'sha256', 'NeolivesWellnessPvtLtd|neolivesmart.store|' . NEOLIFE_THEME_VERSION ), 0, 16 ) ) );

/**
 * 1. Send hardened HTTP security & provenance headers on front-end responses.
 */
function neolife_send_security_headers(): void {
	if ( headers_sent() || is_admin() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff', true );
	header( 'X-Frame-Options: SAMEORIGIN', true );
	header( 'Referrer-Policy: strict-origin-when-cross-origin', true );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()', true );
	header( 'X-NeoLives-Build: NL-' . NEOLIFE_THEME_FINGERPRINT, true );
}
add_action( 'send_headers', 'neolife_send_security_headers', 10 );

/**
 * 2. Disable XML-RPC & remove WordPress version/discovery fingerprints.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );

/**
 * 3. Add proprietary ownership metadata & build signature to <head>.
 */
function neolife_output_provenance_meta(): void {
	$year = gmdate( 'Y' );
	?>
	<!-- NeoLives Mart Proprietary Theme | © <?php echo esc_html( $year ); ?> <?php echo esc_html( NEOLIFE_PROPRIETARY_OWNER ); ?> | <?php echo esc_url( NEOLIFE_PROPRIETARY_ORIGIN ); ?> | Build NL-<?php echo esc_html( NEOLIFE_THEME_FINGERPRINT ); ?> -->
	<meta name="copyright" content="<?php echo esc_attr( '© ' . $year . ' ' . NEOLIFE_PROPRIETARY_OWNER . ' — ' . NEOLIFE_PROPRIETARY_ORIGIN ); ?>">
	<meta name="theme-signature" content="<?php echo esc_attr( 'NL-' . NEOLIFE_THEME_FINGERPRINT ); ?>">
	<?php
}
add_action( 'wp_head', 'neolife_output_provenance_meta', 2 );

/**
 * 4. Add body classes for selective image protection & watermark styling.
 *
 * @param array<int, string> $classes Body classes.
 * @return array<int, string>
 */
function neolife_brand_protection_body_classes( array $classes ): array {
	if ( (bool) get_theme_mod( 'nl_protect_media', true ) ) {
		$classes[] = 'nl-media-protected';
	}
	if ( (bool) get_theme_mod( 'nl_show_media_watermark', true ) ) {
		$classes[] = 'nl-watermark-active';
	}
	return $classes;
}
add_filter( 'body_class', 'neolife_brand_protection_body_classes' );

/**
 * 5. Normalize host name for optional authorized-domain verification.
 */
function neolife_normalize_domain( string $raw ): string {
	$raw = trim( strtolower( $raw ) );
	if ( '' === $raw ) {
		return '';
	}
	if ( str_contains( $raw, '://' ) ) {
		$parsed = wp_parse_url( $raw, PHP_URL_HOST );
		$raw    = is_string( $parsed ) ? strtolower( $parsed ) : '';
	}
	$raw = preg_replace( '/:\d+$/', '', $raw ) ?? $raw;
	return preg_replace( '/^www\./', '', $raw ) ?? $raw;
}

/**
 * Check whether current install host matches the configured authorized domain.
 * Empty setting = unlocked (safe default for staging/local installs).
 */
function neolife_is_domain_authorized(): bool {
	$allowed_raw = (string) get_theme_mod( 'nl_authorized_domain', '' );
	if ( '' === trim( $allowed_raw ) ) {
		return true;
	}
	$site_host = neolife_normalize_domain( home_url( '/' ) );
	if ( in_array( $site_host, [ 'localhost', '127.0.0.1' ], true ) || str_ends_with( $site_host, '.local' ) ) {
		return true;
	}
	$allowed_list = array_filter( array_map( 'neolife_normalize_domain', explode( ',', $allowed_raw ) ) );
	return in_array( $site_host, $allowed_list, true );
}

/**
 * Non-destructive admin notice if an unauthorized domain runs a domain-locked copy.
 */
function neolife_domain_mismatch_admin_notice(): void {
	if ( ! current_user_can( 'manage_options' ) || neolife_is_domain_authorized() ) {
		return;
	}
	$allowed = sanitize_text_field( (string) get_theme_mod( 'nl_authorized_domain', '' ) );
	?>
	<div class="notice notice-error">
		<p>
			<strong><?php esc_html_e( 'NeoLives Mart Proprietary Theme Notice:', 'neolife-ayurveda' ); ?></strong>
			<?php
			printf(
				/* translators: 1: legal entity name, 2: authorized domain */
				esc_html__( 'This build is exclusively licensed to %1$s (%2$s). Update the Authorized Domain in Appearance → Customize → Brand & Theme Protection if you are migrating environments.', 'neolife-ayurveda' ),
				esc_html( NEOLIFE_PROPRIETARY_OWNER ),
				esc_html( $allowed )
			);
			?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'neolife_domain_mismatch_admin_notice' );

/**
 * 6. Selective product image copy/drag deterrence script (never blocks forms,
 * inputs, text selection, checkout fields, or order reference copying).
 */
function neolife_output_media_protection_script(): void {
	if ( is_admin() || ! (bool) get_theme_mod( 'nl_protect_media', true ) ) {
		return;
	}
	?>
	<script>
	(function(){
		var imgSel = 'img.wp-post-image, .woocommerce-product-gallery img, .nl-product-card img, .nl-quickview-modal img, .nl-gallery-card img, .nl-hero-media img';
		document.addEventListener('contextmenu', function(e){
			var target = e.target;
			if (!target || !target.closest) return;
			if (target.closest('input, textarea, select, [contenteditable="true"]')) return;
			if (target.matches && target.matches(imgSel)) {
				e.preventDefault();
			}
		}, { passive: false });
		document.addEventListener('dragstart', function(e){
			var target = e.target;
			if (target && target.matches && target.matches(imgSel)) {
				e.preventDefault();
			}
		}, { passive: false });
		if (window.console && console.info) {
			console.info(
				'%c NeoLives Mart %c Proprietary Theme Build NL-<?php echo esc_js( NEOLIFE_THEME_FINGERPRINT ); ?> · © <?php echo esc_js( NEOLIFE_PROPRIETARY_OWNER ); ?> ',
				'background:#073B2B;color:#E2C785;font-weight:700;padding:4px 8px;border:1px solid #C6A45B;',
				'background:#0C5138;color:#FFFFFF;padding:4px 8px;'
			);
		}
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'neolife_output_media_protection_script', 99 );

/**
 * 7. Display subtle proprietary ownership stamp in theme footer helper.
 */
function neolife_render_theme_signature_badge(): string {
	return sprintf(
		'<span class="nl-theme-sig" title="%s">%s · NL-%s</span>',
		esc_attr( 'Exclusive proprietary build for ' . NEOLIFE_PROPRIETARY_OWNER ),
		esc_html( '© ' . NEOLIFE_PROPRIETARY_OWNER ),
		esc_html( NEOLIFE_THEME_FINGERPRINT )
	);
}
