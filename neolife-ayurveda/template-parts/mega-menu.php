<?php
/**
 * Dynamic WooCommerce Mega Menu Template Part
 *
 * Pulls live product categories, subcategories, category thumbnails,
 * and featured products directly from WooCommerce. Includes an optional
 * Customizer promotional banner slot. Zero hardcoded products or prices.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

$nl_mm_enabled = (bool) get_theme_mod( 'nl_megamenu_enabled', true );
if ( ! $nl_mm_enabled ) {
	return;
}

$nl_mm_cats = get_terms(
	[
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
		'parent'     => 0,
		'number'     => 6,
		'exclude'    => [ (int) get_option( 'default_product_cat' ) ],
	]
);

if ( is_wp_error( $nl_mm_cats ) || empty( $nl_mm_cats ) ) {
	return;
}

$nl_mm_featured = wc_get_products(
	[
		'status'   => 'publish',
		'limit'    => 2,
		'featured' => true,
	]
);
if ( empty( $nl_mm_featured ) ) {
	$nl_mm_featured = wc_get_products(
		[
			'status'  => 'publish',
			'limit'   => 2,
			'orderby' => 'date',
			'order'   => 'DESC',
		]
	);
}

$nl_shop_url    = wc_get_page_permalink( 'shop' );
$nl_promo_title = (string) get_theme_mod( 'nl_megamenu_promo_title', __( 'Explore Authentic Formulations', 'neolife-ayurveda' ) );
$nl_promo_desc  = (string) get_theme_mod( 'nl_megamenu_promo_text', __( 'Browse our full WooCommerce catalog of classical oils, herbal infusions, and daily wellness essentials.', 'neolife-ayurveda' ) );
$nl_promo_cta   = (string) get_theme_mod( 'nl_megamenu_promo_cta', __( 'Shop Full Catalog', 'neolife-ayurveda' ) );
$nl_promo_link  = (string) get_theme_mod( 'nl_megamenu_promo_url', '' );
$nl_promo_href  = '' !== trim( $nl_promo_link ) ? $nl_promo_link : $nl_shop_url;
?>

<div id="nl-mega-menu" class="nl-mega-menu" role="region" aria-label="<?php esc_attr_e( 'Shop categories mega menu', 'neolife-ayurveda' ); ?>" hidden>
	<div class="nl-container nl-mega-menu__inner">
		<!-- Column 1–2: Live WooCommerce Categories & Subcategories -->
		<div class="nl-mega-menu__cats">
			<div class="nl-mega-menu__label"><?php esc_html_e( 'Shop by Category', 'neolife-ayurveda' ); ?></div>
			<div class="nl-mega-menu__cat-grid">
				<?php foreach ( $nl_mm_cats as $nl_parent_cat ) : ?>
					<?php
					$nl_parent_link = get_term_link( $nl_parent_cat );
					if ( is_wp_error( $nl_parent_link ) ) {
						continue;
					}
					$nl_thumb_id = (int) get_term_meta( $nl_parent_cat->term_id, 'thumbnail_id', true );
					$nl_thumb    = $nl_thumb_id ? (string) wp_get_attachment_image_url( $nl_thumb_id, 'thumbnail' ) : '';
					$nl_children = get_terms(
						[
							'taxonomy'   => 'product_cat',
							'hide_empty' => true,
							'parent'     => (int) $nl_parent_cat->term_id,
							'number'     => 4,
						]
					);
					?>
					<div class="nl-mega-cat">
						<a href="<?php echo esc_url( $nl_parent_link ); ?>" class="nl-mega-cat__head">
							<?php if ( '' !== $nl_thumb ) : ?>
								<img src="<?php echo esc_url( $nl_thumb ); ?>" alt="<?php echo esc_attr( $nl_parent_cat->name ); ?>" width="44" height="44" loading="lazy">
							<?php else : ?>
								<span class="nl-mega-cat__monogram" aria-hidden="true"><?php echo esc_html( function_exists( 'mb_substr' ) ? mb_substr( $nl_parent_cat->name, 0, 1 ) : substr( $nl_parent_cat->name, 0, 1 ) ); ?></span>
							<?php endif; ?>
							<span>
								<strong><?php echo esc_html( $nl_parent_cat->name ); ?></strong>
								<small>
									<?php
									printf(
										/* translators: %d: product count */
										esc_html( _n( '%d item', '%d items', (int) $nl_parent_cat->count, 'neolife-ayurveda' ) ),
										(int) $nl_parent_cat->count
									);
									?>
								</small>
							</span>
						</a>

						<?php if ( ! is_wp_error( $nl_children ) && ! empty( $nl_children ) ) : ?>
							<ul class="nl-mega-cat__sub">
								<?php foreach ( $nl_children as $nl_child_cat ) : ?>
									<?php
									$nl_child_link = get_term_link( $nl_child_cat );
									if ( is_wp_error( $nl_child_link ) ) {
										continue;
									}
									?>
									<li><a href="<?php echo esc_url( $nl_child_link ); ?>"><?php echo esc_html( $nl_child_cat->name ); ?></a></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Column 3: Live Featured WooCommerce Products -->
		<?php if ( ! empty( $nl_mm_featured ) ) : ?>
			<div class="nl-mega-menu__featured">
				<div class="nl-mega-menu__label"><?php esc_html_e( 'Featured Picks', 'neolife-ayurveda' ); ?></div>
				<div class="nl-mega-featured-list">
					<?php foreach ( $nl_mm_featured as $nl_fp ) : ?>
						<?php
						if ( ! $nl_fp instanceof WC_Product ) {
							continue;
						}
						$nl_fp_img = function_exists( 'neolife_resolve_product_image_url' )
							? neolife_resolve_product_image_url( $nl_fp, 'thumbnail' )
							: ( $nl_fp->get_image_id()
								? (string) wp_get_attachment_image_url( $nl_fp->get_image_id(), 'thumbnail' )
								: wc_placeholder_img_src( 'thumbnail' ) );
						?>
						<a href="<?php echo esc_url( get_permalink( $nl_fp->get_id() ) ); ?>" class="nl-mega-product">
							<img src="<?php echo esc_url( $nl_fp_img ); ?>" alt="<?php echo esc_attr( $nl_fp->get_name() ); ?>" width="56" height="56" loading="lazy">
							<div>
								<span class="nl-mega-product__name"><?php echo esc_html( $nl_fp->get_name() ); ?></span>
								<span class="nl-mega-product__price"><?php echo wp_kses_post( $nl_fp->get_price_html() ); ?></span>
							</div>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<!-- Column 4: Editorial Promo Banner -->
		<div class="nl-mega-menu__promo">
			<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'NeoLives Mart', 'neolife-ayurveda' ); ?></span>
			<h4><?php echo esc_html( $nl_promo_title ); ?></h4>
			<p><?php echo esc_html( $nl_promo_desc ); ?></p>
			<a href="<?php echo esc_url( $nl_promo_href ); ?>" class="nl-btn nl-btn--gold nl-btn--sm">
				<?php echo esc_html( $nl_promo_cta ); ?>
			</a>
		</div>
	</div>
</div>
