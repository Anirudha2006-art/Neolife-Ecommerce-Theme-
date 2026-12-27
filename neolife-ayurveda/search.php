<?php
/**
 * Pro-Level Search Results Template (search.php)
 *
 * @package NeoLife_Ayurveda
 * @version 2.1.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
$nl_wc_active = class_exists( 'WooCommerce' );
$nl_found     = isset( $wp_query->found_posts ) ? (int) $wp_query->found_posts : 0;
?>

<main id="primary" class="nl-main">
	<?php
	get_template_part(
		'template-parts/page-header',
		null,
		[
			'eyebrow'  => __( 'Search Results', 'neolife-ayurveda' ),
			'title'    => sprintf(
				/* translators: %s: search query */
				__( 'Results for “%s”', 'neolife-ayurveda' ),
				get_search_query()
			),
			'subtitle' => sprintf(
				/* translators: %d: number of search results */
				_n( '%d matching result found.', '%d matching results found.', $nl_found, 'neolife-ayurveda' ),
				$nl_found
			),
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
						$nl_is_prod = 'product' === get_post_type();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<a href="<?php the_permalink(); ?>" class="nl-card__media">
									<?php the_post_thumbnail( 'neolife-card', [ 'loading' => 'lazy' ] ); ?>
								</a>
							<?php endif; ?>
							<div class="nl-card__body">
								<div class="nl-card__meta">
									<?php echo esc_html( $nl_is_prod ? __( 'Product', 'neolife-ayurveda' ) : __( 'Article', 'neolife-ayurveda' ) ); ?>
								</div>
								<h2 class="nl-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<div class="nl-card__excerpt"><?php the_excerpt(); ?></div>
								<div class="nl-card__footer">
									<a href="<?php the_permalink(); ?>" class="nl-card__readmore">
										<?php echo $nl_is_prod ? esc_html__( 'View Product', 'neolife-ayurveda' ) : esc_html__( 'Read Article', 'neolife-ayurveda' ); ?> &rarr;
									</a>
								</div>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php the_posts_pagination(); ?>
			<?php else : ?>
				<div class="nl-empty-state">
					<p><?php esc_html_e( 'No matching products or articles were found. Try searching by herb, category, SKU, or product name.', 'neolife-ayurveda' ); ?></p>
					<?php get_search_form(); ?>
					<div class="nl-empty-state__actions">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--primary">
							&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
						</a>
						<?php if ( $nl_wc_active ) : ?>
							<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--outline">
								<?php esc_html_e( 'Browse All Products', 'neolife-ayurveda' ); ?>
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
						<?php esc_html_e( 'Browse Shop', 'neolife-ayurveda' ); ?> &rarr;
					</a>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
