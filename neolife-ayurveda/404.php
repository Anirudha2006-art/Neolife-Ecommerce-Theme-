<?php
/**
 * Pro-Level 404 Not Found Template (404.php)
 *
 * Designed as a clean recovery screen with Return to Home, Browse Shop,
 * Order Tracking, live catalog search, and dynamic WooCommerce categories.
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
$nl_cats      = [];
if ( $nl_wc_active ) {
	$nl_cat_q = get_terms(
		[
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 6,
			'exclude'    => [ (int) get_option( 'default_product_cat' ) ],
		]
	);
	if ( ! is_wp_error( $nl_cat_q ) && ! empty( $nl_cat_q ) ) {
		$nl_cats = $nl_cat_q;
	}
}
?>

<main id="primary" class="nl-main">
	<section class="nl-404-hero">
		<div class="nl-container nl-404-hero__inner">
			<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Error 404', 'neolife-ayurveda' ); ?></span>
			<div class="nl-404-code" aria-hidden="true">404</div>
			<h1 class="nl-page-hero__title"><?php esc_html_e( 'This Page Could Not Be Found', 'neolife-ayurveda' ); ?></h1>
			<p class="nl-page-hero__subtitle" style="margin-left:auto;margin-right:auto;">
				<?php esc_html_e( 'The link may have moved or expired. Return to the homepage, search our store, or explore a category below.', 'neolife-ayurveda' ); ?>
			</p>

			<div class="nl-404-actions">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nl-btn nl-btn--gold nl-btn--lg">
					&larr; <?php esc_html_e( 'Return to Home', 'neolife-ayurveda' ); ?>
				</a>
				<?php if ( $nl_wc_active ) : ?>
					<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="nl-btn nl-btn--outline-light nl-btn--lg">
						<?php esc_html_e( 'Browse Shop', 'neolife-ayurveda' ); ?>
					</a>
				<?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/order-tracking/' ) ); ?>" class="nl-btn nl-btn--outline-light nl-btn--lg">
					<?php esc_html_e( 'Track Order', 'neolife-ayurveda' ); ?>
				</a>
			</div>

			<div class="nl-404-search">
				<?php get_search_form(); ?>
			</div>
		</div>
	</section>

	<?php if ( ! empty( $nl_cats ) ) : ?>
		<section class="nl-section nl-section--compact">
			<div class="nl-container">
				<div class="nl-section-header nl-section-header--center">
					<span class="nl-eyebrow"><?php esc_html_e( 'Quick Recovery', 'neolife-ayurveda' ); ?></span>
					<h2 class="nl-section-title"><?php esc_html_e( 'Explore Store Categories', 'neolife-ayurveda' ); ?></h2>
				</div>
				<div class="nl-404-cats">
					<?php foreach ( $nl_cats as $nl_cat ) : ?>
						<?php
						$nl_cat_link = get_term_link( $nl_cat );
						if ( is_wp_error( $nl_cat_link ) ) {
							continue;
						}
						?>
						<a href="<?php echo esc_url( $nl_cat_link ); ?>" class="nl-404-cat-card">
							<strong><?php echo esc_html( $nl_cat->name ); ?></strong>
							<span>
								<?php
								printf(
									/* translators: %d: product count */
									esc_html( _n( '%d product', '%d products', (int) $nl_cat->count, 'neolife-ayurveda' ) ),
									(int) $nl_cat->count
								);
								?>
							</span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>
</main>

<?php
get_footer();
