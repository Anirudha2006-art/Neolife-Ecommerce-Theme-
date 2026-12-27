<?php
/**
 * Pro-Level Single Post Template (single.php)
 *
 * @package NeoLife_Ayurveda
 * @version 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_wc_active = class_exists( 'WooCommerce' );
?>

<main id="primary" class="nl-main">
	<?php
	while ( have_posts() ) :
		the_post();
		get_template_part(
			'template-parts/page-header',
			null,
			[
				'eyebrow' => get_the_date() . ' · ' . get_the_author(),
				'title'   => get_the_title(),
			]
		);
		?>
		<section class="nl-section nl-section--compact">
			<div class="nl-container nl-single-layout<?php echo is_active_sidebar( 'sidebar-1' ) ? ' has-sidebar' : ''; ?>">
				<div class="nl-single-content">
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-surface-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="nl-article-featured">
								<?php the_post_thumbnail( 'large' ); ?>
							</div>
						<?php endif; ?>

						<div class="entry-content">
							<?php the_content(); ?>
						</div>
					</article>

					<div class="nl-page-nav-bar" aria-label="<?php esc_attr_e( 'Article navigation', 'neolife-ayurveda' ); ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
							&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
						</a>
						<?php if ( $nl_wc_active ) : ?>
							<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--primary nl-btn--sm">
								<?php esc_html_e( 'Explore Shop', 'neolife-ayurveda' ); ?> &rarr;
							</a>
						<?php endif; ?>
					</div>

					<?php
					the_post_navigation(
						[
							'prev_text' => esc_html__( '← %title', 'neolife-ayurveda' ),
							'next_text' => esc_html__( '%title →', 'neolife-ayurveda' ),
						]
					);

					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>

				<?php get_sidebar(); ?>
			</div>
		</section>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
