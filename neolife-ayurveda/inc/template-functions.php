<?php
/**
 * Template Functions & SEO / Plugin Helpers
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Display breadcrumbs via Rank Math SEO, Yoast SEO, or WooCommerce fallback.
 * Never outputs duplicate breadcrumb markup or conflicting JSON-LD schema.
 */
function neolife_render_breadcrumbs(): void {
	echo '<nav class="nl-breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'neolife-ayurveda' ) . '">';

	if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
		rank_math_the_breadcrumbs();
	} elseif ( function_exists( 'yoast_breadcrumb' ) ) {
		yoast_breadcrumb( '<p class="nl-yoast-crumbs">', '</p>' );
	} elseif ( function_exists( 'woocommerce_breadcrumb' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		woocommerce_breadcrumb();
	}

	echo '</nav>';
}

/**
 * Clean excerpt length for blog and search cards.
 */
function neolife_excerpt_length( int $length ): int {
	if ( is_admin() ) {
		return $length;
	}
	return 22;
}
add_filter( 'excerpt_length', 'neolife_excerpt_length', 999 );

/**
 * Add semantic body classes reflecting active plugin ecosystem for clean CSS scoping.
 *
 * @param array<int, string> $classes Existing body classes.
 * @return array<int, string>
 */
function neolife_body_classes( array $classes ): array {
	if ( class_exists( 'WooCommerce' ) ) {
		$classes[] = 'nl-has-woocommerce';
	}
	if ( did_action( 'elementor/loaded' ) ) {
		$classes[] = 'nl-has-elementor';
	}
	if ( is_active_sidebar( 'shop-sidebar' ) && function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		$classes[] = 'nl-has-shop-sidebar';
	}
	return $classes;
}
add_filter( 'body_class', 'neolife_body_classes' );

/**
 * Theme shortcode helper: [neolife_store_notice]
 * Displays WooCommerce cart/account quick links cleanly inside Gutenberg or Elementor.
 */
function neolife_store_links_shortcode(): string {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}
	ob_start();
	?>
	<div class="nl-quick-links">
		<a class="nl-btn nl-btn--primary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop All', 'neolife-ayurveda' ); ?></a>
		<a class="nl-btn nl-btn--outline" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View Cart', 'neolife-ayurveda' ); ?></a>
		<a class="nl-btn nl-btn--outline" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'My Account', 'neolife-ayurveda' ); ?></a>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'neolife_store_links', 'neolife_store_links_shortcode' );
