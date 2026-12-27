<?php
/**
 * Standard Page Template (page.php)
 *
 * Enterprise editorial layout for standard WordPress pages and WooCommerce
 * shortcodes (Cart, Checkout, My Account, Order Tracking), keeping Elementor
 * full-width pages untouched.
 *
 * @package NeoLife_Ayurveda
 * @version 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_elementor  = function_exists( 'neolife_is_elementor_page' ) && neolife_is_elementor_page();
$nl_wc_active  = class_exists( 'WooCommerce' );
$nl_is_wc_page = ( function_exists( 'is_cart' ) && is_cart() )
	|| ( function_exists( 'is_checkout' ) && is_checkout() )
	|| ( function_exists( 'is_account_page' ) && is_account_page() );
?>

<main id="primary" class="nl-main">
	<?php
	while ( have_posts() ) :
		the_post();

		if ( $nl_elementor ) :
			the_content();
		else :
			get_template_part(
				'template-parts/page-header',
				null,
				[
					'title'     => get_the_title(),
					'eyebrow'   => $nl_is_wc_page ? __( 'NeoLives Mart Store', 'neolife-ayurveda' ) : '',
					'show_shop' => $nl_wc_active,
				]
			);
			?>
			<section class="nl-section nl-section--compact">
				<div class="nl-container">
					<?php if ( $nl_is_wc_page ) : ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
							<div class="entry-content">
								<?php the_content(); ?>
							</div>
						</article>
					<?php else : ?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-surface-card' ); ?>>
							<div class="entry-content">
								<?php
								the_content();
								wp_link_pages(
									[
										'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'neolife-ayurveda' ),
										'after'  => '</div>',
									]
								);
								?>
							</div>
						</article>
					<?php endif; ?>

					<div class="nl-page-nav-bar" aria-label="<?php esc_attr_e( 'Page return navigation', 'neolife-ayurveda' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
							&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
						</a>
						<?php if ( $nl_wc_active ) : ?>
							<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--primary nl-btn--sm">
								<?php esc_html_e( 'Continue Shopping', 'neolife-ayurveda' ); ?> &rarr;
							</a>
						<?php endif; ?>
					</div>

					<?php
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
			</section>
			<?php
		endif;
	endwhile;
	?>
</main>

<?php
get_footer();
