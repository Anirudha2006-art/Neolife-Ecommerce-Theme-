<?php
/**
 * Main Fallback Template (index.php)
 *
 * Required by WordPress theme hierarchy.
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

<main id="primary" class="nl-main nl-section">
	<div class="nl-container">
		<?php if ( is_home() && ! is_front_page() ) : ?>
			<header class="nl-section-header">
				<div>
					<span class="nl-eyebrow"><?php esc_html_e( 'NeoLives Mart Journal', 'neolife-ayurveda' ); ?></span>
					<h1 class="nl-section-title"><?php single_post_title(); ?></h1>
				</div>
			</header>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="nl-grid nl-grid--3">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'nl-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a href="<?php the_permalink(); ?>" class="nl-card__media">
								<?php the_post_thumbnail( 'neolife-card' ); ?>
							</a>
						<?php endif; ?>
						<div class="nl-card__body">
							<div class="nl-card__meta">
								<?php echo esc_html( get_the_date() ); ?>
							</div>
							<h2 class="nl-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<div class="nl-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
							<div class="nl-card__footer">
								<a href="<?php the_permalink(); ?>" class="nl-btn nl-btn--outline">
									<?php esc_html_e( 'Read Article', 'neolife-ayurveda' ); ?>
								</a>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				[
					'mid_size'  => 2,
					'prev_text' => esc_html__( 'Previous', 'neolife-ayurveda' ),
					'next_text' => esc_html__( 'Next', 'neolife-ayurveda' ),
				]
			);
			?>
		<?php else : ?>
			<div class="nl-notice">
				<h2><?php esc_html_e( 'Nothing Found', 'neolife-ayurveda' ); ?></h2>
				<p><?php esc_html_e( 'It looks like no content matches your request yet. Try browsing the store or searching above.', 'neolife-ayurveda' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--primary">
					<?php esc_html_e( 'Back to Home', 'neolife-ayurveda' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php
get_footer();
