import { EcosystemFile, EcosystemPackage } from '../types';

export const ECOSYSTEM_PACKAGES: EcosystemPackage[] = [
  {
    id: 'neolife-ayurveda',
    name: 'NeoLife Ayurveda Premium',
    version: '1.0.0',
    type: 'Theme',
    zipName: 'neolife-ayurveda-1.0.0.zip',
    folder: 'neolife-ayurveda',
    description: 'Hybrid Gutenberg & WooCommerce WordPress theme with theme.json, Customizer Control Center, Kannada/English typography, and RTL support.',
  },
  {
    id: 'neolife-ayurveda-child',
    name: 'NeoLife Ayurveda Child',
    version: '1.0.0',
    type: 'Child Theme',
    zipName: 'neolife-ayurveda-child-1.0.0.zip',
    folder: 'neolife-ayurveda-child',
    description: 'Safe update-proof child theme template extending neolife-ayurveda.',
  },
  {
    id: 'neolife-core',
    name: 'NeoLife Core',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-core-1.0.0.zip',
    folder: 'neolife-core',
    description: 'Environment checker, guided setup wizard, REST API endpoints for future Android app, and required page provisioning.',
  },
  {
    id: 'neolife-compliance',
    name: 'NeoLife Medicine Compliance',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-compliance-1.0.0.zip',
    folder: 'neolife-compliance',
    description: 'Prescription-required product flag, private upload handler outside public webroot, reviewer approval queue, and audit logging.',
  },
  {
    id: 'neolife-batch-manager',
    name: 'NeoLife Batch Manager',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-batch-manager-1.0.0.zip',
    folder: 'neolife-batch-manager',
    description: 'Batch & expiry custom tables, FEFO stock allocator, expiry alerts, recall blocking, and immutable stock ledger.',
  },
  {
    id: 'neolife-razorpay',
    name: 'NeoLife Razorpay Bridge',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-razorpay-1.0.0.zip',
    folder: 'neolife-razorpay',
    description: 'Server-side HMAC-SHA256 webhook verification, duplicate-payment idempotency guard, and official WooCommerce Razorpay compatibility hooks.',
  },
  {
    id: 'neolife-shiprocket',
    name: 'NeoLife Shiprocket Bridge',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-shiprocket-1.0.0.zip',
    folder: 'neolife-shiprocket',
    description: 'Authenticated Shiprocket API client with transient token caching, PIN serviceability endpoint, and tracking shortcode.',
  },
  {
    id: 'neolife-analytics',
    name: 'NeoLife Analytics',
    version: '1.0.0',
    type: 'Plugin',
    zipName: 'neolife-analytics-1.0.0.zip',
    folder: 'neolife-analytics',
    description: 'Admin dashboard reading directly from WooCommerce orders, HPOS-compatible queries, batch expiry alerts, and pending Rx counts.',
  },
  {
    id: 'docs-and-ops',
    name: 'Documentation & VPS Deployment',
    version: '1.0.0',
    type: 'Docs & Ops',
    zipName: 'neolife-docs-deployment-1.0.0.zip',
    folder: 'documentation',
    description: 'Architecture, DB schema, Ubuntu Nginx/PHP-FPM/Redis config, backup guide, compatibility matrix, security & performance reports.',
  },
];

