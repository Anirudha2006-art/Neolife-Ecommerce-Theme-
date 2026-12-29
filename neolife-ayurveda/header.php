<?php
/**
 * Enterprise Header Template (header.php)
 *
 * Includes dismissible announcement bar, EN/ಕನ್ನಡ toggle, sticky luxury header,
 * dynamic WooCommerce mega menu trigger, predictive AJAX live search, slide-out
 * mini-cart drawer trigger, and accessible mobile category accordion.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nl_announcement_enabled = (bool) get_theme_mod( 'nl_announcement_enabled', true );
$nl_announcement_text    = (string) get_theme_mod(
	'nl_announcement_text',
	__( 'Complimentary standard shipping across India on orders above ₹999 · Secure UPI, Cards & COD', 'neolife-ayurveda' )
);

$nl_wc_active     = class_exists( 'WooCommerce' );
$nl_cart_url      = $nl_wc_active ? wc_get_cart_url() : home_url( '/' );
$nl_account_url   = function_exists( 'neolife_get_myaccount_url' ) ? neolife_get_myaccount_url() : ( $nl_wc_active ? wc_get_page_permalink( 'myaccount' ) : wp_login_url() );
$nl_signup_url    = function_exists( 'neolife_get_signup_url' ) ? neolife_get_signup_url() : wp_registration_url();
$nl_shop_url      = $nl_wc_active ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$nl_cart_count    = ( $nl_wc_active && WC()->cart ) ? WC()->cart->get_cart_contents_count() : 0;
$nl_wishlist_url  = (string) get_theme_mod( 'nl_wishlist_page_url', '' );
$nl_header_layout = (string) get_theme_mod( 'nl_header_layout', 'standard' );
$nl_mm_enabled    = $nl_wc_active && (bool) get_theme_mod( 'nl_megamenu_enabled', true );
$nl_has_ml_plugin = function_exists( 'neolife_has_multilingual' ) && neolife_has_multilingual();
$nl_default_lang  = (string) get_theme_mod( 'nl_default_hero_lang', 'en' );
$nl_logo_url      = trailingslashit( get_template_directory_uri() ) . 'assets/images/neolives-logo.jpg';

$nl_mobile_cats = [];
if ( $nl_wc_active ) {
	$nl_cat_terms = get_terms(
		[
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 8,
			'exclude'    => [ (int) get_option( 'default_product_cat' ) ],
		]
	);
	if ( ! is_wp_error( $nl_cat_terms ) && ! empty( $nl_cat_terms ) ) {
		$nl_mobile_cats = $nl_cat_terms;
	}
}
?><!doctype html>
<html <?php language_attributes(); ?> data-nl-lang="<?php echo esc_attr( $nl_default_lang ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#073B2B">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php if ( ! has_site_icon() ) : ?>
		<link rel="icon" href="<?php echo esc_url( $nl_logo_url ); ?>" type="image/jpeg">
		<link rel="apple-touch-icon" href="<?php echo esc_url( $nl_logo_url ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#primary">
	<?php esc_html_e( 'Skip to content', 'neolife-ayurveda' ); ?>
</a>

<?php
if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'header' ) ) :
	?>
	<?php if ( $nl_announcement_enabled && '' !== trim( $nl_announcement_text ) ) : ?>
		<div id="nl-announcement" class="nl-announcement" role="region" aria-label="<?php esc_attr_e( 'Store announcement', 'neolife-ayurveda' ); ?>">
			<div class="nl-container nl-announcement__inner">
				<p class="nl-announcement__text"><?php echo esc_html( $nl_announcement_text ); ?></p>
				<div class="nl-announcement__controls">
					<?php if ( $nl_has_ml_plugin && function_exists( 'neolife_render_language_switcher' ) ) : ?>
						<div class="nl-announcement__lang">
							<?php neolife_render_language_switcher(); ?>
						</div>
					<?php else : ?>
						<div class="nl-lang-toggle" role="group" aria-label="<?php esc_attr_e( 'Select language', 'neolife-ayurveda' ); ?>">
							<button type="button" class="nl-lang-toggle__btn<?php echo 'en' === $nl_default_lang ? ' is-active' : ''; ?>" data-nl-set-lang="en">EN</button>
							<span aria-hidden="true" class="nl-lang-toggle__sep">/</span>
							<button type="button" class="nl-lang-toggle__btn<?php echo 'kn' === $nl_default_lang ? ' is-active' : ''; ?>" data-nl-set-lang="kn">ಕನ್ನಡ</button>
						</div>
					<?php endif; ?>
					<button type="button" class="nl-announcement__dismiss" data-nl-dismiss-announcement aria-label="<?php esc_attr_e( 'Dismiss announcement', 'neolife-ayurveda' ); ?>">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<header id="masthead" class="nl-header nl-header--<?php echo esc_attr( $nl_header_layout ); ?>" role="banner">
		<div class="nl-scroll-progress" data-nl-scroll-progress aria-hidden="true"></div>
		<div class="nl-container nl-header__inner">
			<!-- Brand Zone -->
			<div class="nl-brand">
				<button
					type="button"
					class="nl-menu-toggle"
					data-nl-menu-toggle
					aria-expanded="false"
					aria-controls="nl-mobile-nav"
					aria-label="<?php esc_attr_e( 'Open menu', 'neolife-ayurveda' ); ?>"
				>
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
						<line x1="3" y1="6" x2="21" y2="6"></line>
						<line x1="3" y1="12" x2="21" y2="12"></line>
						<line x1="3" y1="18" x2="21" y2="18"></line>
					</svg>
				</button>

				<?php if ( has_custom_logo() ) : ?>
					<?php the_custom_logo(); ?>
				<?php else : ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" class="nl-brand-link">
						<img
							src="<?php echo esc_url( $nl_logo_url ); ?>"
							alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
							class="nl-logo-mark"
							width="46"
							height="46"
						>
						<span class="nl-brand-text-wrap">
							<span class="nl-brand-text"><?php bloginfo( 'name' ); ?></span>
							<span class="nl-brand-tagline"><?php esc_html_e( 'Ayurveda & Wellness', 'neolife-ayurveda' ); ?></span>
						</span>
					</a>
				<?php endif; ?>
			</div>

			<!-- Desktop Primary Navigation + Dynamic Mega Menu Trigger -->
			<nav id="site-navigation" class="nl-nav" aria-label="<?php esc_attr_e( 'Primary menu', 'neolife-ayurveda' ); ?>">
				<?php if ( $nl_mm_enabled ) : ?>
					<button
						type="button"
						class="nl-megamenu-trigger"
						data-nl-mega-toggle
						aria-expanded="false"
						aria-controls="nl-mega-menu"
					>
						<span><?php esc_html_e( 'Shop', 'neolife-ayurveda' ); ?></span>
						<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="6 9 12 15 18 9"></polyline>
						</svg>
					</button>
				<?php endif; ?>

				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						[
							'theme_location' => 'primary',
							'menu_class'     => 'nl-nav__list',
							'container'      => false,
							'depth'          => 2,
							'fallback_cb'    => false,
						]
					);
				} else {
					echo '<ul class="nl-nav__list">';
					echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'neolife-ayurveda' ) . '</a></li>';
					if ( $nl_wc_active ) {
						echo '<li><a href="' . esc_url( $nl_shop_url ) . '">' . esc_html__( 'All Products', 'neolife-ayurveda' ) . '</a></li>';
					}
					echo '<li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">' . esc_html__( 'About', 'neolife-ayurveda' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/order-tracking/' ) ) . '">' . esc_html__( 'Track Order', 'neolife-ayurveda' ) . '</a></li>';
					echo '<li><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">' . esc_html__( 'Contact', 'neolife-ayurveda' ) . '</a></li>';
					echo '</ul>';
				}
				?>
			</nav>

			<!-- Utility Actions -->
			<div class="nl-header__actions">
				<button
					type="button"
					class="nl-header-location"
					data-nl-pin-open
					aria-haspopup="dialog"
					aria-controls="nl-pincode-modal"
					aria-label="<?php esc_attr_e( 'Check delivery location and PIN code', 'neolife-ayurveda' ); ?>"
				>
					<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
						<circle cx="12" cy="10" r="3"></circle>
					</svg>
					<span class="nl-header-location__text">
						<span class="nl-header-location__label"><?php esc_html_e( 'Deliver to', 'neolife-ayurveda' ); ?></span>
						<strong class="nl-header-location__value" data-nl-header-pin><?php esc_html_e( 'Check PIN', 'neolife-ayurveda' ); ?></strong>
					</span>
				</button>

				<button
					type="button"
					class="nl-icon-btn nl-desktop-search-trigger"
					data-nl-search-toggle
					aria-expanded="false"
					aria-controls="nl-search-bar"
					aria-label="<?php esc_attr_e( 'Search products', 'neolife-ayurveda' ); ?>"
				>
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<circle cx="11" cy="11" r="7"></circle>
						<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
					</svg>
				</button>

				<?php if ( '' !== trim( $nl_wishlist_url ) ) : ?>
					<a href="<?php echo esc_url( $nl_wishlist_url ); ?>" class="nl-icon-btn" aria-label="<?php esc_attr_e( 'Wishlist', 'neolife-ayurveda' ); ?>">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
						</svg>
					</a>
				<?php endif; ?>

				<a href="<?php echo esc_url( $nl_account_url ); ?>" class="nl-icon-btn" aria-label="<?php echo esc_attr( is_user_logged_in() ? __( 'My Account', 'neolife-ayurveda' ) : __( 'Login', 'neolife-ayurveda' ) ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
						<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
						<circle cx="12" cy="7" r="4"></circle>
					</svg>
					<span class="nl-icon-link__label"><?php echo is_user_logged_in() ? esc_html__( 'Account', 'neolife-ayurveda' ) : esc_html__( 'Login', 'neolife-ayurveda' ); ?></span>
				</a>

				<?php if ( ! is_user_logged_in() && $nl_wc_active ) : ?>
					<a href="<?php echo esc_url( $nl_signup_url ); ?>" class="nl-header-signup">
						<?php esc_html_e( 'Sign Up', 'neolife-ayurveda' ); ?>
					</a>
				<?php endif; ?>

				<?php if ( $nl_wc_active ) : ?>
					<a
						href="<?php echo esc_url( $nl_cart_url ); ?>"
						class="nl-cart-link"
						data-nl-cart-toggle
						aria-expanded="false"
						aria-controls="nl-drawer-cart"
						aria-label="<?php esc_attr_e( 'Open shopping bag', 'neolife-ayurveda' ); ?>"
					>
						<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
							<line x1="3" y1="6" x2="21" y2="6"></line>
							<path d="M16 10a4 4 0 0 1-8 0"></path>
						</svg>
						<span class="nl-cart-label"><?php esc_html_e( 'Bag', 'neolife-ayurveda' ); ?></span>
						<span class="nl-cart-count"><?php echo esc_html( (string) $nl_cart_count ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>

		<!-- Dynamic WooCommerce Mega Menu -->
		<?php
		if ( $nl_mm_enabled ) {
			get_template_part( 'template-parts/mega-menu' );
		}
		?>

		<!-- Visible Mobile Search Strip with Predictive Dropdown -->
		<div class="nl-mobile-search-strip">
			<div class="nl-container">
				<div class="nl-live-search-wrap" data-nl-live-search>
					<form role="search" method="get" class="nl-search-form nl-search-form--compact" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="nl-mobile-search"><?php esc_html_e( 'Search products', 'neolife-ayurveda' ); ?></label>
						<input
							id="nl-mobile-search"
							type="search"
							value="<?php echo esc_attr( get_search_query() ); ?>"
							name="s"
							autocomplete="off"
							placeholder="<?php echo esc_attr( $nl_wc_active ? __( 'Search Ayurvedic products, herbs, SKU…', 'neolife-ayurveda' ) : __( 'Search NeoLives Mart…', 'neolife-ayurveda' ) ); ?>"
						>
						<?php if ( $nl_wc_active ) : ?>
							<input type="hidden" name="post_type" value="product">
						<?php endif; ?>
						<button type="submit" class="nl-search-submit" aria-label="<?php esc_attr_e( 'Submit search', 'neolife-ayurveda' ); ?>">
							<svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
								<circle cx="11" cy="11" r="7"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
							</svg>
						</button>
					</form>
					<div class="nl-search-results" data-nl-search-results hidden></div>
				</div>
			</div>
		</div>

		<!-- Desktop Expandable Predictive Search Bar -->
		<div id="nl-search-bar" class="nl-search-bar">
			<div class="nl-container">
				<div class="nl-live-search-wrap nl-live-search-wrap--desktop" data-nl-live-search>
					<form role="search" method="get" class="nl-search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
						<label class="screen-reader-text" for="nl-header-search"><?php esc_html_e( 'Search for products or articles', 'neolife-ayurveda' ); ?></label>
						<input
							id="nl-header-search"
							type="search"
							value="<?php echo esc_attr( get_search_query() ); ?>"
							name="s"
							autocomplete="off"
							placeholder="<?php echo esc_attr( $nl_wc_active ? __( 'Search formulations, botanicals, categories, or SKU…', 'neolife-ayurveda' ) : __( 'Search NeoLives Mart…', 'neolife-ayurveda' ) ); ?>"
						>
						<?php if ( $nl_wc_active ) : ?>
							<input type="hidden" name="post_type" value="product">
						<?php endif; ?>
						<button type="submit" class="nl-btn nl-btn--primary"><?php esc_html_e( 'Search', 'neolife-ayurveda' ); ?></button>
					</form>
					<div class="nl-search-results" data-nl-search-results hidden></div>
				</div>
			</div>
		</div>

		<!-- Organized Mobile Navigation Drawer with Category Accordion -->
		<div id="nl-mobile-nav" class="nl-mobile-nav" aria-label="<?php esc_attr_e( 'Mobile menu', 'neolife-ayurveda' ); ?>">
			<div class="nl-mobile-nav__inner">
				<div class="nl-mobile-nav__quick">
					<a href="<?php echo esc_url( $nl_account_url ); ?>" class="nl-mobile-quick-link">
						<?php echo is_user_logged_in() ? esc_html__( 'Account', 'neolife-ayurveda' ) : esc_html__( 'Login', 'neolife-ayurveda' ); ?>
					</a>
					<?php if ( ! is_user_logged_in() && $nl_wc_active ) : ?>
						<a href="<?php echo esc_url( $nl_signup_url ); ?>" class="nl-mobile-quick-link">
							<?php esc_html_e( 'Sign Up', 'neolife-ayurveda' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( '' !== trim( $nl_wishlist_url ) ) : ?>
						<a href="<?php echo esc_url( $nl_wishlist_url ); ?>" class="nl-mobile-quick-link">
							<?php esc_html_e( 'Wishlist', 'neolife-ayurveda' ); ?>
						</a>
					<?php endif; ?>
					<?php if ( $nl_wc_active ) : ?>
						<a href="<?php echo esc_url( $nl_cart_url ); ?>" class="nl-mobile-quick-link">
							<?php esc_html_e( 'Bag', 'neolife-ayurveda' ); ?> (<span class="nl-cart-count"><?php echo esc_html( (string) $nl_cart_count ); ?></span>)
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $nl_mobile_cats ) ) : ?>
					<div class="nl-mobile-nav__group">
						<div class="nl-mobile-nav__label"><?php esc_html_e( 'Shop by Category', 'neolife-ayurveda' ); ?></div>
						<ul class="nl-mobile-cat-list">
							<?php foreach ( $nl_mobile_cats as $nl_cat ) : ?>
								<?php
								$nl_cat_link = get_term_link( $nl_cat );
								if ( is_wp_error( $nl_cat_link ) ) {
									continue;
								}
								$nl_subcats = get_terms(
									[
										'taxonomy'   => 'product_cat',
										'hide_empty' => true,
										'parent'     => (int) $nl_cat->term_id,
										'number'     => 6,
									]
								);
								$nl_has_sub = ! is_wp_error( $nl_subcats ) && ! empty( $nl_subcats );
								?>
								<li class="<?php echo $nl_has_sub ? 'has-accordion' : ''; ?>">
									<div class="nl-mobile-cat-row">
										<a href="<?php echo esc_url( $nl_cat_link ); ?>">
											<span><?php echo esc_html( $nl_cat->name ); ?></span>
											<span class="nl-mobile-cat-count"><?php echo esc_html( (string) (int) $nl_cat->count ); ?></span>
										</a>
										<?php if ( $nl_has_sub ) : ?>
											<button type="button" class="nl-acc-toggle" data-nl-acc-toggle aria-expanded="false" aria-label="<?php echo esc_attr( sprintf( __( 'Show %s subcategories', 'neolife-ayurveda' ), $nl_cat->name ) ); ?>">
												<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
													<polyline points="6 9 12 15 18 9"></polyline>
												</svg>
											</button>
										<?php endif; ?>
									</div>
									<?php if ( $nl_has_sub ) : ?>
										<ul class="nl-mobile-subcats" hidden>
											<?php foreach ( $nl_subcats as $nl_sub ) : ?>
												<?php
												$nl_sub_link = get_term_link( $nl_sub );
												if ( is_wp_error( $nl_sub_link ) ) {
													continue;
												}
												?>
												<li><a href="<?php echo esc_url( $nl_sub_link ); ?>"><?php echo esc_html( $nl_sub->name ); ?></a></li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<div class="nl-mobile-nav__group">
					<div class="nl-mobile-nav__label"><?php esc_html_e( 'Explore', 'neolife-ayurveda' ); ?></div>
					<?php
					if ( has_nav_menu( 'mobile' ) ) {
						wp_nav_menu(
							[
								'theme_location' => 'mobile',
								'container'      => false,
								'depth'          => 2,
							]
						);
					} elseif ( has_nav_menu( 'primary' ) ) {
						wp_nav_menu(
							[
								'theme_location' => 'primary',
								'container'      => false,
								'depth'          => 2,
							]
						);
					} else {
						echo '<ul>';
						echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'neolife-ayurveda' ) . '</a></li>';
						if ( $nl_wc_active ) {
							echo '<li><a href="' . esc_url( $nl_shop_url ) . '">' . esc_html__( 'All Products', 'neolife-ayurveda' ) . '</a></li>';
						}
						echo '<li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">' . esc_html__( 'About Us', 'neolife-ayurveda' ) . '</a></li>';
						echo '<li><a href="' . esc_url( home_url( '/order-tracking/' ) ) . '">' . esc_html__( 'Track Order', 'neolife-ayurveda' ) . '</a></li>';
						echo '<li><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">' . esc_html__( 'Contact', 'neolife-ayurveda' ) . '</a></li>';
						echo '</ul>';
					}
					?>
				</div>

				<?php if ( ! $nl_has_ml_plugin ) : ?>
					<div class="nl-mobile-nav__lang">
						<span class="nl-mobile-nav__label" style="margin:0;"><?php esc_html_e( 'Language', 'neolife-ayurveda' ); ?></span>
						<div class="nl-lang-toggle nl-lang-toggle--dark" role="group" aria-label="<?php esc_attr_e( 'Select language', 'neolife-ayurveda' ); ?>">
							<button type="button" class="nl-lang-toggle__btn<?php echo 'en' === $nl_default_lang ? ' is-active' : ''; ?>" data-nl-set-lang="en">English</button>
							<span aria-hidden="true" class="nl-lang-toggle__sep">/</span>
							<button type="button" class="nl-lang-toggle__btn<?php echo 'kn' === $nl_default_lang ? ' is-active' : ''; ?>" data-nl-set-lang="kn">ಕನ್ನಡ</button>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</header>

	<!-- Shared Overlay Backdrop, Slide-Out Mini-Cart & Quick View Modal -->
	<div class="nl-overlay-backdrop" data-nl-backdrop aria-hidden="true"></div>
	<?php
	if ( $nl_wc_active ) {
		get_template_part( 'template-parts/mini-cart-drawer' );
		?>
		<div id="nl-quickview-modal" class="nl-quickview-modal" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Product Quick View', 'neolife-ayurveda' ); ?>" aria-hidden="true">
			<div class="nl-quickview-dialog">
				<button type="button" class="nl-quickview-close" data-nl-qv-close aria-label="<?php esc_attr_e( 'Close quick view', 'neolife-ayurveda' ); ?>">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
						<line x1="18" y1="6" x2="6" y2="18"></line>
						<line x1="6" y1="6" x2="18" y2="18"></line>
					</svg>
				</button>
				<div class="nl-quickview-body" data-nl-qv-body></div>
			</div>
		</div>
		<?php
	}
	?>
<?php endif; ?>
