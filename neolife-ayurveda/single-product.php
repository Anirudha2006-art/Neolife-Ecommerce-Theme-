<?php
/**
 * Enterprise WooCommerce Single Product Template (single-product.php)
 *
 * Preserves ALL core WooCommerce single-product hooks for variable products,
 * Razorpay/PayU express buttons, Shiprocket PIN serviceability widgets, ACF
 * custom fields, WooCommerce Subscriptions, wishlists, gallery zoom/lightbox,
 * and customer reviews.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );
?>

<div class="nl-page-nav-bar nl-page-nav-bar--top" aria-label="<?php esc_attr_e( 'Store navigation', 'neolife-ayurveda' ); ?>">
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
		&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
	</a>
	<?php if ( function_exists( 'wc_get_page_permalink' ) ) : ?>
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
			&larr; <?php esc_html_e( 'Back to Shop', 'neolife-ayurveda' ); ?>
		</a>
	<?php endif; ?>
</div>
<?php
if ( function_exists( 'neolife_render_breadcrumbs' ) ) {
	neolife_render_breadcrumbs();
}

echo '<div class="nl-single-product-wrap">';

while ( have_posts() ) :
	the_post();
	wc_get_template_part( 'content', 'single-product' );
endwhile;

echo '</div>';

do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
