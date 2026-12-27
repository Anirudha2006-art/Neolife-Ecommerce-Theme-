<?php
/**
 * WooCommerce My Account, Sign Up & Login Shortcodes
 *
 * Uses native WooCommerce registration, login, nonce verification, password
 * handling, and plugin hooks (Nextend Social Login, miniOrange OTP, reCAPTCHA)
 * without overriding core WooCommerce template files.
 *
 * Shortcodes provided:
 * - [neolife_my_account]  — Renders native [woocommerce_my_account] inside theme shell.
 * - [neolife_signup]      — Dedicated customer Sign Up form hooked into WooCommerce.
 * - [neolife_register]    — Alias for [neolife_signup].
 * - [neolife_login]       — Dedicated Login form with direct link to Sign Up.
 *
 * @package NeoLife_Ayurveda
 * @version 2.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the active WooCommerce My Account permalink with safe WP fallback.
 */
function neolife_get_myaccount_url(): string {
	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
		$url = (string) wc_get_page_permalink( 'myaccount' );
		if ( '' !== $url ) {
			return $url;
		}
	}
	return wp_login_url();
}

/**
 * Resolve the customer Sign Up URL:
 * prefers a published page containing [neolife_signup] (slug 'sign-up' or 'signup'),
 * otherwise links straight to WooCommerce My Account with ?action=register#signup.
 */
function neolife_get_signup_url(): string {
	foreach ( [ 'sign-up', 'signup', 'register' ] as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page instanceof WP_Post && 'publish' === $page->post_status ) {
			if ( has_shortcode( (string) $page->post_content, 'neolife_signup' ) || has_shortcode( (string) $page->post_content, 'neolife_register' ) || has_shortcode( (string) $page->post_content, 'woocommerce_my_account' ) ) {
				return (string) get_permalink( $page );
			}
		}
	}

	if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_permalink' ) ) {
		$base = (string) wc_get_page_permalink( 'myaccount' );
		if ( '' !== $base ) {
			return add_query_arg( 'action', 'register', $base ) . '#signup';
		}
	}

	return wp_registration_url();
}

/**
 * Check whether public customer registration is enabled in WooCommerce.
 */
function neolife_is_wc_registration_enabled(): bool {
	return class_exists( 'WooCommerce' ) && 'yes' === get_option( 'woocommerce_enable_myaccount_registration', 'no' );
}

/**
 * Render [neolife_my_account] shortcode wrapping WooCommerce's native shortcode.
 */
function neolife_shortcode_my_account(): string {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '<p>' . esc_html__( 'WooCommerce must be activated to display My Account.', 'neolife-ayurveda' ) . '</p>';
	}

	return do_shortcode( '[woocommerce_my_account]' );
}
add_shortcode( 'neolife_my_account', 'neolife_shortcode_my_account' );

/**
 * Render [neolife_signup] / [neolife_register] shortcode using WooCommerce's
 * native registration handler, nonce, and plugin hooks.
 */
