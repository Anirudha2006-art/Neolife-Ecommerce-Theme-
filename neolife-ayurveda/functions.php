<?php
/**
 * NeoLives Mart Enterprise Ayurveda — Theme Bootstrap & Setup
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NEOLIFE_THEME_VERSION', '2.29.0' );
define( 'NEOLIFE_THEME_DIR', get_template_directory() );
define( 'NEOLIFE_THEME_URI', get_template_directory_uri() );

/**
 * Configure theme features, navigation menus, WooCommerce & Elementor support.
 */
function neolife_ayurveda_setup(): void {
	load_theme_textdomain( 'neolife-ayurveda', NEOLIFE_THEME_DIR . '/languages' );

	// Core WordPress supports.
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'editor-styles' );

	add_theme_support(
		'custom-logo',
		[
			'height'      => 76,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		]
	);

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
			'navigation-widgets',
		]
	);

	// WooCommerce native support (compatible with official Razorpay, Shiprocket, PayU, etc.).
	add_theme_support(
		'woocommerce',
		[
			'thumbnail_image_width' => 600,
			'single_image_width'    => 960,
			'product_grid'          => [
				'default_rows'    => 4,
				'min_rows'        => 1,
				'default_columns' => 3,
				'min_columns'     => 2,
				'max_columns'     => 4,
			],
		]
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Register navigation menu locations.
	register_nav_menus(
		[
			'primary'       => esc_html__( 'Primary Navigation', 'neolife-ayurveda' ),
			'mobile'        => esc_html__( 'Mobile Navigation', 'neolife-ayurveda' ),
			'footer_store'  => esc_html__( 'Footer Store Links', 'neolife-ayurveda' ),
			'footer_policy' => esc_html__( 'Footer Policy Links', 'neolife-ayurveda' ),
		]
	);

	// Custom image sizes for sharp product cards, category portraits, and hero photography.
	add_image_size( 'neolife-card', 640, 480, true );
	add_image_size( 'neolife-square', 600, 600, true );
	add_image_size( 'neolife-portrait', 600, 750, true );
	add_image_size( 'neolife-hero', 1400, 880, true );
}
add_action( 'after_setup_theme', 'neolife_ayurveda_setup' );

/**
 * Set content width for embeds and Gutenberg blocks.
 */
function neolife_ayurveda_content_width(): void {
	$GLOBALS['content_width'] = apply_filters( 'neolife_ayurveda_content_width', 1320 );
}
add_action( 'after_setup_theme', 'neolife_ayurveda_content_width', 0 );

/**
 * Declare compatibility with WooCommerce High-Performance Order Storage (HPOS)
 * while preserving classic shortcodes required by payment/shipping gateways.
 */
function neolife_ayurveda_declare_wc_compatibility(): void {
	if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility(
			'custom_order_tables',
			NEOLIFE_THEME_DIR . '/functions.php',
			true
		);
	}
}
add_action( 'before_woocommerce_init', 'neolife_ayurveda_declare_wc_compatibility' );

/**
 * Register Elementor Pro Theme Builder locations when Elementor is active.
 *
 * @param object $elementor_theme_manager Elementor theme manager instance.
 */
function neolife_ayurveda_register_elementor_locations( $elementor_theme_manager ): void {
	if ( is_object( $elementor_theme_manager ) && method_exists( $elementor_theme_manager, 'register_all_core_location' ) ) {
		$elementor_theme_manager->register_all_core_location();
	}
}
add_action( 'elementor/theme/register_locations', 'neolife_ayurveda_register_elementor_locations' );

/**
 * Register widget sidebars for shop filters, blog, and footer columns.
 */
