<?php
/**
 * Appearance → NeoLives Setup Admin Screen
 *
 * Shows the theme homepage screenshot preview (screenshot.png), audits core
 * WooCommerce pages & shortcodes, and offers one-click nonce-protected setup
 * for missing Cart / Checkout / My Account / Sign Up / Order Tracking pages
 * plus enabling customer registration on My Account.
 *
 * @package NeoLife_Ayurveda
 * @version 2.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register Appearance → NeoLives Setup admin page.
 */
function neolife_register_setup_admin_page(): void {
	add_theme_page(
		__( 'NeoLives Mart Setup', 'neolife-ayurveda' ),
		__( 'NeoLives Setup', 'neolife-ayurveda' ),
		'manage_options',
		'neolife-setup',
		'neolife_render_setup_admin_page'
	);
}
add_action( 'admin_menu', 'neolife_register_setup_admin_page' );

/**
 * Inspect whether a page exists containing the required shortcode.
 *
 * @return array{exists: bool, page_id: int, url: string, has_shortcode: bool, label: string}
 */
function neolife_inspect_wc_page( string $option_key, string $fallback_slug, string $shortcode, string $label ): array {
	$page_id = '' !== $option_key ? (int) get_option( $option_key, 0 ) : 0;
	$post    = $page_id > 0 ? get_post( $page_id ) : null;

	if ( ! $post instanceof WP_Post || 'trash' === $post->post_status ) {
		$found = get_page_by_path( $fallback_slug );
		if ( $found instanceof WP_Post && 'trash' !== $found->post_status ) {
			$post    = $found;
			$page_id = (int) $found->ID;
		} else {
			$post    = null;
			$page_id = 0;
		}
	}

	$has_sc = false;
	if ( $post instanceof WP_Post ) {
		$content = (string) $post->post_content;
		$has_sc  = false !== stripos( $content, $shortcode ) || ( '[woocommerce_cart]' === $shortcode && false !== stripos( $content, 'wp:woocommerce/cart' ) ) || ( '[woocommerce_checkout]' === $shortcode && false !== stripos( $content, 'wp:woocommerce/checkout' ) );
	}

	return [
		'exists'        => $post instanceof WP_Post && 'publish' === $post->post_status,
		'page_id'       => $page_id,
		'url'           => $post instanceof WP_Post ? (string) get_permalink( $post ) : '',
		'has_shortcode' => $has_sc,
		'label'         => $label,
	];
}

/**
 * Create missing WooCommerce shortcode pages and optionally enable registration.
 * Never overwrites existing page content.
 *
 * @return string[] Status messages.
 */