function neolife_shortcode_signup(): string {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '<div class="nl-auth-notice"><p>' . esc_html__( 'WooCommerce must be activated to enable customer Sign Up.', 'neolife-ayurveda' ) . '</p></div>';
	}

	$account_url = neolife_get_myaccount_url();

	if ( is_user_logged_in() ) {
		$current_user = wp_get_current_user();
		$orders_url   = wc_get_account_endpoint_url( 'orders' );
		$address_url  = wc_get_account_endpoint_url( 'edit-address' );
		$logout_url   = function_exists( 'wc_logout_url' ) ? wc_logout_url() : wp_logout_url( home_url( '/' ) );

		ob_start();
		?>
		<div class="nl-auth-card nl-auth-card--signed-in">
			<span class="nl-auth-eyebrow"><?php esc_html_e( 'NeoLives Mart Account', 'neolife-ayurveda' ); ?></span>
			<h2>
				<?php
				printf(
					/* translators: %s: user display name */
					esc_html__( 'Welcome back, %s', 'neolife-ayurveda' ),
					esc_html( $current_user->display_name ?: $current_user->user_login )
				);
				?>
			</h2>
			<p class="nl-auth-lead"><?php esc_html_e( 'You are already signed in to your NeoLives Mart customer account.', 'neolife-ayurveda' ); ?></p>
			<div class="nl-auth-actions">
				<a href="<?php echo esc_url( $account_url ); ?>" class="nl-btn nl-btn--primary"><?php esc_html_e( 'Open My Account', 'neolife-ayurveda' ); ?></a>
				<a href="<?php echo esc_url( $orders_url ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'View Orders', 'neolife-ayurveda' ); ?></a>
				<a href="<?php echo esc_url( $address_url ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'Addresses', 'neolife-ayurveda' ); ?></a>
				<a href="<?php echo esc_url( $logout_url ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'Sign Out', 'neolife-ayurveda' ); ?></a>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	if ( ! neolife_is_wc_registration_enabled() ) {
		ob_start();
		?>
		<div class="nl-auth-card">
			<span class="nl-auth-eyebrow"><?php esc_html_e( 'Customer Registration', 'neolife-ayurveda' ); ?></span>
			<h2><?php esc_html_e( 'Create a NeoLives Mart Account', 'neolife-ayurveda' ); ?></h2>
			<p class="nl-auth-lead">
				<?php esc_html_e( 'New customer registration is currently disabled in WooCommerce settings.', 'neolife-ayurveda' ); ?>
			</p>
			<?php if ( current_user_can( 'manage_options' ) ) : ?>
				<div class="nl-auth-notice">
					<p>
						<?php esc_html_e( 'Admin tip: Enable "Allow customers to create an account on the My account page" under WooCommerce → Settings → Accounts & Privacy, or click Enable in Appearance → NeoLives Setup.', 'neolife-ayurveda' ); ?>
					</p>
					<a href="<?php echo esc_url( admin_url( 'themes.php?page=neolife-setup' ) ); ?>" class="nl-btn nl-btn--primary nl-btn--sm">
						<?php esc_html_e( 'Open NeoLives Setup', 'neolife-ayurveda' ); ?>
					</a>
				</div>
			<?php endif; ?>
			<div class="nl-auth-switch">
				<span><?php esc_html_e( 'Already have an account?', 'neolife-ayurveda' ); ?></span>
				<a href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Sign In', 'neolife-ayurveda' ); ?></a>
			</div>
		</div>
		<?php
		return (string) ob_get_clean();
	}

	$generate_username = 'no' !== get_option( 'woocommerce_registration_generate_username', 'yes' );
	$generate_password = 'no' !== get_option( 'woocommerce_registration_generate_password', 'yes' );

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only re-populates field values after WooCommerce validates POST.
	$posted_first = isset( $_POST['nl_first_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['nl_first_name'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$posted_last = isset( $_POST['nl_last_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['nl_last_name'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$posted_username = isset( $_POST['username'] ) ? sanitize_user( wp_unslash( (string) $_POST['username'] ) ) : '';
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	$posted_email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( (string) $_POST['email'] ) ) : '';

	ob_start();
	if ( function_exists( 'wc_print_notices' ) ) {
		wc_print_notices();
	}
	?>
	<div class="nl-auth-card nl-signup-card woocommerce" id="signup">
		<div class="nl-auth-card__header">
			<span class="nl-auth-eyebrow"><?php esc_html_e( 'Join NeoLives Mart', 'neolife-ayurveda' ); ?></span>
			<h2><?php esc_html_e( 'Create Your Account', 'neolife-ayurveda' ); ?></h2>
			<p class="nl-auth-lead"><?php esc_html_e( 'Track orders, save delivery addresses, and manage your wellness purchases from one place.', 'neolife-ayurveda' ); ?></p>
		</div>

		<form method="post" class="woocommerce-form woocommerce-form-register register nl-auth-form" <?php do_action( 'woocommerce_register_form_tag' ); ?>>
			<?php do_action( 'woocommerce_register_form_start' ); ?>

			<div class="nl-auth-row">
				<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
					<label for="nl_reg_first_name"><?php esc_html_e( 'First name', 'neolife-ayurveda' ); ?></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="nl_first_name" id="nl_reg_first_name" autocomplete="given-name" value="<?php echo esc_attr( $posted_first ); ?>">
				</p>
				<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last">
					<label for="nl_reg_last_name"><?php esc_html_e( 'Last name', 'neolife-ayurveda' ); ?></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="nl_last_name" id="nl_reg_last_name" autocomplete="family-name" value="<?php echo esc_attr( $posted_last ); ?>">
				</p>
			</div>

			<?php if ( ! $generate_username ) : ?>
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="nl_reg_username"><?php esc_html_e( 'Username', 'neolife-ayurveda' ); ?>&nbsp;<span class="required">*</span></label>
					<input type="text" class="woocommerce-Input woocommerce-Input--text input-text" name="username" id="nl_reg_username" autocomplete="username" value="<?php echo esc_attr( $posted_username ); ?>" required>
				</p>
			<?php endif; ?>

			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
				<label for="nl_reg_email"><?php esc_html_e( 'Email address', 'neolife-ayurveda' ); ?>&nbsp;<span class="required">*</span></label>
				<input type="email" class="woocommerce-Input woocommerce-Input--text input-text" name="email" id="nl_reg_email" autocomplete="email" value="<?php echo esc_attr( $posted_email ); ?>" required>
			</p>

			<?php if ( ! $generate_password ) : ?>
				<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
					<label for="nl_reg_password"><?php esc_html_e( 'Password', 'neolife-ayurveda' ); ?>&nbsp;<span class="required">*</span></label>
					<input type="password" class="woocommerce-Input woocommerce-Input--text input-text" name="password" id="nl_reg_password" autocomplete="new-password" required>
				</p>
			<?php else : ?>
				<p class="nl-auth-hint"><?php esc_html_e( 'A secure link to set your password will be sent to your email address.', 'neolife-ayurveda' ); ?></p>
			<?php endif; ?>

			<?php do_action( 'woocommerce_register_form' ); ?>

			<p class="woocommerce-form-row form-row">
				<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
				<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit nl-btn nl-btn--primary nl-btn--full" name="register" value="<?php esc_attr_e( 'Sign Up', 'neolife-ayurveda' ); ?>">
					<?php esc_html_e( 'Create Account', 'neolife-ayurveda' ); ?>
				</button>
			</p>

			<?php do_action( 'woocommerce_register_form_end' ); ?>
		</form>

		<div class="nl-auth-switch">
			<span><?php esc_html_e( 'Already have an account?', 'neolife-ayurveda' ); ?></span>
			<a href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Sign In to My Account', 'neolife-ayurveda' ); ?></a>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'neolife_signup', 'neolife_shortcode_signup' );
add_shortcode( 'neolife_register', 'neolife_shortcode_signup' );

/**
 * Render [neolife_login] shortcode wrapping native WooCommerce login form.
 */
function neolife_shortcode_login(): string {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '<div class="nl-auth-notice"><p>' . esc_html__( 'WooCommerce must be activated to display customer login.', 'neolife-ayurveda' ) . '</p></div>';
	}

	if ( is_user_logged_in() ) {
		return neolife_shortcode_my_account();
	}

	ob_start();
	if ( function_exists( 'wc_print_notices' ) ) {
		wc_print_notices();
	}
	?>
	<div class="nl-auth-card woocommerce">
		<div class="nl-auth-card__header">
			<span class="nl-auth-eyebrow"><?php esc_html_e( 'Customer Portal', 'neolife-ayurveda' ); ?></span>
			<h2><?php esc_html_e( 'Sign In to Your Account', 'neolife-ayurveda' ); ?></h2>
			<p class="nl-auth-lead"><?php esc_html_e( 'Access your WooCommerce orders, invoices, saved addresses, and account details.', 'neolife-ayurveda' ); ?></p>
		</div>
		<?php
		woocommerce_login_form(
			[
				'redirect' => neolife_get_myaccount_url(),
				'hidden'   => false,
			]
		);
		?>
		<div class="nl-auth-switch">
			<span><?php esc_html_e( 'New to NeoLives Mart?', 'neolife-ayurveda' ); ?></span>
			<a href="<?php echo esc_url( neolife_get_signup_url() ); ?>"><?php esc_html_e( 'Create an Account (Sign Up)', 'neolife-ayurveda' ); ?></a>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'neolife_login', 'neolife_shortcode_login' );

/**
 * Save optional First & Last Name submitted through [neolife_signup].
 * Fires strictly after WooCommerce has verified its registration nonce and created the customer.
 */
function neolife_save_signup_name_fields( int $customer_id ): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce is already verified by WC_Form_Handler::process_registration().
	if ( isset( $_POST['nl_first_name'] ) ) {
		$first = sanitize_text_field( wp_unslash( (string) $_POST['nl_first_name'] ) );
		if ( '' !== $first ) {
			update_user_meta( $customer_id, 'first_name', $first );
			update_user_meta( $customer_id, 'billing_first_name', $first );
		}
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( isset( $_POST['nl_last_name'] ) ) {
		$last = sanitize_text_field( wp_unslash( (string) $_POST['nl_last_name'] ) );
		if ( '' !== $last ) {
			update_user_meta( $customer_id, 'last_name', $last );
			update_user_meta( $customer_id, 'billing_last_name', $last );
		}
	}
}
add_action( 'woocommerce_created_customer', 'neolife_save_signup_name_fields', 10, 1 );

/**
 * Show a standard native WooCommerce info notice on My Account when a
 * logged-out visitor is redirected from a login-protected WordPress page.
 * Uses default WooCommerce styling (no custom banner design).
 */
function neolife_wc_login_required_notice(): void {
	if ( is_user_logged_in() || ! is_account_page() ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only query flag.
	$auth_required = isset( $_GET['nl_auth_required'] ) && '1' === sanitize_key( (string) $_GET['nl_auth_required'] );
	if ( $auth_required && function_exists( 'wc_print_notice' ) ) {
		wc_print_notice(
			__( 'Please sign in or register below to access that page. You will be returned automatically once logged in.', 'neolife-ayurveda' ),
			'notice'
		);
	}
}
add_action( 'woocommerce_before_customer_login_form', 'neolife_wc_login_required_notice', 5 );

/**
 * Pass validated redirect_to hidden input into the native WooCommerce login form
 * so visitors return to the exact protected page after signing in.
 */
function neolife_wc_login_redirect_hidden_field(): void {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Redirect target is strictly validated below.
	if ( empty( $_GET['redirect_to'] ) ) {
		return;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$raw_redirect = rawurldecode( wp_unslash( (string) $_GET['redirect_to'] ) );
	$safe_target  = wp_validate_redirect( $raw_redirect, '' );
	if ( '' !== $safe_target ) {
		echo '<input type="hidden" name="redirect" value="' . esc_url( $safe_target ) . '">';
	}
}
add_action( 'woocommerce_login_form_end', 'neolife_wc_login_redirect_hidden_field', 5 );

/**
 * Honor safe redirect_to after successful WooCommerce login or registration.
 */
function neolife_wc_safe_auth_redirect( string $redirect ): string {
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Only redirects to validated same-site URL after WC authenticates user.
	$candidate = isset( $_POST['redirect'] ) ? wp_unslash( (string) $_POST['redirect'] ) : ( isset( $_GET['redirect_to'] ) ? rawurldecode( wp_unslash( (string) $_GET['redirect_to'] ) ) : '' );
	if ( '' !== $candidate ) {
		$validated = wp_validate_redirect( $candidate, '' );
		if ( '' !== $validated ) {
			return $validated;
		}
	}
	return $redirect;
}
add_filter( 'woocommerce_login_redirect', 'neolife_wc_safe_auth_redirect', 20, 1 );
add_filter( 'woocommerce_registration_redirect', 'neolife_wc_safe_auth_redirect', 20, 1 );

/**
 * Render [neolife_wishlist_page] shortcode safely for the Wishlist WordPress page.
 * Delegates to TI / YITH Wishlist if installed; otherwise directs users cleanly.
 */
function neolife_shortcode_wishlist_page(): string {
	if ( shortcode_exists( 'ti_wishlistsview' ) ) {
		return do_shortcode( '[ti_wishlistsview]' );
	}
	if ( shortcode_exists( 'yith_wcwl_wishlist' ) ) {
		return do_shortcode( '[yith_wcwl_wishlist]' );
	}
	$shop_url = class_exists( 'WooCommerce' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	ob_start();
	?>
	<div class="nl-auth-card">
		<span class="nl-auth-eyebrow"><?php esc_html_e( 'Saved Formulations', 'neolife-ayurveda' ); ?></span>
		<h2><?php esc_html_e( 'Your Wishlist', 'neolife-ayurveda' ); ?></h2>
		<p class="nl-auth-lead"><?php esc_html_e( 'Save your favourite Neolives & Neolife Ayurvedic products here. Activate TI WooCommerce Wishlist or YITH WooCommerce Wishlist to enable synced lists.', 'neolife-ayurveda' ); ?></p>
		<div class="nl-auth-actions">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="nl-btn nl-btn--primary"><?php esc_html_e( 'Browse Shop', 'neolife-ayurveda' ); ?></a>
			<a href="<?php echo esc_url( neolife_get_myaccount_url() ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'My Account', 'neolife-ayurveda' ); ?></a>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}
add_shortcode( 'neolife_wishlist_page', 'neolife_shortcode_wishlist_page' );

/**
 * Check whether the current WordPress page requires login and redirect logged-out
 * visitors cleanly to the WooCommerce My Account page ([woocommerce_my_account]).
 * Never locks out Home, Shop, Cart, Legal, Login, Sign Up, or admin requests.
 */
function neolife_enforce_page_login_guard(): void {
	if ( is_admin() || is_user_logged_in() || wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return;
	}
	if ( ! is_page() ) {
		return;
	}

	$page_id = (int) get_queried_object_id();
	if ( $page_id <= 0 ) {
		return;
	}

	// Never redirect away from front page, My Account, Login, or Sign Up (avoids loops).
	if ( is_front_page() ) {
		return;
	}
	if ( class_exists( 'WooCommerce' ) && is_account_page() ) {
		return;
	}
	$slug = (string) get_post_field( 'post_name', $page_id );
	if ( in_array( $slug, [ 'my-account', 'login', 'sign-up', 'signup', 'register' ], true ) ) {
		return;
	}

	$post = get_post( $page_id );
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$requires_login = '1' === (string) get_post_meta( $page_id, '_nl_require_login', true );

	if ( ! $requires_login && class_exists( 'WooCommerce' ) ) {
		if ( is_checkout() && ! is_wc_endpoint_url( 'order-received' ) && (bool) get_theme_mod( 'nl_require_login_checkout', false ) ) {
			$requires_login = true;
		} elseif ( 'wishlist' === $slug && (bool) get_theme_mod( 'nl_require_login_wishlist', false ) ) {
			$requires_login = true;
		} elseif ( 'order-tracking' === $slug && (bool) get_theme_mod( 'nl_require_login_tracking', false ) ) {
			$requires_login = true;
		}
	}

	if ( ! $requires_login ) {
		return;
	}

	$myaccount_url = neolife_get_myaccount_url();
	$current_url   = (string) get_permalink( $page_id );
	$target_url    = add_query_arg(
		[
			'nl_auth_required' => '1',
			'redirect_to'      => rawurlencode( $current_url ),
		],
		$myaccount_url
	);

	wp_safe_redirect( $target_url, 302 );
	exit;
}
add_action( 'template_redirect', 'neolife_enforce_page_login_guard', 8 );

/**
 * Add "NeoLives Page Access Control" meta box inside WordPress → Pages → Edit
 * so admins can require login (routing logged-out visitors to [woocommerce_my_account])
 * on any individual WordPress page.
 */
function neolife_register_page_access_metabox(): void {
	add_meta_box(
		'neolife_page_access',
		__( 'NeoLives Login Protection', 'neolife-ayurveda' ),
		'neolife_render_page_access_metabox',
		'page',
		'side',
		'default'
	);
}
add_action( 'add_meta_boxes', 'neolife_register_page_access_metabox' );

/**
 * Render sidebar checkbox inside Pages → Edit.
 */
function neolife_render_page_access_metabox( WP_Post $post ): void {
	wp_nonce_field( 'neolife_save_page_access', 'neolife_page_access_nonce' );
	$checked = '1' === (string) get_post_meta( $post->ID, '_nl_require_login', true );
	?>
	<p>
		<label>
			<input type="checkbox" name="nl_require_login" value="1" <?php checked( $checked ); ?>>
			<strong><?php esc_html_e( 'Require customer login', 'neolife-ayurveda' ); ?></strong>
		</label>
	</p>
	<p class="description">
		<?php esc_html_e( 'When checked, logged-out visitors are redirected to your My Account ([woocommerce_my_account]) page and returned here after signing in.', 'neolife-ayurveda' ); ?>
	</p>
	<?php
}

/**
 * Save per-page login protection flag securely.
 */
function neolife_save_page_access_metabox( int $post_id ): void {
	if ( ! isset( $_POST['neolife_page_access_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( (string) $_POST['neolife_page_access_nonce'] ) ), 'neolife_save_page_access' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['nl_require_login'] ) && '1' === sanitize_text_field( wp_unslash( (string) $_POST['nl_require_login'] ) ) ) {
		update_post_meta( $post_id, '_nl_require_login', '1' );
	} else {
		delete_post_meta( $post_id, '_nl_require_login' );
	}
}
add_action( 'save_post_page', 'neolife_save_page_access_metabox' );