function neolife_ayurveda_widgets_init(): void {
	register_sidebar(
		[
			'name'          => esc_html__( 'Shop Sidebar', 'neolife-ayurveda' ),
			'id'            => 'shop-sidebar',
			'description'   => esc_html__( 'Widgets displayed alongside WooCommerce product archives (filters, categories, price slider).', 'neolife-ayurveda' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		]
	);

	register_sidebar(
		[
			'name'          => esc_html__( 'Blog Sidebar', 'neolife-ayurveda' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Widgets displayed on journal archives and articles.', 'neolife-ayurveda' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		]
	);

	register_sidebar(
		[
			'name'          => esc_html__( 'Footer Column 1', 'neolife-ayurveda' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'First custom footer widget area.', 'neolife-ayurveda' ),
			'before_widget' => '<div id="%1$s" class="nl-footer-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="nl-footer__title">',
			'after_title'   => '</h4>',
		]
	);
}
add_action( 'widgets_init', 'neolife_ayurveda_widgets_init' );

/**
 * Enqueue Google Fonts, modular CSS stylesheets, and vanilla JS modules.
 */
function neolife_ayurveda_enqueue_assets(): void {
	wp_enqueue_style(
		'neolife-fonts',
		'https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Noto+Sans+Kannada:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		[],
		null
	);

	$style_ver = NEOLIFE_THEME_VERSION;
	$style_abs = NEOLIFE_THEME_DIR . '/style.css';
	if ( is_readable( $style_abs ) ) {
		$style_ver .= '.' . (string) filemtime( $style_abs );
	}

	wp_enqueue_style(
		'neolife-style',
		get_stylesheet_uri(),
		[ 'neolife-fonts' ],
		$style_ver
	);

	// All core modular stylesheets (main, header, homepage, products,
	// woocommerce-checkout, legal, responsive) are compiled directly into
	// style.css (sources kept in /assets/css/) so the entire design loads in
	// one cacheable stylesheet with zero inline-CSS size/WAF/file-read risk.
	$custom_css_abs = NEOLIFE_THEME_DIR . '/assets/css/custom.css';
	if ( is_readable( $custom_css_abs ) ) {
		wp_enqueue_style(
			'neolife-custom',
			NEOLIFE_THEME_URI . '/assets/css/custom.css',
			[ 'neolife-style' ],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $custom_css_abs )
		);
	}

	// Inject Customizer brand colour & heading typography overrides safely.
	$primary = sanitize_hex_color( get_theme_mod( 'nl_primary_color', '#0C5138' ) ) ?: '#0C5138';
	$deep    = sanitize_hex_color( get_theme_mod( 'nl_deep_color', '#073B2B' ) ) ?: '#073B2B';
	$herbal  = sanitize_hex_color( get_theme_mod( 'nl_herbal_color', '#477B55' ) ) ?: '#477B55';
	$ivory   = sanitize_hex_color( get_theme_mod( 'nl_ivory_color', '#F8F6EF' ) ) ?: '#F8F6EF';
	$gold    = sanitize_hex_color( get_theme_mod( 'nl_gold_color', '#C6A45B' ) ) ?: '#C6A45B';
	$radius  = absint( get_theme_mod( 'nl_border_radius', 6 ) );

	$font_choice = (string) get_theme_mod( 'nl_heading_font', 'algerian' );
	$font_stacks = [
		'algerian' => "'Algerian', 'Cinzel', serif",
		'arial'    => "Arial, 'Noto Sans Kannada', sans-serif",
	];
	$header_stack = $font_stacks[ $font_choice ] ?? $font_stacks['algerian'];

	$inline_css = sprintf(
		':root{--nl-forest:%1$s;--nl-deep:%2$s;--nl-herbal:%3$s;--nl-ivory:%4$s;--nl-gold:%5$s;--nl-radius:%6$dpx;--nl-font-header:%7$s;--nl-font-heading:\'Cormorant Garamond\',Georgia,\'Noto Sans Kannada\',serif;--nl-font-body:\'Plus Jakarta Sans\',\'Noto Sans Kannada\',system-ui,-apple-system,sans-serif;}',
		$primary,
		$deep,
		$herbal,
		$ivory,
		$gold,
		$radius,
		$header_stack
	);
	wp_add_inline_style( 'neolife-style', $inline_css );

	$ajax_config = [
		'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
		'nonce'        => wp_create_nonce( 'neolife_storefront_nonce' ),
		'shopUrl'      => class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
		'cartUrl'      => class_exists( 'WooCommerce' ) ? wc_get_cart_url() : home_url( '/' ),
		'isWcActive'   => class_exists( 'WooCommerce' ),
		'i18n'         => [
			'searching'   => __( 'Searching catalog…', 'neolife-ayurveda' ),
			'noResults'   => __( 'No matching products found.', 'neolife-ayurveda' ),
			'viewAll'     => __( 'View all matching results', 'neolife-ayurveda' ),
			'quickView'   => __( 'Quick View', 'neolife-ayurveda' ),
			'loading'     => __( 'Loading product details…', 'neolife-ayurveda' ),
			'errorLoad'   => __( 'Unable to load product preview. Please open the product page.', 'neolife-ayurveda' ),
			'close'       => __( 'Close', 'neolife-ayurveda' ),
			'prev'        => __( 'Previous', 'neolife-ayurveda' ),
			'next'        => __( 'Next', 'neolife-ayurveda' ),
			'reviewSending' => __( 'Submitting your review…', 'neolife-ayurveda' ),
			'reviewError'   => __( 'Could not submit your review. Please check all fields and try again.', 'neolife-ayurveda' ),
		],
	];

	$kn_abs = NEOLIFE_THEME_DIR . '/assets/js/kannada-i18n.js';
	$nav_deps = [];
	if ( is_readable( $kn_abs ) ) {
		wp_enqueue_script(
			'neolife-kannada-i18n',
			NEOLIFE_THEME_URI . '/assets/js/kannada-i18n.js',
			[],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $kn_abs ),
			true
		);
		$nav_deps[] = 'neolife-kannada-i18n';
	}

	$nav_abs = NEOLIFE_THEME_DIR . '/assets/js/navigation.js';
	if ( is_readable( $nav_abs ) ) {
		wp_enqueue_script(
			'neolife-navigation',
			NEOLIFE_THEME_URI . '/assets/js/navigation.js',
			$nav_deps,
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $nav_abs ),
			true
		);
		wp_localize_script( 'neolife-navigation', 'neolifeStore', $ajax_config );
	}

	$main_abs = NEOLIFE_THEME_DIR . '/assets/js/main.js';
	if ( is_readable( $main_abs ) ) {
		wp_enqueue_script(
			'neolife-main',
			NEOLIFE_THEME_URI . '/assets/js/main.js',
			[],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $main_abs ),
			true
		);
		wp_localize_script( 'neolife-main', 'neolifeStore', $ajax_config );
	}

	$shop_abs = NEOLIFE_THEME_DIR . '/assets/js/shop.js';
	if ( is_readable( $shop_abs ) && class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script(
			'neolife-shop',
			NEOLIFE_THEME_URI . '/assets/js/shop.js',
			[],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $shop_abs ),
			true
		);
		wp_localize_script( 'neolife-shop', 'neolifeShop', $ajax_config );
	}

	$legal_abs = NEOLIFE_THEME_DIR . '/assets/js/legal.js';
	if ( is_readable( $legal_abs ) && is_page() ) {
		wp_enqueue_script(
			'neolife-legal',
			NEOLIFE_THEME_URI . '/assets/js/legal.js',
			[],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $legal_abs ),
			true
		);
	}

	$pin_abs = NEOLIFE_THEME_DIR . '/assets/js/pincode-checker.js';
	if ( is_readable( $pin_abs ) ) {
		wp_enqueue_script(
			'neolife-pincode-checker',
			NEOLIFE_THEME_URI . '/assets/js/pincode-checker.js',
			[],
			NEOLIFE_THEME_VERSION . '.' . (string) filemtime( $pin_abs ),
			true
		);
		wp_localize_script(
			'neolife-pincode-checker',
			'neolifePinCfg',
			[
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'nonce'         => wp_create_nonce( 'neolife_storefront_nonce' ),
				'checkoutUrl'   => class_exists( 'WooCommerce' ) ? wc_get_checkout_url() : '',
				'isAdmin'       => current_user_can( 'manage_options' ),
				'adminSetupUrl' => current_user_can( 'manage_options' ) ? admin_url( 'themes.php?page=neolife-shiprocket-pin' ) : '',
				'i18n'          => [
					'checkPin'   => __( 'Check PIN', 'neolife-ayurveda' ),
					'invalidPin' => __( 'Please enter a valid 6-digit Indian PIN code (e.g. 576101).', 'neolife-ayurveda' ),
				],
			]
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'neolife_ayurveda_enqueue_assets' );

/**
 * Update WooCommerce header cart count & slide-out mini-cart drawer via AJAX fragments.
 *
 * @param array<string, string> $fragments Cart fragments.
 * @return array<string, string>
 */
function neolife_ayurveda_cart_fragment( array $fragments ): array {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $fragments;
	}

	$count = WC()->cart->get_cart_contents_count();
	ob_start();
	?>
	<span class="nl-cart-count"><?php echo esc_html( (string) $count ); ?></span>
	<?php
	$fragments['span.nl-cart-count'] = (string) ob_get_clean();

	ob_start();
	?>
	<div class="nl-drawer-cart__body" data-nl-mini-cart-body>
		<?php woocommerce_mini_cart(); ?>
	</div>
	<?php
	$fragments['div.nl-drawer-cart__body'] = (string) ob_get_clean();

	ob_start();
	?>
	<span class="nl-drawer-cart__count"><?php echo esc_html( (string) $count ); ?></span>
	<?php
	$fragments['span.nl-drawer-cart__count'] = (string) ob_get_clean();

	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'neolife_ayurveda_cart_fragment' );

