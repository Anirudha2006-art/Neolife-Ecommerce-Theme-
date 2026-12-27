<?php
/**
 * Template Name: NeoLife — Order Tracking
 *
 * Uses WooCommerce native [woocommerce_order_tracking] shortcode safely.
 *
 * @package NeoLife_Ayurveda
 * @version 1.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="primary" class="nl-main">
	<?php
	get_template_part(
		'template-parts/page-header',
		null,
		[
			'eyebrow'  => __( 'Order Status & Delivery', 'neolife-ayurveda' ),
			'title'    => get_the_title(),
			'subtitle' => __( 'Enter your Order ID and billing email address to view your latest dispatch and delivery status.', 'neolife-ayurveda' ),
		]
	);
	?>

	<section class="nl-section">
		<div class="nl-container" style="max-width:760px;">
			<div class="nl-surface-card" data-nl-reveal>
				<?php
				if ( function_exists( 'neolife_render_shortcode_safe' ) && shortcode_exists( 'woocommerce_order_tracking' ) ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by native WooCommerce shortcode.
					echo neolife_render_shortcode_safe( '[woocommerce_order_tracking]' );
				} else {
					while ( have_posts() ) :
						the_post();
						the_content();
					endwhile;
				}
				?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
