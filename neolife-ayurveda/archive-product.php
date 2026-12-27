<?php
/**
 * Enterprise WooCommerce Product Archive Template (archive-product.php)
 *
 * Adds sidebar position control, mobile filter drawer toggle, Grid/List view
 * switcher, and active filter chips while preserving ALL native WooCommerce
 * archive hooks for full plugin compatibility.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

$nl_sidebar_pos = (string) get_theme_mod( 'nl_shop_sidebar_position', 'left' );
$nl_has_sidebar = ( 'none' !== $nl_sidebar_pos ) && is_active_sidebar( 'shop-sidebar' );

do_action( 'woocommerce_before_main_content' );
?>

<header class="woocommerce-products-header nl-page-hero nl-page-hero--contained">
	<div class="nl-page-hero__top-nav">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-back-home-link">
			<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
				<line x1="19" y1="12" x2="5" y2="12"></line>
				<polyline points="12 19 5 12 12 5"></polyline>
			</svg>
			<span><?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?></span>
		</a>
	</div>
	<?php
	if ( function_exists( 'neolife_render_breadcrumbs' ) ) {
		neolife_render_breadcrumbs();
	}
	?>
	<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'NeoLives Mart Catalog', 'neolife-ayurveda' ); ?></span>
	<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
		<h1 class="woocommerce-products-header__title page-title nl-page-hero__title">
			<?php woocommerce_page_title(); ?>
		</h1>
	<?php endif; ?>
	<div class="nl-page-hero__subtitle">
		<?php do_action( 'woocommerce_archive_description' ); ?>
	</div>
</header>

<div class="nl-shop-toolbar-extra">
	<?php if ( $nl_has_sidebar ) : ?>
		<button type="button" class="nl-btn nl-btn--outline nl-btn--sm nl-filter-drawer-toggle" data-nl-filter-open aria-controls="nl-shop-sidebar" aria-expanded="false">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
				<line x1="4" y1="6" x2="20" y2="6"></line>
				<line x1="7" y1="12" x2="17" y2="12"></line>
				<line x1="10" y1="18" x2="14" y2="18"></line>
			</svg>
			<span><?php esc_html_e( 'Filters', 'neolife-ayurveda' ); ?></span>
		</button>
	<?php endif; ?>

	<div class="nl-view-toggle" role="group" aria-label="<?php esc_attr_e( 'Catalog view layout', 'neolife-ayurveda' ); ?>">
		<button type="button" class="nl-view-btn is-active" data-nl-shop-view="grid" aria-label="<?php esc_attr_e( 'Grid view', 'neolife-ayurveda' ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect></svg>
		</button>
		<button type="button" class="nl-view-btn" data-nl-shop-view="list" aria-label="<?php esc_attr_e( 'List view', 'neolife-ayurveda' ); ?>">
			<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"></line><line x1="8" y1="12" x2="21" y2="12"></line><line x1="8" y1="18" x2="21" y2="18"></line><line x1="3" y1="6" x2="3.01" y2="6"></line><line x1="3" y1="12" x2="3.01" y2="12"></line><line x1="3" y1="18" x2="3.01" y2="18"></line></svg>
		</button>
	</div>
</div>

<div class="nl-shop-layout<?php echo $nl_has_sidebar ? ' has-sidebar sidebar-' . esc_attr( $nl_sidebar_pos ) : ''; ?>" data-nl-shop-root>
	<?php if ( $nl_has_sidebar ) : ?>
		<aside id="nl-shop-sidebar" class="nl-shop-sidebar" aria-label="<?php esc_attr_e( 'Product filters', 'neolife-ayurveda' ); ?>">
			<div class="nl-shop-sidebar__mobile-head">
				<strong><?php esc_html_e( 'Filter Products', 'neolife-ayurveda' ); ?></strong>
				<button type="button" class="nl-drawer-close" data-nl-filter-close aria-label="<?php esc_attr_e( 'Close filters', 'neolife-ayurveda' ); ?>">
					<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
				</button>
			</div>
			<?php dynamic_sidebar( 'shop-sidebar' ); ?>
		</aside>
	<?php endif; ?>

	<div class="nl-shop-content">
		<?php
		if ( woocommerce_product_loop() ) {
			do_action( 'woocommerce_before_shop_loop' );

			woocommerce_product_loop_start();

			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}

			woocommerce_product_loop_end();

			do_action( 'woocommerce_after_shop_loop' );
		} else {
			do_action( 'woocommerce_no_products_found' );
		}
		?>
	</div>
</div>

<?php
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