function neolife_run_wc_shortcode_setup( bool $enable_reg ): array {
	$messages = [];
	$pages    = [
		[
			'option'    => 'page_on_front',
			'slug'      => 'home',
			'title'     => __( 'Home', 'neolife-ayurveda' ),
			'shortcode' => '',
			'template'  => '',
			'is_home'   => true,
		],
		[
			'option'    => 'woocommerce_shop_page_id',
			'slug'      => 'shop',
			'title'     => __( 'Shop', 'neolife-ayurveda' ),
			'shortcode' => '',
			'template'  => '',
		],
		[
			'option'    => 'woocommerce_cart_page_id',
			'slug'      => 'cart',
			'title'     => __( 'Cart', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_cart]',
			'template'  => '',
		],
		[
			'option'    => 'woocommerce_checkout_page_id',
			'slug'      => 'checkout',
			'title'     => __( 'Checkout', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_checkout]',
			'template'  => '',
		],
		[
			'option'    => 'woocommerce_myaccount_page_id',
			'slug'      => 'my-account',
			'title'     => __( 'My Account', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_my_account]',
			'template'  => 'page-templates/page-my-account.php',
		],
		[
			'option'    => '',
			'slug'      => 'login',
			'title'     => __( 'Login', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_my_account]',
			'template'  => 'page-templates/page-my-account.php',
		],
		[
			'option'    => '',
			'slug'      => 'sign-up',
			'title'     => __( 'Sign Up', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_my_account]',
			'template'  => 'page-templates/page-my-account.php',
		],
		[
			'option'    => '',
			'slug'      => 'order-tracking',
			'title'     => __( 'Order Tracking', 'neolife-ayurveda' ),
			'shortcode' => '[woocommerce_order_tracking]',
			'template'  => 'page-templates/page-tracking.php',
		],
		[
			'option'    => '',
			'slug'      => 'wishlist',
			'title'     => __( 'Wishlist', 'neolife-ayurveda' ),
			'shortcode' => '[neolife_wishlist_page]',
			'template'  => 'page-templates/page-my-account.php',
		],
	];

	foreach ( $pages as $cfg ) {
		$is_home     = ! empty( $cfg['is_home'] );
		$existing_id = '' !== $cfg['option'] ? (int) get_option( $cfg['option'], 0 ) : 0;
		$post        = $existing_id > 0 ? get_post( $existing_id ) : get_page_by_path( $cfg['slug'] );

		if ( $post instanceof WP_Post && 'trash' !== $post->post_status ) {
			if ( '' !== $cfg['option'] && 0 === $existing_id ) {
				update_option( $cfg['option'], (int) $post->ID );
				if ( $is_home && 'page' !== get_option( 'show_on_front' ) ) {
					update_option( 'show_on_front', 'page' );
				}
				$messages[] = sprintf( __( 'Linked existing "%s" page in WordPress/WooCommerce settings.', 'neolife-ayurveda' ), $cfg['title'] );
			}
			continue;
		}

		$new_id = wp_insert_post(
			[
				'post_title'   => $cfg['title'],
				'post_name'    => $cfg['slug'],
				'post_content' => $cfg['shortcode'],
				'post_status'  => 'publish',
				'post_type'    => 'page',
			],
			true
		);

		if ( is_wp_error( $new_id ) ) {
			$messages[] = sprintf( __( 'Could not create "%1$s": %2$s', 'neolife-ayurveda' ), $cfg['title'], $new_id->get_error_message() );
			continue;
		}

		if ( '' !== $cfg['template'] ) {
			update_post_meta( (int) $new_id, '_wp_page_template', $cfg['template'] );
		}
		if ( '' !== $cfg['option'] ) {
			update_option( $cfg['option'], (int) $new_id );
		}
		if ( $is_home && 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
		}
		$messages[] = '' !== $cfg['shortcode']
			? sprintf( __( 'Created "%1$s" page with %2$s.', 'neolife-ayurveda' ), $cfg['title'], $cfg['shortcode'] )
			: sprintf( __( 'Created "%s" page in WordPress Pages.', 'neolife-ayurveda' ), $cfg['title'] );
	}

	if ( function_exists( 'neolife_install_missing_legal_pages' ) ) {
		$legal_msgs = neolife_install_missing_legal_pages();
		if ( is_array( $legal_msgs ) ) {
			$messages = array_merge( $messages, $legal_msgs );
		}
	}
	if ( function_exists( 'neolife_connect_wp_wc_legal_settings' ) ) {
		neolife_connect_wp_wc_legal_settings();
	}

	if ( $enable_reg ) {
		update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
		$messages[] = __( 'Enabled customer account creation (Sign Up) on the WooCommerce My Account page.', 'neolife-ayurveda' );
	}

	if ( empty( $messages ) ) {
		$messages[] = __( 'All core storefront, WooCommerce, and legal pages are already present in WordPress Pages. No existing pages were overwritten.', 'neolife-ayurveda' );
	}

	return $messages;
}

/**
 * Automatically ensure all core WordPress, WooCommerce, account, and legal
 * pages exist in WordPress → Pages upon theme activation (never overwrites existing pages).
 */
function neolife_auto_create_all_pages_on_activation(): void {
	neolife_run_wc_shortcode_setup( true );
}
add_action( 'after_switch_theme', 'neolife_auto_create_all_pages_on_activation' );

/**
 * Render Appearance → NeoLives Setup admin page.
 */
