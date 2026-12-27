<?php
/**
 * Safe Plugin Detection & Compatibility Helpers
 *
 * All optional plugin integrations must check plugin availability using
 * class_exists(), function_exists(), did_action(), or shortcode_exists()
 * so deactivating any plugin never breaks the theme.
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if WooCommerce is active.
 */
function neolife_has_woocommerce(): bool {
	return class_exists( 'WooCommerce' );
}

/**
 * Check if Elementor is active.
 */
function neolife_has_elementor(): bool {
	return (bool) did_action( 'elementor/loaded' );
}

/**
 * Check if Rank Math SEO is active.
 */
function neolife_has_rank_math(): bool {
	return defined( 'RANK_MATH_VERSION' ) || function_exists( 'rank_math_the_breadcrumbs' );
}

/**
 * Check if Yoast SEO is active.
 */
function neolife_has_yoast(): bool {
	return defined( 'WPSEO_VERSION' ) || function_exists( 'yoast_breadcrumb' );
}

/**
 * Check if WPML or Polylang multilingual plugin is active.
 */
function neolife_has_multilingual(): bool {
	return defined( 'ICL_SITEPRESS_VERSION' ) || function_exists( 'pll_the_languages' );
}

/**
 * Check if Advanced Custom Fields (ACF) is active.
 */
function neolife_has_acf(): bool {
	return class_exists( 'ACF' ) || function_exists( 'get_field' );
}

/**
 * Check if a given post was built with Elementor editor.
 */
function neolife_is_elementor_page( int $post_id = 0 ): bool {
	if ( ! neolife_has_elementor() ) {
		return false;
	}
	if ( 0 === $post_id ) {
		$post_id = get_queried_object_id();
	}
	return $post_id > 0 && 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Safely execute a shortcode only when its handler is registered.
 * Prevents raw bracket text like "[shortcode]" from appearing if a plugin is deactivated.
 */
function neolife_render_shortcode_safe( string $shortcode ): string {
	$trimmed = trim( $shortcode );
	if ( '' === $trimmed ) {
		return '';
	}
	if ( ! preg_match( '/^\[([a-zA-Z0-9_-]+)/', $trimmed, $matches ) ) {
		return '';
	}
	$tag = $matches[1];
	if ( ! shortcode_exists( $tag ) ) {
		return '';
	}
	return do_shortcode( $trimmed );
}

/**
 * Declare additional plugin compatibilities cleanly.
 */
function neolife_register_plugin_compatibility_supports(): void {
	// Preserve classic & block compatibility for WooCommerce extensions.
	if ( neolife_has_woocommerce() ) {
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
}
add_action( 'after_setup_theme', 'neolife_register_plugin_compatibility_supports', 20 );

/**
 * Register WPML / Polylang translatable theme_mod strings when present.
 */
function neolife_register_multilingual_strings(): void {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}
	pll_register_string(
		'nl_announcement_text',
		(string) get_theme_mod( 'nl_announcement_text', '' ),
		'NeoLife Ayurveda Theme'
	);
	pll_register_string(
		'nl_hero_heading',
		(string) get_theme_mod( 'nl_hero_heading', '' ),
		'NeoLife Ayurveda Theme'
	);
	pll_register_string(
		'nl_hero_subheading',
		(string) get_theme_mod( 'nl_hero_subheading', '' ),
		'NeoLife Ayurveda Theme'
	);
}
add_action( 'init', 'neolife_register_multilingual_strings' );

/**
 * Output WPML or Polylang language switcher safely in header/footer.
 */
function neolife_render_language_switcher(): void {
	if ( function_exists( 'pll_the_languages' ) ) {
		echo '<ul class="nl-lang-switcher">';
		pll_the_languages(
			[
				'show_flags' => 0,
				'show_names' => 1,
				'display_names_as' => 'name',
			]
		);
		echo '</ul>';
		return;
	}

	if ( defined( 'ICL_SITEPRESS_VERSION' ) ) {
		do_action( 'wpml_add_language_selector' );
	}
}