/**
 * Output lightweight accessible header toggle script only if navigation.js is absent.
 */
function neolife_ayurveda_inline_header_js(): void {
	if ( file_exists( NEOLIFE_THEME_DIR . '/assets/js/navigation.js' ) ) {
		return;
	}
	?>
	<script>
	(function(){
		var menuBtn = document.querySelector('[data-nl-menu-toggle]');
		var mobileNav = document.getElementById('nl-mobile-nav');
		if (menuBtn && mobileNav) {
			menuBtn.addEventListener('click', function(){
				var expanded = menuBtn.getAttribute('aria-expanded') === 'true';
				menuBtn.setAttribute('aria-expanded', String(!expanded));
				mobileNav.classList.toggle('is-open');
			});
		}
	})();
	</script>
	<?php
}
add_action( 'wp_footer', 'neolife_ayurveda_inline_header_js', 30 );

/**
 * Load modular include files automatically.
 */
$neolife_includes = [
	'/inc/setup.php',
	'/inc/customizer.php',
	'/inc/ajax.php',
	'/inc/google-reviews.php',
	'/inc/woocommerce.php',
	'/inc/woocommerce-account.php',
	'/inc/theme-setup-page.php',
	'/inc/product-importer.php',
	'/inc/template-functions.php',
	'/inc/legal-content.php',
	'/inc/legal-manager.php',
	'/inc/invoice.php',
	'/inc/order-tracking.php',
	'/inc/shiprocket-pincode.php',
	'/inc/seo.php',
	'/inc/brand-protection.php',
	'/inc/trust-badges.php',
];

foreach ( $neolife_includes as $neolife_inc ) {
	if ( file_exists( NEOLIFE_THEME_DIR . $neolife_inc ) ) {
		require_once NEOLIFE_THEME_DIR . $neolife_inc;
	}
}