function neolife_render_setup_admin_page(): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$notices = [];
	if ( isset( $_POST['neolife_setup_action'] ) && 'sync_wc' === sanitize_key( (string) $_POST['neolife_setup_action'] ) ) {
		check_admin_referer( 'neolife_setup_wc_shortcodes' );
		$enable_reg = isset( $_POST['nl_enable_registration'] ) && '1' === sanitize_text_field( wp_unslash( (string) $_POST['nl_enable_registration'] ) );
		$notices    = neolife_run_wc_shortcode_setup( $enable_reg );
	}

	$wc_active   = class_exists( 'WooCommerce' );
	$reg_enabled = $wc_active && 'yes' === get_option( 'woocommerce_enable_myaccount_registration', 'no' );
	$shot_url    = NEOLIFE_THEME_URI . '/screenshot.png';
	$checks      = [
		[ 'info' => neolife_inspect_wc_page( 'page_on_front', 'home', '', __( 'Home', 'neolife-ayurveda' ) ), 'sc' => __( 'Front Page', 'neolife-ayurveda' ) ],
		[ 'info' => neolife_inspect_wc_page( 'woocommerce_shop_page_id', 'shop', '', __( 'Shop', 'neolife-ayurveda' ) ), 'sc' => __( 'WooCommerce Archive', 'neolife-ayurveda' ) ],
		[ 'info' => neolife_inspect_wc_page( 'woocommerce_cart_page_id', 'cart', '[woocommerce_cart]', __( 'Cart', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_cart]' ],
		[ 'info' => neolife_inspect_wc_page( 'woocommerce_checkout_page_id', 'checkout', '[woocommerce_checkout]', __( 'Checkout', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_checkout]' ],
		[ 'info' => neolife_inspect_wc_page( 'woocommerce_myaccount_page_id', 'my-account', '[woocommerce_my_account]', __( 'My Account', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_my_account]' ],
		[ 'info' => neolife_inspect_wc_page( '', 'login', '[woocommerce_my_account]', __( 'Login', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_my_account]' ],
		[ 'info' => neolife_inspect_wc_page( '', 'sign-up', '[woocommerce_my_account]', __( 'Sign Up', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_my_account]' ],
		[ 'info' => neolife_inspect_wc_page( '', 'order-tracking', '[woocommerce_order_tracking]', __( 'Order Tracking', 'neolife-ayurveda' ) ), 'sc' => '[woocommerce_order_tracking]' ],
		[ 'info' => neolife_inspect_wc_page( '', 'wishlist', '[neolife_wishlist_page]', __( 'Wishlist', 'neolife-ayurveda' ) ), 'sc' => '[neolife_wishlist_page]' ],
	];
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NeoLives Mart — Theme Preview & WooCommerce Shortcodes', 'neolife-ayurveda' ); ?></h1>

		<?php foreach ( $notices as $msg ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $msg ); ?></p></div>
		<?php endforeach; ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:24px;margin-top:20px;align-items:start;">
			<div class="card" style="max-width:none;padding:20px;margin:0;">
				<h2 style="margin-top:0;"><?php esc_html_e( 'Homepage Preview Screenshot', 'neolife-ayurveda' ); ?></h2>
				<?php if ( file_exists( NEOLIFE_THEME_DIR . '/screenshot.png' ) ) : ?>
					<img src="<?php echo esc_url( $shot_url ); ?>" alt="<?php esc_attr_e( 'NeoLives Mart theme homepage preview', 'neolife-ayurveda' ); ?>" style="width:100%;height:auto;border:1px solid #dcdcde;border-radius:8px;display:block;">
					<p class="description" style="margin-top:10px;">
						<?php esc_html_e( 'Bundled as neolife-ayurveda/screenshot.png (1200×900) for Appearance → Themes.', 'neolife-ayurveda' ); ?>
					</p>
				<?php else : ?>
					<p><?php esc_html_e( 'screenshot.png not found in theme root.', 'neolife-ayurveda' ); ?></p>
				<?php endif; ?>
			</div>

			<div class="card" style="max-width:none;padding:20px;margin:0;">
				<h2 style="margin-top:0;"><?php esc_html_e( 'WooCommerce Shortcodes & Account Sign Up', 'neolife-ayurveda' ); ?></h2>
				<?php if ( ! $wc_active ) : ?>
					<div class="notice notice-warning inline"><p><?php esc_html_e( 'WooCommerce is not active yet. Install and activate WooCommerce before syncing store pages.', 'neolife-ayurveda' ); ?></p></div>
				<?php endif; ?>

				<p>
					<strong><?php esc_html_e( 'My Account Registration (Sign Up):', 'neolife-ayurveda' ); ?></strong>
					<?php if ( $reg_enabled ) : ?>
						<span style="color:#0C5138;font-weight:600;"><?php esc_html_e( 'Enabled', 'neolife-ayurveda' ); ?></span>
					<?php else : ?>
						<span style="color:#b32d2e;font-weight:600;"><?php esc_html_e( 'Disabled (enable below or in WooCommerce → Settings → Accounts & Privacy)', 'neolife-ayurveda' ); ?></span>
					<?php endif; ?>
				</p>

				<table class="widefat striped" style="margin:14px 0;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Page', 'neolife-ayurveda' ); ?></th>
							<th><?php esc_html_e( 'Shortcode', 'neolife-ayurveda' ); ?></th>
							<th><?php esc_html_e( 'Status', 'neolife-ayurveda' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $checks as $row ) : ?>
							<?php $info = $row['info']; ?>
							<tr>
								<td>
									<strong><?php echo esc_html( $info['label'] ); ?></strong>
									<?php if ( $info['exists'] && '' !== $info['url'] ) : ?>
										<br><a href="<?php echo esc_url( $info['url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View page', 'neolife-ayurveda' ); ?></a>
									<?php endif; ?>
								</td>
								<td><code><?php echo esc_html( $row['sc'] ); ?></code></td>
								<td>
									<?php if ( $info['exists'] && $info['has_shortcode'] ) : ?>
										<span style="color:#0C5138;font-weight:600;"><?php esc_html_e( 'Ready', 'neolife-ayurveda' ); ?></span>
									<?php elseif ( $info['exists'] ) : ?>
										<span style="color:#996800;font-weight:600;"><?php esc_html_e( 'Page exists (verify shortcode)', 'neolife-ayurveda' ); ?></span>
									<?php else : ?>
										<span style="color:#b32d2e;font-weight:600;"><?php esc_html_e( 'Missing', 'neolife-ayurveda' ); ?></span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<form method="post" style="margin-top:16px;">
					<?php wp_nonce_field( 'neolife_setup_wc_shortcodes' ); ?>
					<input type="hidden" name="neolife_setup_action" value="sync_wc">
					<p>
						<label>
							<input type="checkbox" name="nl_enable_registration" value="1" <?php checked( ! $reg_enabled ); ?>>
							<?php esc_html_e( 'Enable customer Sign Up on the My Account page (woocommerce_enable_myaccount_registration)', 'neolife-ayurveda' ); ?>
						</label>
					</p>
					<?php submit_button( __( 'Sync All Store & Legal Pages in WordPress Pages', 'neolife-ayurveda' ), 'primary', 'submit', false ); ?>
					<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>" class="button button-secondary" style="margin-left:8px;">
						<?php esc_html_e( 'Open WordPress Pages', 'neolife-ayurveda' ); ?>
					</a>
				</form>

				<hr style="margin:20px 0;">
				<h3><?php esc_html_e( 'Official WooCommerce-Supported Shortcodes', 'neolife-ayurveda' ); ?></h3>
				<p class="description"><?php esc_html_e( 'Use any of these native WooCommerce shortcodes inside WordPress Pages, Posts, or Elementor Shortcode widgets. My Account uses the default WooCommerce layout.', 'neolife-ayurveda' ); ?></p>
				<table class="widefat striped" style="margin:12px 0;">
					<thead>
						<tr>
							<th><?php esc_html_e( 'Shortcode', 'neolife-ayurveda' ); ?></th>
							<th><?php esc_html_e( 'Purpose', 'neolife-ayurveda' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<tr><td><code>[woocommerce_my_account]</code></td><td><?php esc_html_e( 'Default WooCommerce My Account, Login, Register, Orders, Addresses & Account Details', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[woocommerce_cart]</code></td><td><?php esc_html_e( 'Shopping Cart page', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[woocommerce_checkout]</code></td><td><?php esc_html_e( 'Checkout page', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[woocommerce_order_tracking]</code></td><td><?php esc_html_e( 'Customer order tracking form', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[products limit="12" columns="4" paginate="true"]</code></td><td><?php esc_html_e( 'Full paginated product grid', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[featured_products limit="8" columns="4"]</code></td><td><?php esc_html_e( 'Featured products grid', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[sale_products limit="8" columns="4"]</code></td><td><?php esc_html_e( 'Discounted / on-sale products', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[best_selling_products limit="8" columns="4"]</code></td><td><?php esc_html_e( 'Best-selling products', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[recent_products limit="8" columns="4"]</code></td><td><?php esc_html_e( 'Recently added products', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[top_rated_products limit="8" columns="4"]</code></td><td><?php esc_html_e( 'Highest-rated products', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[product_categories number="8" columns="4" hide_empty="1"]</code></td><td><?php esc_html_e( 'Product categories showcase', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[product_category category="churna" limit="12" columns="4"]</code></td><td><?php esc_html_e( 'Products from a specific category slug', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[add_to_cart id="123"]</code></td><td><?php esc_html_e( 'Inline price & Add to Cart button for a product ID', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[add_to_cart_url id="123"]</code></td><td><?php esc_html_e( 'Direct Add to Cart URL for a product ID', 'neolife-ayurveda' ); ?></td></tr>
						<tr><td><code>[woocommerce_messages]</code></td><td><?php esc_html_e( 'Standard WooCommerce notice & alert container', 'neolife-ayurveda' ); ?></td></tr>
					</tbody>
				</table>
				<hr style="margin:20px 0;">
				<h3><?php esc_html_e( 'Neolives & Neolife Catalog Import (21 Products)', 'neolife-ayurveda' ); ?></h3>
				<p class="description">
					<?php esc_html_e( 'Import all 21 Neolives and Neolife products (names, prices, net quantities, weights, dosage forms, types, and expiry dates) directly into WooCommerce from Products → NeoLives CSV Import.', 'neolife-ayurveda' ); ?>
				</p>
				<p>
					<a href="<?php echo esc_url( admin_url( ( $wc_active ? 'edit.php?post_type=product&' : 'tools.php?' ) . 'page=neolife-csv-import' ) ); ?>" class="button button-secondary">
						<?php esc_html_e( 'Open NeoLives CSV Product Importer', 'neolife-ayurveda' ); ?>
					</a>
				</p>
			</div>
		</div>
	</div>
	<?php
}
