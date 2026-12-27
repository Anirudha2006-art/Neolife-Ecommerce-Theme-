# NeoLives Mart — WordPress Plugin Compatibility Matrix (v2.0.0)

**Theme:** NeoLives Mart Enterprise Ayurveda (`neolife-ayurveda`)  
**Version:** 2.0.0  
**Architecture:** Native WordPress PHP 8.2+, HTML5, CSS3, Vanilla JS, Gutenberg `theme.json` v3, WooCommerce Hooks, AJAX Fragments & Shortcodes.

> **Important Honesty Note:** PHP CLI (`php -l`) and a live WordPress/WooCommerce staging server are not available inside this build environment. All templates and modules below were statically checked using Node.js structural validation (balanced delimiters, JSON syntax, theme header metadata, banned helper scans, and non-fabricated legal checks). Every integration is marked **Ready for Staging Test** and must be verified against live plugin versions on a PHP 8.2+ WordPress staging site before production activation.

| Category | Official / Supported Plugin | Integration Method | Dependencies | Testing Status |
| :--- | :--- | :--- | :--- | :--- |
| **eCommerce Core** | **WooCommerce** | `add_theme_support('woocommerce')`, HPOS (`custom_order_tables`) declaration, dynamic mega menu, predictive AJAX search (`neolife_live_search`), Quick View (`neolife_quick_view`), slide-out mini-cart drawer (`woocommerce_mini_cart()`), `archive-product.php`, `single-product.php`, `woocommerce.php`, classic shortcodes & Blocks CSS polish. | WordPress 6.4+, PHP 8.2+ | Ready for Staging Test |
| **Payments (Primary)** | **Razorpay for WooCommerce (`woo-razorpay`)** | Preserves all classic & checkout payment hooks (`woocommerce_review_order_before_payment`, `woocommerce_after_checkout_form`, order receipt hooks). Zero hardcoded credentials or theme payment logic. | WooCommerce, Razorpay Account | Ready for Staging Test (Sandbox required) |
| **Payments (Backup)** | **PayU India for WooCommerce** | Preserves native WooCommerce checkout hooks & gateway rendering. Zero modification to plugin files. | WooCommerce, PayU Merchant Account | Ready for Staging Test (Sandbox required) |
| **Shipping** | **Shiprocket for WooCommerce** | Preserves WooCommerce shipping zones, order status hooks, PDP extension slot (`neolife_after_single_product_summary_meta` for PIN check widgets), and order tracking page template. | WooCommerce, Shiprocket API User | Ready for Staging Test (API test required) |
| **SEO & Schema** | **Rank Math SEO / Yoast SEO** | Auto-detects `rank_math_the_breadcrumbs()` / `yoast_breadcrumb()` and disables duplicate WooCommerce breadcrumbs. Zero conflicting JSON-LD injected by theme. | WordPress | Ready for Staging Test |
| **Page Builders** | **Elementor / Elementor Pro** | Registers Theme Builder locations (`header`, `footer`) and bypasses homepage/page wrapper when `_elementor_edit_mode === 'builder'`. | Elementor | Ready for Staging Test |
| **Block Editor** | **Gutenberg & Core Widgets** | `theme.json` v3 palette (`#073B2B`, `#0C5138`, `#477B55`, `#C6A45B`, `#F8F6EF`, `#FFFFFF`, `#202720`), fluid typography, wide alignments, sidebars (`shop-sidebar`, `sidebar-1`, `footer-1`). | WordPress 6.4+ | Ready for Staging Test |
| **Multilingual** | **WPML / Polylang** | `load_theme_textdomain('neolife-ayurveda')`, `pll_register_string()`, `pll_the_languages()`, `wpml_add_language_selector`, `Noto Sans Kannada`, RTL stylesheet support. | WPML or Polylang | Ready for Staging Test |
| **Security** | **Wordfence / Solid Security** | Strict `ABSPATH` guards, `check_ajax_referer()` nonces on AJAX routes, `sanitize_text_field`/`sanitize_hex_color`/`absint`/`wp_unslash`, `esc_html`/`esc_url`/`esc_attr`/`wp_kses_post`. Zero bundled third-party scripts. | WordPress | Ready for Staging Test |
| **Caching / Perf** | **LiteSpeed Cache / WP Rocket / Cloudflare** | Zero conflicting cache layers. Ensure `/cart/`, `/checkout/`, `/my-account/`, `wc-ajax`, and `admin-ajax.php` remain excluded from full-page cache. | Hosting / CDN | Ready for Staging Test |
| **SMTP / Email** | **WP Mail SMTP / FluentSMTP** | Uses native WordPress `wp_mail()` and WooCommerce emails without overriding mailer hooks. | WordPress | Ready for Staging Test |
| **Marketing & Forms** | **MailPoet / FluentCRM / Fluent Forms / CF7** | Optional Customizer shortcode slot (`nl_newsletter_shortcode`) executed safely via `neolife_render_shortcode_safe()`. | Active Form/CRM Plugin | Ready for Staging Test |
| **Analytics & Support** | **Google Site Kit / Tawk.to / WhatsApp plugins** | Keeps standard `wp_head()` and `wp_footer()` injection points untouched. | WordPress | Ready for Staging Test |
| **Custom Fields** | **Advanced Custom Fields (ACF)** | Conditional PDP tabs automatically render `ingredients`, `usage_directions`, and `manufacturer_details` / `regulatory_info` **only when populated** via ACF or post meta. | ACF (optional) | Ready for Staging Test |
| **Subscriptions & Memberships** | **WooCommerce Subscriptions / Memberships** | Native templates and hooks preserved throughout PDP, cart, checkout, and My Account. | WooCommerce | Ready for Staging Test |
| **Invoices & Wishlists** | **PDF Invoices & Packing Slips / YITH / TI Wishlist** | Order table & My Account hooks untouched. Optional wishlist overlay auto-detected via `shortcode_exists('ti_wishlists_addtowishlist')` / `shortcode_exists('yith_wcwl_add_to_wishlist')`. | WooCommerce | Ready for Staging Test |
| **Social Login & OTP** | **Nextend Social Login / miniOrange OTP** | Optional Customizer shortcode slot (`nl_social_login_shortcode`) rendered via `woocommerce_login_form_end` and `woocommerce_register_form_end`. | WooCommerce + Auth Plugin | Ready for Staging Test |

## New Enterprise v2.0.0 Theme Modules

- **Header & Navigation:** Dismissible announcement bar, dynamic WooCommerce Mega Menu (`template-parts/mega-menu.php`), debounced predictive AJAX search (`inc/ajax.php`), mobile category accordion.
- **Commerce UX:** Slide-out AJAX mini-cart drawer (`template-parts/mini-cart-drawer.php`), Product Quick View modal (`assets/js/shop.js`), secondary gallery image hover swap, Grid/List catalog toggle, active filter chips, mobile filter drawer, conditional PDP metadata tabs, sticky mobile PDP Add to Bag bar.
- **Legal & Policies Centre:** Preserved 22 Indian eCommerce draft policies + hub under `Appearance → Legal & Policies` (`inc/legal-content.php`, `inc/legal-manager.php`). Zero fabricated GSTIN, CIN, licence, phone, email, or address values.