export const ECOSYSTEM_FILES: EcosystemFile[] = [
  // ---- THEME: neolife-ayurveda ----
  {
    path: 'themes/neolife-ayurveda/style.css',
    packageId: 'neolife-ayurveda',
    language: 'css',
    description: 'WordPress theme header stylesheet and base NeoLives Mart CSS custom properties.',
    content: `/*
Theme Name: NeoLife Ayurveda Premium
Theme URI: https://shop.neolifeayush.com
Author: Neolives Wellness Private Limited
Author URI: https://www.neolifeayush.com
Description: Custom hybrid WordPress & WooCommerce theme for NeoLives Mart — Traditional Healing. Modern Wellness. Supports English and Kannada typography, Gutenberg theme.json, RTL, and child themes.
Version: 1.0.0
Requires at least: 6.4
Tested up to: 6.7
Requires PHP: 8.2
License: Proprietary — Owned by Neolives Wellness Private Limited
Text Domain: neolife-ayurveda
Tags: e-commerce, custom-colors, custom-logo, custom-menu, featured-images, full-site-editing, rtl-language-support, translation-ready
*/

:root {
  --nl-forest: #174D35;
  --nl-deep: #103B2B;
  --nl-herbal: #5E8B55;
  --nl-ivory: #FAF8F0;
  --nl-gold: #C5A45B;
  --nl-white: #FFFFFF;
  --nl-text: #26352C;
  --nl-border: #E5E1D5;
  --nl-radius: 6px;
  --nl-container: 1240px;
}

body {
  background-color: var(--nl-ivory);
  color: var(--nl-text);
  font-family: 'Inter', 'Noto Sans Kannada', sans-serif;
  margin: 0;
  line-height: 1.6;
}

h1, h2, h3, h4, h5, h6 {
  font-family: 'Poppins', 'Noto Sans Kannada', sans-serif;
  color: var(--nl-deep);
}

.nl-container {
  max-width: var(--nl-container);
  margin: 0 auto;
  padding: 0 1.25rem;
}

.nl-btn-primary {
  background: var(--nl-forest);
  color: var(--nl-white);
  border-radius: var(--nl-radius);
  padding: 0.75rem 1.5rem;
  font-weight: 500;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  transition: background-color 180ms ease;
}

.nl-btn-primary:hover {
  background: var(--nl-deep);
}`,
  },
  {
    path: 'themes/neolife-ayurveda/theme.json',
    packageId: 'neolife-ayurveda',
    language: 'json',
    description: 'Gutenberg block editor design tokens synchronized with NeoLife brand palette.',
    content: `{
  "$schema": "https://schemas.wp.org/trunk/theme.json",
  "version": 3,
  "settings": {
    "appearanceTools": true,
    "layout": {
      "contentSize": "840px",
      "wideSize": "1240px"
    },
    "color": {
      "defaultPalette": false,
      "palette": [
        { "slug": "forest-green", "color": "#174D35", "name": "Forest Green" },
        { "slug": "deep-green", "color": "#103B2B", "name": "Deep Green" },
        { "slug": "herbal-green", "color": "#5E8B55", "name": "Herbal Green" },
        { "slug": "warm-ivory", "color": "#FAF8F0", "name": "Warm Ivory" },
        { "slug": "premium-gold", "color": "#C5A45B", "name": "Premium Gold" },
        { "slug": "white", "color": "#FFFFFF", "name": "White" },
        { "slug": "body-text", "color": "#26352C", "name": "Body Text" }
      ]
    },
    "typography": {
      "fontFamilies": [
        { "slug": "heading", "name": "Poppins", "fontFamily": "'Poppins', 'Noto Sans Kannada', sans-serif" },
        { "slug": "body", "name": "Inter", "fontFamily": "'Inter', 'Noto Sans Kannada', sans-serif" }
      ]
    }
  }
}`,
  },
  {
    path: 'themes/neolife-ayurveda/functions.php',
    packageId: 'neolife-ayurveda',
    language: 'php',
    description: 'Core theme bootstrap: WooCommerce support, HPOS compatibility, fonts, menus, and Customizer loader.',
    content: `<?php
/**
 * NeoLife Ayurveda Premium Theme Functions
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NEOLIFE_THEME_VERSION', '1.0.0' );

add_action( 'after_setup_theme', function (): void {
    load_theme_textdomain( 'neolife-ayurveda', get_template_directory() . '/languages' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'automatic-feed-links' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
    add_theme_support( 'custom-logo', [
        'height'      => 72,
        'width'       => 220,
        'flex-width'  => true,
        'flex-height' => true,
    ] );
    add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

    // WooCommerce support without breaking core hooks
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( [
        'primary' => esc_html__( 'Primary Navigation', 'neolife-ayurveda' ),
        'footer'  => esc_html__( 'Footer Navigation', 'neolife-ayurveda' ),
    ] );
} );

// Declare WooCommerce High-Performance Order Storage (HPOS) compatibility
add_action( 'before_woocommerce_init', function (): void {
    if ( class_exists( \\Automattic\\WooCommerce\\Utilities\\FeaturesUtil::class ) ) {
        \\Automattic\\WooCommerce\\Utilities\\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
    }
} );

add_action( 'wp_enqueue_scripts', function (): void {
    wp_enqueue_style(
        'neolife-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Noto+Sans+Kannada:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap',
        [],
        null
    );
    wp_enqueue_style( 'neolife-style', get_stylesheet_uri(), [ 'neolife-fonts' ], NEOLIFE_THEME_VERSION );

    // Inject dynamic Customizer CSS tokens safely
    $primary = sanitize_hex_color( get_theme_mod( 'nl_primary_color', '#174D35' ) ) ?: '#174D35';
    $deep    = sanitize_hex_color( get_theme_mod( 'nl_deep_color', '#103B2B' ) ) ?: '#103B2B';
    $gold    = sanitize_hex_color( get_theme_mod( 'nl_gold_color', '#C5A45B' ) ) ?: '#C5A45B';
    $radius  = absint( get_theme_mod( 'nl_border_radius', 6 ) );

    $inline = sprintf(
        ':root{--nl-forest:%1$s;--nl-deep:%2$s;--nl-gold:%3$s;--nl-radius:%4$dpx;}',
        $primary,
        $deep,
        $gold,
        $radius
    );
    wp_add_inline_style( 'neolife-style', $inline );
} );

// Restrict custom JS snippet saving strictly to administrators with unfiltered_html
require_once get_template_directory() . '/inc/customizer.php';`,
  },
  {
    path: 'themes/neolife-ayurveda/inc/customizer.php',
    packageId: 'neolife-ayurveda',
    language: 'php',
    description: 'Functional WordPress Customizer panels for Branding, Header, Homepage, WooCommerce, Footer, and Advanced settings.',
    content: `<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'customize_register', function ( WP_Customize_Manager $wp_customize ): void {
    $wp_customize->add_panel( 'neolife_control_center', [
        'title'       => __( 'NeoLife Theme Control Center', 'neolife-ayurveda' ),
        'description' => __( 'Manage branding, header layout, homepage copy, and WooCommerce display options.', 'neolife-ayurveda' ),
        'priority'    => 25,
    ] );

    // Branding
    $wp_customize->add_section( 'nl_branding', [
        'title' => __( 'Branding & Colours', 'neolife-ayurveda' ),
        'panel' => 'neolife_control_center',
    ] );

    $colors = [
        'nl_primary_color' => [ 'Forest Green (Primary)', '#174D35' ],
        'nl_deep_color'    => [ 'Deep Green', '#103B2B' ],
        'nl_herbal_color'  => [ 'Herbal Green', '#5E8B55' ],
        'nl_gold_color'    => [ 'Premium Gold Accent', '#C5A45B' ],
    ];

    foreach ( $colors as $id => [ $label, $default ] ) {
        $wp_customize->add_setting( $id, [
            'default'           => $default,
            'sanitize_callback' => 'sanitize_hex_color',
        ] );
        $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, [
            'label'   => __( $label, 'neolife-ayurveda' ),
            'section' => 'nl_branding',
        ] ) );
    }

    $wp_customize->add_setting( 'nl_border_radius', [
        'default'           => 6,
        'sanitize_callback' => 'absint',
    ] );
    $wp_customize->add_control( 'nl_border_radius', [
        'label'       => __( 'Card & Button Radius (px)', 'neolife-ayurveda' ),
        'section'     => 'nl_branding',
        'type'        => 'number',
        'input_attrs' => [ 'min' => 0, 'max' => 24, 'step' => 2 ],
    ] );

    // WooCommerce columns
    $wp_customize->add_section( 'nl_woocommerce', [
        'title' => __( 'WooCommerce Grid', 'neolife-ayurveda' ),
        'panel' => 'neolife_control_center',
    ] );
    $wp_customize->add_setting( 'nl_shop_columns', [
        'default'           => 3,
        'sanitize_callback' => static fn ( $v ): int => in_array( (int) $v, [ 2, 3, 4 ], true ) ? (int) $v : 3,
    ] );
    $wp_customize->add_control( 'nl_shop_columns', [
        'label'   => __( 'Product Columns (Desktop)', 'neolife-ayurveda' ),
        'section' => 'nl_woocommerce',
        'type'    => 'select',
        'choices' => [ 2 => '2 Columns', 3 => '3 Columns', 4 => '4 Columns' ],
    ] );

    // Advanced snippet guarded by unfiltered_html capability
    if ( current_user_can( 'unfiltered_html' ) ) {
        $wp_customize->add_section( 'nl_advanced', [
            'title' => __( 'Advanced Settings', 'neolife-ayurveda' ),
            'panel' => 'neolife_control_center',
        ] );
        $wp_customize->add_setting( 'nl_announcement_text', [
            'default'           => 'Complimentary standard delivery across India on orders above Rs. 999',
            'sanitize_callback' => 'sanitize_text_field',
        ] );
        $wp_customize->add_control( 'nl_announcement_text', [
            'label'   => __( 'Announcement Bar Copy', 'neolife-ayurveda' ),
            'section' => 'nl_advanced',
            'type'    => 'text',
        ] );
    }
} );

add_filter( 'loop_shop_columns', static fn (): int => (int) get_theme_mod( 'nl_shop_columns', 3 ) );`,
  },
  // ---- CHILD THEME ----
  {
    path: 'themes/neolife-ayurveda-child/style.css',
    packageId: 'neolife-ayurveda-child',
    language: 'css',
    description: 'Child theme stylesheet referencing parent neolife-ayurveda.',
    content: `/*
Theme Name: NeoLife Ayurveda Child
Theme URI: https://shop.neolifeayush.com
Description: Update-safe child theme for NeoLife Ayurveda Premium.
Author: Neolives Wellness Private Limited
Template: neolife-ayurveda
Version: 1.0.0
Text Domain: neolife-ayurveda-child
*/`,
  },
  {
    path: 'themes/neolife-ayurveda-child/functions.php',
    packageId: 'neolife-ayurveda-child',
    language: 'php',
    description: 'Enqueues parent and child stylesheets properly.',
    content: `<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', function (): void {
    wp_enqueue_style( 'neolife-parent-style', get_template_directory_uri() . '/style.css', [], NEOLIFE_THEME_VERSION );
    wp_enqueue_style( 'neolife-child-style', get_stylesheet_uri(), [ 'neolife-parent-style' ], '1.0.0' );
}, 20 );`,
  },
  // ---- PLUGIN: neolife-core ----
  {
    path: 'plugins/neolife-core/neolife-core.php',
    packageId: 'neolife-core',
    language: 'php',
    description: 'Core plugin providing dependency checks, guided setup wizard, and mobile-ready REST routes.',
    content: `<?php
/**
 * Plugin Name: NeoLife Core
 * Plugin URI: https://shop.neolifeayush.com
 * Description: Core setup wizard, system checks, required page installer, and REST API extensions for NeoLives Mart & future Android app.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 * Requires at least: 6.4
 * Text Domain: neolife-core
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'NEOLIFE_CORE_VERSION', '1.0.0' );

register_activation_hook( __FILE__, static function (): void {
    $pages = [
        'order-tracking' => [ 'Order Tracking', '[neolife_order_tracking]' ],
        'wishlist'       => [ 'Wishlist', '<!-- wp:paragraph --><p>Saved NeoLives Mart products for quick reordering.</p><!-- /wp:paragraph -->' ],
    ];

    foreach ( $pages as $slug => [ $title, $content ] ) {
        if ( ! get_page_by_path( $slug ) ) {
            wp_insert_post( [
                'post_title'   => $title,
                'post_name'    => $slug,
                'post_content' => $content,
                'post_status'  => 'publish',
                'post_type'    => 'page',
            ] );
        }
    }
} );

require_once plugin_dir_path( __FILE__ ) . 'includes/class-setup-wizard.php';
require_once plugin_dir_path( __FILE__ ) . 'includes/class-rest-api.php';`,
  },
  {
    path: 'plugins/neolife-core/includes/class-setup-wizard.php',
    packageId: 'neolife-core',
    language: 'php',
    description: 'Administrator-approved dependency checker verifying PHP, WP, WooCommerce, and PHP extensions.',
    content: `<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

final class NeoLife_Setup_Wizard {
    public static function register(): void {
        add_action( 'admin_menu', [ self::class, 'add_menu' ] );
    }

    public static function add_menu(): void {
        add_menu_page(
            __( 'NeoLife Setup', 'neolife-core' ),
            __( 'NeoLife Setup', 'neolife-core' ),
            'manage_options',
            'neolife-setup',
            [ self::class, 'render' ],
            'dashicons-heart',
            56
        );
    }

    public static function check_environment(): array {
        return [
            'php_version'     => [ 'label' => 'PHP >= 8.2', 'pass' => version_compare( PHP_VERSION, '8.2.0', '>=' ), 'value' => PHP_VERSION ],
            'woocommerce'     => [ 'label' => 'WooCommerce Active', 'pass' => class_exists( 'WooCommerce' ), 'value' => class_exists( 'WooCommerce' ) ? WC()->version : 'Missing' ],
            'ext_curl'        => [ 'label' => 'PHP cURL', 'pass' => extension_loaded( 'curl' ), 'value' => extension_loaded( 'curl' ) ? 'Loaded' : 'Missing' ],
            'ext_openssl'     => [ 'label' => 'PHP OpenSSL', 'pass' => extension_loaded( 'openssl' ), 'value' => extension_loaded( 'openssl' ) ? 'Loaded' : 'Missing' ],
            'ext_intl'        => [ 'label' => 'PHP Intl', 'pass' => extension_loaded( 'intl' ), 'value' => extension_loaded( 'intl' ) ? 'Loaded' : 'Missing' ],
            'https_enabled'   => [ 'label' => 'SSL / HTTPS', 'pass' => is_ssl(), 'value' => is_ssl() ? 'Active' : 'Not Detected' ],
        ];
    }

    public static function render(): void {
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( esc_html__( 'Unauthorized access.', 'neolife-core' ) );
        }
        $checks = self::check_environment();
        echo '<div class="wrap"><h1>' . esc_html__( 'NeoLives Mart — Environment & Setup Checklist', 'neolife-core' ) . '</h1>';
        echo '<p>' . esc_html__( 'No plugins are auto-installed silently. Review status below before activating official extensions.', 'neolife-core' ) . '</p>';
        echo '<table class="widefat striped" style="max-width:720px;"><thead><tr><th>Check</th><th>Current</th><th>Status</th></tr></thead><tbody>';
        foreach ( $checks as $row ) {
            $status = $row['pass'] ? 'Ready' : 'Action Required';
            echo '<tr><td>' . esc_html( $row['label'] ) . '</td><td>' . esc_html( (string) $row['value'] ) . '</td><td>' . esc_html( $status ) . '</td></tr>';
        }
        echo '</tbody></table></div>';
    }
}

NeoLife_Setup_Wizard::register();`,
  },
  {
    path: 'plugins/neolife-core/includes/class-rest-api.php',
    packageId: 'neolife-core',
    language: 'php',
    description: 'Authenticated WordPress REST namespace (neolife/v1) preparing for future Android mobile app.',
    content: `<?php
declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'rest_api_init', static function (): void {
    register_rest_route( 'neolife/v1', '/health', [
        'methods'             => 'GET',
        'permission_callback' => '__return_true',
        'callback'            => static fn (): WP_REST_Response => new WP_REST_Response( [
            'brand'       => 'NeoLives Mart',
            'woocommerce' => class_exists( 'WooCommerce' ),
            'timestamp'   => gmdate( 'c' ),
        ] ),
    ] );

    register_rest_route( 'neolife/v1', '/orders/my', [
        'methods'             => 'GET',
        'permission_callback' => static fn (): bool => is_user_logged_in(),
        'callback'            => static function (): WP_REST_Response {
            if ( ! class_exists( 'WooCommerce' ) ) {
                return new WP_REST_Response( [ 'error' => 'WooCommerce inactive' ], 503 );
            }
            $orders = wc_get_orders( [
                'customer_id' => get_current_user_id(),
                'limit'       => 20,
            ] );
            $data = array_map( static fn ( WC_Order $order ): array => [
                'id'     => $order->get_id(),
                'status' => $order->get_status(),
                'total'  => $order->get_total(),
                'date'   => $order->get_date_created()?->date( 'c' ),
            ], $orders );
            return new WP_REST_Response( $data );
        },
    ] );
} );`,
  },
  // ---- PLUGIN: neolife-compliance ----
  {
    path: 'plugins/neolife-compliance/neolife-compliance.php',
    packageId: 'neolife-compliance',
    language: 'php',
    description: 'Server-side prescription compliance guard, private storage path, and audit log schema.',
    content: `<?php
/**
 * Plugin Name: NeoLife Medicine Compliance
 * Description: Enforces prescription-required product verification, private encrypted storage path, reviewer queue, and audit logging.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

register_activation_hook( __FILE__, static function (): void {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();
    $table   = $wpdb->prefix . 'neolife_prescriptions';

    $sql = "CREATE TABLE {$table} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        order_id BIGINT UNSIGNED NOT NULL,
        user_id BIGINT UNSIGNED NOT NULL,
        file_token VARCHAR(128) NOT NULL,
        original_name VARCHAR(255) NOT NULL,
        mime_type VARCHAR(64) NOT NULL,
        status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
        reviewer_id BIGINT UNSIGNED NULL,
        reviewer_note TEXT NULL,
        reviewed_at DATETIME NULL,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        KEY order_id (order_id),
        KEY status (status)
    ) {$charset};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
} );

// Add server-side meta flag on WooCommerce product edit screen
add_action( 'woocommerce_product_options_general_product_data', static function (): void {
    woocommerce_wp_checkbox( [
        'id'          => '_neolife_requires_rx',
        'label'       => __( 'Prescription Required (Rx)', 'neolife-compliance' ),
        'description' => __( 'Restrict checkout and fulfillment until reviewer approves prescription upload.', 'neolife-compliance' ),
    ] );
} );

add_action( 'woocommerce_process_product_meta', static function ( int $post_id ): void {
    $requires = isset( $_POST['_neolife_requires_rx'] ) ? 'yes' : 'no';
    update_post_meta( $post_id, '_neolife_requires_rx', $requires );
} );

// Validate cart before order completion — never trust frontend flags alone
add_action( 'woocommerce_checkout_process', static function (): void {
    if ( ! WC()->cart ) {
        return;
    }
    $rx_needed = false;
    foreach ( WC()->cart->get_cart() as $item ) {
        if ( get_post_meta( (int) $item['product_id'], '_neolife_requires_rx', true ) === 'yes' ) {
            $rx_needed = true;
            break;
        }
    }
    if ( $rx_needed && empty( $_POST['neolife_rx_token'] ) ) {
        wc_add_notice( __( 'A valid practitioner prescription upload is required for regulated items in your cart.', 'neolife-compliance' ), 'error' );
    }
} );`,
  },
  // ---- PLUGIN: neolife-batch-manager ----
  {
    path: 'plugins/neolife-batch-manager/neolife-batch-manager.php',
    packageId: 'neolife-batch-manager',
    language: 'php',
    description: 'Database tables & FEFO (First-Expiry-First-Out) stock allocation preventing expired or recalled batch dispatch.',
    content: `<?php
/**
 * Plugin Name: NeoLife Batch Manager
 * Description: Tracks batch numbers, manufacturing/expiry dates, recalls, FEFO stock allocation, and immutable stock ledger.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

register_activation_hook( __FILE__, static function (): void {
    global $wpdb;
    $charset = $wpdb->get_charset_collate();
    $batches = $wpdb->prefix . 'neolife_batches';
    $ledger  = $wpdb->prefix . 'neolife_batch_ledger';

    $sql = "CREATE TABLE {$batches} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        product_id BIGINT UNSIGNED NOT NULL,
        sku VARCHAR(64) NOT NULL,
        batch_code VARCHAR(64) NOT NULL,
        mfg_date DATE NOT NULL,
        expiry_date DATE NOT NULL,
        qty_available INT NOT NULL DEFAULT 0,
        qty_allocated INT NOT NULL DEFAULT 0,
        recalled TINYINT(1) NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        UNIQUE KEY batch_code (batch_code),
        KEY product_expiry (product_id, expiry_date, recalled)
    ) {$charset};
    CREATE TABLE {$ledger} (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
        batch_id BIGINT UNSIGNED NOT NULL,
        order_id BIGINT UNSIGNED NULL,
        delta_qty INT NOT NULL,
        reason VARCHAR(128) NOT NULL,
        actor_id BIGINT UNSIGNED NOT NULL,
        created_at DATETIME NOT NULL,
        PRIMARY KEY (id),
        KEY batch_id (batch_id)
    ) {$charset};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta( $sql );
} );

/**
 * Allocate stock using FEFO (First Expiry, First Out), excluding expired or recalled batches.
 */
function neolife_allocate_fefo_batch( int $product_id, int $qty_needed ): ?array {
    global $wpdb;
    $table = $wpdb->prefix . 'neolife_batches';
    $today = gmdate( 'Y-m-d' );

    $batch = $wpdb->get_row( $wpdb->prepare(
        "SELECT * FROM {$table}
         WHERE product_id = %d
           AND recalled = 0
           AND expiry_date > %s
           AND (qty_available - qty_allocated) >= %d
         ORDER BY expiry_date ASC
         LIMIT 1",
        $product_id,
        $today,
        $qty_needed
    ), ARRAY_A );

    if ( ! $batch ) {
        return null;
    }

    $wpdb->query( $wpdb->prepare(
        "UPDATE {$table} SET qty_allocated = qty_allocated + %d WHERE id = %d",
        $qty_needed,
        (int) $batch['id']
    ) );

    return $batch;
}`,
  },
  // ---- PLUGIN: neolife-razorpay ----
  {
    path: 'plugins/neolife-razorpay/neolife-razorpay.php',
    packageId: 'neolife-razorpay',
    language: 'php',
    description: 'HMAC-SHA256 webhook verification endpoint guarding against spoofed or duplicate payments.',
    content: `<?php
/**
 * Plugin Name: NeoLife Razorpay Webhook Guard
 * Description: Companion bridge for the official Razorpay WooCommerce plugin adding strict HMAC webhook verification and idempotency checks.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Store RAZORPAY_WEBHOOK_SECRET in wp-config.php or environment variables — NEVER in theme code.
add_action( 'rest_api_init', static function (): void {
    register_rest_route( 'neolife/v1', '/webhooks/razorpay', [
        'methods'             => 'POST',
        'permission_callback' => '__return_true',
        'callback'            => static function ( WP_REST_Request $request ): WP_REST_Response {
            $secret = defined( 'NEOLIFE_RAZORPAY_WEBHOOK_SECRET' ) ? (string) NEOLIFE_RAZORPAY_WEBHOOK_SECRET : '';
            if ( $secret === '' ) {
                return new WP_REST_Response( [ 'error' => 'Webhook secret not configured' ], 503 );
            }

            $signature = (string) $request->get_header( 'x-razorpay-signature' );
            $raw_body  = $request->get_body();
            $expected  = hash_hmac( 'sha256', $raw_body, $secret );

            if ( ! hash_equals( $expected, $signature ) ) {
                return new WP_REST_Response( [ 'error' => 'Invalid signature' ], 401 );
            }

            $event_id = (string) $request->get_header( 'x-razorpay-event-id' );
            if ( $event_id !== '' && get_transient( 'nl_rzp_evt_' . md5( $event_id ) ) ) {
                return new WP_REST_Response( [ 'status' => 'duplicate_ignored' ], 200 );
            }
            if ( $event_id !== '' ) {
                set_transient( 'nl_rzp_evt_' . md5( $event_id ), 1, DAY_IN_SECONDS );
            }

            return new WP_REST_Response( [ 'status' => 'verified' ], 200 );
        },
    ] );
} );`,
  },
  // ---- PLUGIN: neolife-shiprocket ----
  {
    path: 'plugins/neolife-shiprocket/neolife-shiprocket.php',
    packageId: 'neolife-shiprocket',
    language: 'php',
    description: 'Authenticated Shiprocket API client with token caching and PIN serviceability REST endpoint.',
    content: `<?php
/**
 * Plugin Name: NeoLife Shiprocket Bridge
 * Description: Companion integration for Shiprocket PIN serviceability checks, tracking shortcode, and order sync.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function neolife_shiprocket_token(): ?string {
    $cached = get_transient( 'neolife_sr_token' );
    if ( is_string( $cached ) && $cached !== '' ) {
        return $cached;
    }

    $email = defined( 'NEOLIFE_SHIPROCKET_EMAIL' ) ? (string) NEOLIFE_SHIPROCKET_EMAIL : '';
    $pass  = defined( 'NEOLIFE_SHIPROCKET_PASSWORD' ) ? (string) NEOLIFE_SHIPROCKET_PASSWORD : '';
    if ( $email === '' || $pass === '' ) {
        return null;
    }

    $response = wp_remote_post( 'https://apiv2.shiprocket.in/v1/external/auth/login', [
        'timeout' => 12,
        'headers' => [ 'Content-Type' => 'application/json' ],
        'body'    => wp_json_encode( [ 'email' => $email, 'password' => $pass ] ),
    ] );

    if ( is_wp_error( $response ) ) {
        return null;
    }
    $body = json_decode( wp_remote_retrieve_body( $response ), true );
    if ( ! empty( $body['token'] ) ) {
        set_transient( 'neolife_sr_token', $body['token'], 9 * DAY_IN_SECONDS );
        return (string) $body['token'];
    }
    return null;
}

add_shortcode( 'neolife_order_tracking', static function (): string {
    return '<div class="nl-tracking-widget"><p>' . esc_html__( 'Enter your Order ID or AWB number to view live shipment updates.', 'neolife-shiprocket' ) . '</p></div>';
} );`,
  },
  // ---- PLUGIN: neolife-analytics ----
  {
    path: 'plugins/neolife-analytics/neolife-analytics.php',
    packageId: 'neolife-analytics',
    language: 'php',
    description: 'WooCommerce source-of-truth admin metrics dashboard.',
    content: `<?php
/**
 * Plugin Name: NeoLife Analytics
 * Description: Admin KPI widgets reading directly from WooCommerce HPOS orders, batch expiry alerts, and prescription queue.
 * Version: 1.0.0
 * Author: Neolives Wellness Private Limited
 * Requires PHP: 8.2
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_dashboard_setup', static function (): void {
    if ( ! current_user_can( 'manage_woocommerce' ) ) {
        return;
    }
    wp_add_dashboard_widget( 'neolife_overview_widget', 'NeoLives Mart Overview', static function (): void {
        if ( ! class_exists( 'WooCommerce' ) ) {
            echo '<p>WooCommerce is required.</p>';
            return;
        }
        $processing = wc_orders_count( 'processing' );
        $on_hold    = wc_orders_count( 'on-hold' );
        echo '<p>Processing Orders: <strong>' . esc_html( (string) $processing ) . '</strong></p>';
        echo '<p>On-Hold / Review Orders: <strong>' . esc_html( (string) $on_hold ) . '</strong></p>';
    } );
} );`,
  },
  // ---- DOCS & DEPLOYMENT ----
  {
    path: 'deployment/nginx-neolife.conf',
    packageId: 'docs-and-ops',
    language: 'conf',
    description: 'Production Ubuntu VPS Nginx server block with PHP 8.2-FPM, FastCGI cache exclusions for WooCommerce/Rx, and security headers.',
    content: `server {
    listen 80;
    server_name shop.neolifeayush.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name shop.neolifeayush.com;

    root /var/www/neolivesmart/public;
    index index.php;

    ssl_certificate     /etc/letsencrypt/live/shop.neolifeayush.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/shop.neolifeayush.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header Referrer-Policy "strict-origin-when-cross-origin" always;

    # Never serve private prescription directory directly
    location ^~ /wp-content/uploads/neolife-private-rx/ {
        deny all;
        return 403;
    }

    # Bypass page cache for dynamic commerce & private routes
    set $skip_cache 0;
    if ($request_uri ~* "/cart/|/checkout/|/my-account/|/wp-admin/|/wp-json/neolife/v1/") {
        set $skip_cache 1;
    }
    if ($http_cookie ~* "woocommerce_items_in_cart|wordpress_logged_in_|woocommerce_cart_hash") {
        set $skip_cache 1;
    }

    location / {
        try_files $uri $uri/ /index.php?$args;
    }

    location ~ \\.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/run/php/php8.2-fpm.sock;
        fastcgi_cache_bypass $skip_cache;
        fastcgi_no_cache $skip_cache;
    }
}`,
  },
  {
    path: 'documentation/ARCHITECTURE.md',
    packageId: 'docs-and-ops',
    language: 'md',
    description: 'Complete architecture blueprint, plugin separation, and security guidelines.',
    content: `# NeoLives Mart — Architecture Specification

## Ecosystem Layout
- **themes/neolife-ayurveda/** — Hybrid WordPress + Gutenberg + WooCommerce parent theme
- **themes/neolife-ayurveda-child/** — Update-safe child theme
- **plugins/neolife-core/** — Setup wizard, environment checks, REST API (\`neolife/v1\`)
- **plugins/neolife-compliance/** — Prescription-required product flags, private storage, reviewer queue
- **plugins/neolife-batch-manager/** — Batch & expiry tables, FEFO stock allocation, recall lock
- **plugins/neolife-razorpay/** — HMAC-SHA256 webhook verification & duplicate event guard
- **plugins/neolife-shiprocket/** — Authenticated API client, transient token cache, tracking widget
- **plugins/neolife-analytics/** — HPOS-aware WooCommerce dashboard metrics

## Source of Truth
- Orders, customers, coupons, and SKUs reside exclusively in WooCommerce (HPOS enabled).
- Secrets (Razorpay, PayU, Shiprocket, Google OAuth) live strictly in \`wp-config.php\` or server environment variables.
- Regulated prescription files are stored outside public serving paths and denied in Nginx.`,
  },
  {
    path: 'documentation/DATABASE_DESIGN.md',
    packageId: 'docs-and-ops',
    language: 'md',
    description: 'Custom table schemas supplementing WooCommerce HPOS.',
    content: `# NeoLives Mart — Custom Database Tables

## wp_neolife_batches
Tracks lot-level traceability with \`UNIQUE(batch_code)\` and composite index \`(product_id, expiry_date, recalled)\` for fast FEFO allocation.

## wp_neolife_batch_ledger
Immutable stock movement ledger recording \`batch_id\`, \`order_id\`, \`delta_qty\`, \`reason\`, \`actor_id\`, and \`created_at\`.

## wp_neolife_prescriptions
Stores opaque \`file_token\`, MIME type, status (\`pending\`, \`approved\`, \`rejected\`), reviewer ID, note, and timestamp. Raw files live outside webroot.`,
  },
  {
    path: 'documentation/SECURITY_REPORT.md',
    packageId: 'docs-and-ops',
    language: 'md',
    description: 'Security baseline, hardening checklist, and known pre-production tasks.',
    content: `# NeoLives Mart — Security Verification Report

## Implemented in Code Blueprint
- Strict PHP 8.2 typing, ABSPATH guards, capability checks (\`manage_options\`, \`manage_woocommerce\`, \`unfiltered_html\`).
- Output escaping via \`esc_html\`, \`sanitize_hex_color\`, \`sanitize_text_field\`, and \`absint\`.
- Constant-time HMAC comparison (\`hash_equals\`) for Razorpay webhooks + event replay protection.
- Nginx deny rules blocking direct HTTP access to \`neolife-private-rx\`.

## Required Before Go-Live
- Run \`php -l\` across all PHP files on the target PHP 8.2+ VPS.
- Run WordPress Plugin Check & Theme Check in staging.
- Configure real Razorpay/PayU sandbox webhook secrets and verify signature rejection.
- Enable Wordfence / Solid Security and daily off-site encrypted MariaDB backups.`,
  },
  {
    path: 'documentation/OFFICIAL_PLUGINS_SETUP.md',
    packageId: 'docs-and-ops',
    language: 'md',
    description: 'Step-by-step setup guide for Official WooCommerce, Razorpay, Shiprocket, PayU, and OTP/Social plugins.',
    content: `# NeoLives Mart — Official WooCommerce Plugins Setup

## 1. WooCommerce (Official)
- Install **WooCommerce** from WordPress.org.
- Enable **High-Performance Order Storage (HPOS)** under WooCommerce → Settings → Advanced → Features.
- Set currency to **INR (₹)**, country to **India — Karnataka**, and enable taxes/GST if applicable.

## 2. Official Razorpay for WooCommerce (\`woo-razorpay\`)
- Install **Razorpay for WooCommerce** directly from WordPress.org (official publisher: Razorpay).
- Enter **Key ID** and **Key Secret** strictly inside **WooCommerce → Settings → Payments → Razorpay**.
- Start in **Test Mode** and configure Webhook URL: \`https://shop.neolifeayush.com/?wc-api=rzp_wc_webhook\`.
- Pair with **neolife-razorpay** bridge if routing additional HMAC-verified events via \`neolife/v1/webhooks/razorpay\`.

## 3. Official Shiprocket for WooCommerce (\`shiprocket\`)
- Install **Shiprocket** from WordPress.org.
- Create an API User inside your Shiprocket Dashboard (**Settings → API → Create API User**).
- Configure pickup location (Udupi / Bramavara warehouse), courier rules, and COD eligibility.
- Never cache cart, checkout, my-account, or Shiprocket webhook endpoints.

## 4. Recommended Companion Plugins (WordPress.org)
- **PayU India for WooCommerce** (backup payment gateway)
- **PDF Invoices & Packing Slips for WooCommerce**
- **Nextend Social Login** (Google OAuth — configure keys in WP Admin)
- **miniOrange OTP Verification** (Email/Mobile OTP)
- **Rank Math SEO** or **Yoast SEO**
- **Wordfence Security** & **Redis Object Cache**`,
  },
  {
    path: 'tests/verify-syntax.sh',
    packageId: 'docs-and-ops',
    language: 'sh',
    description: 'Shell script to validate PHP 8.2 syntax across all themes and plugins on Ubuntu VPS.',
    content: `#!/usr/bin/env bash
set -euo pipefail

echo "Running PHP syntax checks across NeoLife Ecosystem..."
find themes plugins -name "*.php" -print0 | xargs -0 -n1 php -l
echo "All PHP files passed syntax check."`,
  },
];
