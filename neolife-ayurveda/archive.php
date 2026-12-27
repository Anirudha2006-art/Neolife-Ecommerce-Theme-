<?php
/**
 * Pro-Level Archive Template (archive.php)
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
	get_template_part(
		'template-parts/page-header',
		null,
		[
			'eyebrow'  => __( 'Wellness Journal', 'neolife-ayurveda' ),
			'title'    => wp_strip_all_tags( get_the_archive_title() ),
			'subtitle' => wp_strip_all_tags( get_the_archive_description() ),
		]
	);
	?>

	<section class="nl-section nl-section--compact">
		<div class="nl-container">
			<?php if ( have_posts() ) : ?>
				<div class="nl-grid nl-grid--3">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="nl-card__media">
									<?php the_post_thumbnail( 'neolife-card', [ 'loading' => 'lazy' ] ); ?>
								</a>
							<?php endif; ?>
							<div class="nl-card__body">
								<div class="nl-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
								<h2 class="nl-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<div class="nl-card__excerpt"><?php the_excerpt(); ?></div>
								<div class="nl-card__footer">
									<a href="<?php the_permalink(); ?>" class="nl-card__readmore">
										<?php esc_html_e( 'Read Article', 'neolife-ayurveda' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="nl-empty-state">
					<p><?php esc_html_e( 'No entries found in this archive.', 'neolife-ayurveda' ); ?></p>
					<div class="nl-empty-state__actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--primary">
							&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
						</a>
						<?php if ( $nl_wc_active ) : ?>
							<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--outline">
								<?php esc_html_e( 'Browse Shop', 'neolife-ayurveda' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			<?php endif; ?>

			<div class="nl-page-nav-bar">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
					&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
				</a>
				<?php if ( $nl_wc_active ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--primary nl-btn--sm">
						<?php esc_html_e( 'Visit Store', 'neolife-ayurveda' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
