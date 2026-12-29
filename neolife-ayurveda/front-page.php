<?php
/**
 * Enterprise 13-Section Front Page Template (front-page.php)
 *
 * 100% live WooCommerce data — zero hardcoded products, prices, ratings,
 * discounts, stock counts, or unsubstantiated medical claims.
 *
 * Sections:
 * 1. Flagship Bilingual Hero ("Ancient Wisdom. Modern Wellness.")
 * 2. Editorial Trust & Service Strip
 * 3. Shop by Category (Live WC Categories)
 * 4. Bestsellers Horizontal Carousel (Vanilla JS scroll-snap)
 * 5. Shop by Wellness Needs (Configurable WC Categories — lifestyle framed)
 * 6. Featured Collection Editorial Banner
 * 7. New Arrivals (Live WC Recent Products)
 * 8. Brand Story & Coastal Karnataka Centers
 * 9. Why Choose NeoLives Mart?
 * 10. Special Offers (Live WC Sale Products)
 * 11. Customer Reviews (Approved WC Reviews)
 * 12. Wellness Journal (Latest Posts)
 * 13. Newsletter & Exclusive Updates
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$nl_wc_active   = function_exists( 'neolife_has_woocommerce' ) ? neolife_has_woocommerce() : class_exists( 'WooCommerce' );
$nl_shop_url    = $nl_wc_active ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$nl_img_uri     = trailingslashit( get_template_directory_uri() ) . 'assets/images/';
$nl_is_elem     = function_exists( 'neolife_is_elementor_page' ) && neolife_is_elementor_page();
$nl_default_lng = (string) get_theme_mod( 'nl_default_hero_lang', 'en' );
$nl_has_ml      = function_exists( 'neolife_has_multilingual' ) && neolife_has_multilingual();
?>

<main id="primary" class="nl-main">
	<?php if ( $nl_is_elem ) : ?>
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	<?php else : ?>
		<?php
		$nl_hero_en      = (string) get_theme_mod( 'nl_hero_heading', __( 'Ancient Wisdom. Modern Wellness.', 'neolife-ayurveda' ) );
		$nl_hero_lead_en = (string) get_theme_mod( 'nl_hero_subheading', __( 'Authentic Ayurvedic formulations, slow-infused botanical oils, and daily herbal rituals delivered across India.', 'neolife-ayurveda' ) );
		$nl_hero_kn      = (string) get_theme_mod( 'nl_hero_heading_kn', 'ಆಯುರ್ವೇದದ ಜ್ಞಾನ. ಆರೋಗ್ಯಕರ ಜೀವನ.' );
		$nl_hero_lead_kn = (string) get_theme_mod( 'nl_hero_subheading_kn', 'ಅಧಿಕೃತ ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು, ಶಾಸ್ತ್ರೀಯ ತೈಲಗಳು ಮತ್ತು ದೈನಂದಿನ ಗಿಡಮೂಲಿಕೆ ಪಾನೀಯಗಳು ಸುರಕ್ಷಿತವಾಗಿ ನಿಮ್ಮ ಮನೆ ಬಾಗಿಲಿಗೆ.' );
		$nl_active_title = 'kn' === $nl_default_lng ? $nl_hero_kn : $nl_hero_en;
		$nl_active_lead  = 'kn' === $nl_default_lng ? $nl_hero_lead_kn : $nl_hero_lead_en;
		$nl_custom_hero  = (string) get_theme_mod( 'nl_hero_image', '' );
		$nl_hero_img_src = '' !== $nl_custom_hero ? $nl_custom_hero : $nl_img_uri . 'hero-botanicals.jpg';
		$nl_manufacturer = trim( (string) get_theme_mod( 'nl_manufacturer_info', '' ) );
		$nl_license      = trim( (string) get_theme_mod( 'nl_license_info', '' ) );

		$nl_wc_cats = [];
		if ( $nl_wc_active ) {
			$nl_cat_query = get_terms(
				[
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'parent'     => 0,
					'number'     => 8,
					'exclude'    => [ (int) get_option( 'default_product_cat' ) ],
				]
			);
			if ( ! is_wp_error( $nl_cat_query ) && ! empty( $nl_cat_query ) ) {
				$nl_wc_cats = $nl_cat_query;
			}
		}

		$nl_fallback_imgs = [ 'wellness-herbs-mortar.jpg', 'wellness-abhyanga.jpg', 'wellness-morning-ritual.jpg', 'wellness-consultation.jpg' ];
		$nl_wellness_imgs = [
			'wellness-abhyanga.jpg',
			'wellness-herbs-mortar.jpg',
			'wellness-skincare.jpg',
			'wellness-morning-ritual.jpg',
			'wellness-consultation.jpg',
			'wellness-garden.jpg',
		];
		?>

		<!-- 1. Flagship Bilingual Hero (Botanical Panning + Staggered Entrance) -->
		<section class="nl-hp-hero">
			<div class="nl-hp-hero__bg" aria-hidden="true">
				<img src="<?php echo esc_url( $nl_img_uri . 'wellness-garden.jpg' ); ?>" alt="" width="1440" height="810" fetchpriority="low">
			</div>
			<div class="nl-hp-hero__scrim" aria-hidden="true"></div>
			<div class="nl-container nl-hp-hero__grid">
				<div class="nl-hp-hero__copy">
					<div class="nl-hp-hero__top">
						<span
							class="nl-hp-hero__kicker"
							data-nl-en="<?php echo esc_attr__( 'Neolives Wellness Center Private Limited · India', 'neolife-ayurveda' ); ?>"
							data-nl-kn="ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್ · ಭಾರತ"
						>
							<?php echo 'kn' === $nl_default_lng ? esc_html( 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್ · ಭಾರತ' ) : esc_html__( 'Neolives Wellness Center Private Limited · India', 'neolife-ayurveda' ); ?>
						</span>

						<?php if ( ! $nl_has_ml ) : ?>
							<div class="nl-hero-lang-pill" role="group" aria-label="<?php esc_attr_e( 'Hero language switcher', 'neolife-ayurveda' ); ?>">
								<button type="button" class="nl-hero-lang-pill__btn<?php echo 'en' === $nl_default_lng ? ' is-active' : ''; ?>" data-nl-set-lang="en">English</button>
								<button type="button" class="nl-hero-lang-pill__btn<?php echo 'kn' === $nl_default_lng ? ' is-active' : ''; ?>" data-nl-set-lang="kn">ಕನ್ನಡ</button>
							</div>
						<?php endif; ?>
					</div>

					<h1
						class="nl-hp-hero__title"
						data-nl-en="<?php echo esc_attr( $nl_hero_en ); ?>"
						data-nl-kn="<?php echo esc_attr( $nl_hero_kn ); ?>"
					>
						<?php echo esc_html( $nl_active_title ); ?>
					</h1>

					<div class="nl-hp-hero__rule" aria-hidden="true"></div>

					<p
						class="nl-hp-hero__lead"
						data-nl-en="<?php echo esc_attr( $nl_hero_lead_en ); ?>"
						data-nl-kn="<?php echo esc_attr( $nl_hero_lead_kn ); ?>"
					>
						<?php echo esc_html( $nl_active_lead ); ?>
					</p>

					<div class="nl-hp-hero__actions">
						<a
							href="<?php echo esc_url( $nl_shop_url ); ?>"
							class="nl-btn nl-btn--gold nl-btn--lg nl-btn--sheen"
							data-nl-en="<?php echo esc_attr__( 'Shop Now', 'neolife-ayurveda' ); ?>"
							data-nl-kn="ಈಗ ಖರೀದಿಸಿ"
						>
							<?php echo 'kn' === $nl_default_lng ? esc_html( 'ಈಗ ಖರೀದಿಸಿ' ) : esc_html__( 'Shop Now', 'neolife-ayurveda' ); ?>
						</a>
						<a
							href="#bestsellers"
							class="nl-btn nl-btn--outline-light nl-btn--lg"
							data-nl-en="<?php echo esc_attr__( 'Explore Bestsellers', 'neolife-ayurveda' ); ?>"
							data-nl-kn="ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು"
						>
							<?php echo 'kn' === $nl_default_lng ? esc_html( 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು' ) : esc_html__( 'Explore Bestsellers', 'neolife-ayurveda' ); ?>
						</a>
					</div>

					<div class="nl-hp-hero__meta">
						<span><?php esc_html_e( 'Free delivery above ₹999', 'neolife-ayurveda' ); ?></span>
						<span aria-hidden="true">·</span>
						<span><?php esc_html_e( 'UPI, Cards & COD', 'neolife-ayurveda' ); ?></span>
						<span aria-hidden="true">·</span>
						<span><?php esc_html_e( 'Pan-India Shipping', 'neolife-ayurveda' ); ?></span>
					</div>
				</div>

				<div class="nl-hp-hero__media-frame" data-nl-parallax="0.05">
					<div class="nl-hp-hero__media">
						<?php if ( '' === $nl_custom_hero && has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'neolife-hero', [ 'fetchpriority' => 'high' ] ); ?>
						<?php else : ?>
							<img src="<?php echo esc_url( $nl_hero_img_src ); ?>" alt="<?php echo esc_attr( $nl_hero_en ); ?>" width="1200" height="750" fetchpriority="high">
						<?php endif; ?>
					</div>
				</div>
			</div>
		</section>

		<!-- 1b. Quiet Editorial Heritage Ribbon -->
		<div class="nl-marquee" aria-label="<?php esc_attr_e( 'NeoLives Mart highlights', 'neolife-ayurveda' ); ?>">
			<div class="nl-marquee__track">
				<?php
				$nl_ribbon_items = [
					__( 'Coastal Karnataka Heritage', 'neolife-ayurveda' ),
					__( 'Classical Botanical Formulations', 'neolife-ayurveda' ),
					__( 'Protective Amber Glass Packaging', 'neolife-ayurveda' ),
					__( 'Tracked Pan-India Dispatch', 'neolife-ayurveda' ),
					__( 'UPI, Cards, Net Banking & COD', 'neolife-ayurveda' ),
					__( 'Transparent Legal & Policy Centre', 'neolife-ayurveda' ),
				];
				for ( $nl_loop = 0; $nl_loop < 2; $nl_loop++ ) :
					?>
					<div class="nl-marquee__group"<?php echo 1 === $nl_loop ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $nl_ribbon_items as $nl_r_text ) : ?>
							<span><?php echo esc_html( $nl_r_text ); ?></span>
							<span class="nl-marquee__dot" aria-hidden="true">✦</span>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>

		<!-- 2. Refined Enterprise Service & Heritage Ledger -->
		<?php
		$nl_pub_count = 0;
		if ( $nl_wc_active ) {
			$nl_wc_counts = wp_count_posts( 'product' );
			if ( is_object( $nl_wc_counts ) && isset( $nl_wc_counts->publish ) ) {
				$nl_pub_count = (int) $nl_wc_counts->publish;
			}
		}
		?>
		<section class="nl-hp-trust" aria-label="<?php esc_attr_e( 'Store highlights', 'neolife-ayurveda' ); ?>">
			<div class="nl-container nl-hp-trust__grid" data-nl-stagger="alternate">
				<div class="nl-hp-trust__item">
					<span class="nl-hp-trust__figure"><?php echo $nl_pub_count > 0 ? esc_html( (string) $nl_pub_count ) : esc_html__( 'Live', 'neolife-ayurveda' ); ?></span>
					<h3 class="nl-hp-trust__title"><?php esc_html_e( 'Neolives Formulations', 'neolife-ayurveda' ); ?></h3>
					<p class="nl-hp-trust__sub"><?php esc_html_e( 'Classical, Patent & Folklore', 'neolife-ayurveda' ); ?></p>
				</div>
				<div class="nl-hp-trust__item">
					<span class="nl-hp-trust__figure">2</span>
					<h3 class="nl-hp-trust__title"><?php esc_html_e( 'Wellness Centers', 'neolife-ayurveda' ); ?></h3>
					<p class="nl-hp-trust__sub"><?php esc_html_e( 'Udupi & Brahmavara, coastal Karnataka', 'neolife-ayurveda' ); ?></p>
				</div>
				<div class="nl-hp-trust__item">
					<span class="nl-hp-trust__figure">₹999</span>
					<h3 class="nl-hp-trust__title"><?php esc_html_e( 'Free Pan-India Shipping', 'neolife-ayurveda' ); ?></h3>
					<p class="nl-hp-trust__sub"><?php esc_html_e( 'Tracked standard delivery on eligible orders', 'neolife-ayurveda' ); ?></p>
				</div>
				<div class="nl-hp-trust__item">
					<span class="nl-hp-trust__figure"><?php esc_html_e( 'UPI · COD', 'neolife-ayurveda' ); ?></span>
					<h3 class="nl-hp-trust__title"><?php esc_html_e( 'Secure Indian Checkout', 'neolife-ayurveda' ); ?></h3>
					<p class="nl-hp-trust__sub"><?php esc_html_e( 'UPI, debit/credit cards, net banking & COD', 'neolife-ayurveda' ); ?></p>
				</div>
			</div>
		</section>

		<!-- 3. Shop by Category (Live WooCommerce Categories) -->
		<section class="nl-section nl-section--ivory">
			<div class="nl-container">
				<div class="nl-section-header">
					<div data-nl-reveal="left">
						<span class="nl-eyebrow"><?php esc_html_e( 'Curated Departments', 'neolife-ayurveda' ); ?></span>
						<h2 class="nl-section-title"><?php esc_html_e( 'Shop by Category', 'neolife-ayurveda' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-btn nl-btn--outline" data-nl-reveal="right">
						<?php esc_html_e( 'Browse All', 'neolife-ayurveda' ); ?>
					</a>
				</div>

				<?php if ( ! empty( $nl_wc_cats ) ) : ?>
					<div class="nl-hp-cats" data-nl-stagger="left">
						<?php foreach ( array_slice( $nl_wc_cats, 0, 4 ) as $index => $term ) : ?>
							<?php
							$link = get_term_link( $term );
							if ( is_wp_error( $link ) ) {
								continue;
							}
							$thumb_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
							$img_url  = $thumb_id ? (string) wp_get_attachment_image_url( $thumb_id, 'neolife-portrait' ) : $nl_img_uri . $nl_fallback_imgs[ $index % 4 ];
							?>
							<a href="<?php echo esc_url( $link ); ?>" class="nl-hp-cat">
								<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $term->name ); ?>" width="600" height="750" loading="lazy">
								<div class="nl-hp-cat__scrim">
									<h3 class="nl-hp-cat__name"><?php echo esc_html( $term->name ); ?></h3>
									<span class="nl-hp-cat__meta">
										<?php
										printf(
											/* translators: %d: product count */
											esc_html( _n( '%d product', '%d products', (int) $term->count, 'neolife-ayurveda' ) ),
											(int) $term->count
										);
										?>
									</span>
								</div>
							</a>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<div class="nl-empty-state">
						<p><?php esc_html_e( 'Add product categories under Products → Categories in WordPress to showcase your live Ayurvedic collections here.', 'neolife-ayurveda' ); ?></p>
						<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-btn nl-btn--outline"><?php esc_html_e( 'Visit Shop', 'neolife-ayurveda' ); ?></a>
					</div>
				<?php endif; ?>
			</div>
		</section>

		<?php
		// 3b. Reverse-Direction Clickable Category & Practice Marquee (live WooCommerce terms).
		if ( taxonomy_exists( 'product_cat' ) ) :
			$nl_marquee_terms = get_terms(
				[
					'taxonomy'   => 'product_cat',
					'hide_empty' => true,
					'number'     => 16,
					'orderby'    => 'count',
					'order'      => 'DESC',
				]
			);
			if ( ! is_wp_error( $nl_marquee_terms ) && ! empty( $nl_marquee_terms ) ) :
				?>
				<div class="nl-marquee nl-marquee--light nl-marquee--reverse" role="region" aria-label="<?php esc_attr_e( 'Browse Ayurveda practices and categories', 'neolife-ayurveda' ); ?>">
					<div class="nl-marquee__track">
						<?php for ( $nl_mloop = 0; $nl_mloop < 2; $nl_mloop++ ) : ?>
							<div class="nl-marquee__group"<?php echo 1 === $nl_mloop ? ' aria-hidden="true"' : ''; ?>>
								<?php foreach ( $nl_marquee_terms as $nl_mterm ) : ?>
									<?php
									$nl_murl = get_term_link( $nl_mterm );
									if ( is_wp_error( $nl_murl ) ) {
										continue;
									}
									?>
									<a
										href="<?php echo esc_url( $nl_murl ); ?>"
										class="nl-marquee__link"
										<?php echo 1 === $nl_mloop ? 'tabindex="-1"' : ''; ?>
									>
										<span><?php echo esc_html( $nl_mterm->name ); ?></span>
										<span class="nl-marquee__count">(<?php echo esc_html( (string) (int) $nl_mterm->count ); ?>)</span>
									</a>
									<span class="nl-marquee__dot" aria-hidden="true">✦</span>
								<?php endforeach; ?>
							</div>
						<?php endfor; ?>
					</div>
				</div>
				<?php
			endif;
		endif;
		?>

		<!-- 4. Bestsellers Horizontal Carousel (Live WooCommerce Catalog) -->
		<?php if ( (bool) get_theme_mod( 'nl_show_bestsellers', true ) ) : ?>
			<section id="bestsellers" class="nl-section nl-section--white">
				<div class="nl-container">
					<div class="nl-section-header">
						<div data-nl-reveal="down">
							<span class="nl-eyebrow"><?php esc_html_e( 'Most Ordered', 'neolife-ayurveda' ); ?></span>
							<h2 class="nl-section-title"><?php esc_html_e( 'Bestsellers', 'neolife-ayurveda' ); ?></h2>
						</div>
						<div class="nl-carousel-controls-wrap" data-nl-reveal="right">
							<div class="nl-carousel-arrows" data-nl-carousel-controls="bestsellers-track">
								<button type="button" class="nl-carousel-btn" data-nl-dir="prev" aria-label="<?php esc_attr_e( 'Scroll previous products', 'neolife-ayurveda' ); ?>">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="15 18 9 12 15 6"></polyline></svg>
								</button>
								<button type="button" class="nl-carousel-btn" data-nl-dir="next" aria-label="<?php esc_attr_e( 'Scroll next products', 'neolife-ayurveda' ); ?>">
									<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="9 18 15 12 9 6"></polyline></svg>
								</button>
							</div>
							<a href="<?php echo esc_url( $nl_wc_active ? add_query_arg( 'orderby', 'popularity', $nl_shop_url ) : $nl_shop_url ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
								<?php esc_html_e( 'View All', 'neolife-ayurveda' ); ?>
							</a>
						</div>
					</div>

					<?php
					$nl_best_products = [];
					if ( $nl_wc_active ) {
						$nl_best_products = wc_get_products(
							[
								'status'  => 'publish',
								'limit'   => 8,
								'orderby' => 'popularity',
								'order'   => 'DESC',
							]
						);
						if ( empty( $nl_best_products ) ) {
							$nl_best_products = wc_get_products(
								[
									'status' => 'publish',
									'limit'  => 8,
								]
							);
						}
					}
					?>

					<?php if ( ! empty( $nl_best_products ) ) : ?>
						<div id="bestsellers-track" class="nl-carousel-track" data-nl-carousel data-nl-stagger="up" tabindex="0" aria-label="<?php esc_attr_e( 'Bestselling products carousel', 'neolife-ayurveda' ); ?>">
							<?php foreach ( $nl_best_products as $nl_prod ) : ?>
								<?php
								if ( ! $nl_prod instanceof WC_Product ) {
									continue;
								}
								$nl_pid       = $nl_prod->get_id();
								$nl_plink     = (string) get_permalink( $nl_pid );
								$nl_img_id    = $nl_prod->get_image_id();
								$nl_main_img  = function_exists( 'neolife_resolve_product_image_url' )
									? neolife_resolve_product_image_url( $nl_prod, 'neolife-square' )
									: ( $nl_img_id ? (string) wp_get_attachment_image_url( $nl_img_id, 'neolife-square' ) : wc_placeholder_img_src( 'woocommerce_thumbnail' ) );
								$nl_hover_img = (bool) get_theme_mod( 'nl_card_hover_image', true )
									? ( function_exists( 'neolife_resolve_product_hover_image_url' )
										? neolife_resolve_product_hover_image_url( $nl_prod, 'neolife-square' )
										: '' )
									: '';
								$nl_avg       = (float) $nl_prod->get_average_rating();
								$nl_rev_count = (int) $nl_prod->get_review_count();
								$nl_is_simple = $nl_prod->is_type( 'simple' ) && $nl_prod->is_purchasable() && $nl_prod->is_in_stock();
								$nl_sale_pct  = 0;
								if ( $nl_prod->is_on_sale() && $nl_prod->is_type( 'simple' ) ) {
									$nl_reg  = (float) $nl_prod->get_regular_price();
									$nl_sale = (float) $nl_prod->get_sale_price();
									if ( $nl_reg > 0 && $nl_sale > 0 && $nl_sale < $nl_reg ) {
										$nl_sale_pct = (int) round( ( ( $nl_reg - $nl_sale ) / $nl_reg ) * 100 );
									}
								}
								?>
								<article class="nl-pcard nl-carousel-item">
									<div class="nl-pcard__media<?php echo '' !== $nl_hover_img ? ' has-hover-img' : ''; ?>">
										<?php if ( $nl_sale_pct >= 1 ) : ?>
											<span class="nl-pcard__badge"><?php echo esc_html( '-' . $nl_sale_pct . '%' ); ?></span>
										<?php elseif ( $nl_prod->is_on_sale() ) : ?>
											<span class="nl-pcard__badge"><?php esc_html_e( 'Sale', 'neolife-ayurveda' ); ?></span>
										<?php endif; ?>

										<button type="button" class="nl-qv-trigger nl-pcard__qv" data-nl-quick-view="<?php echo esc_attr( (string) $nl_pid ); ?>">
											<?php esc_html_e( 'Quick View', 'neolife-ayurveda' ); ?>
										</button>

										<a href="<?php echo esc_url( $nl_plink ); ?>" class="nl-pcard__img-link">
											<img src="<?php echo esc_url( $nl_main_img ); ?>" alt="<?php echo esc_attr( $nl_prod->get_name() ); ?>" class="nl-pcard__img-primary" width="600" height="600" loading="lazy">
											<?php if ( '' !== $nl_hover_img ) : ?>
												<img src="<?php echo esc_url( $nl_hover_img ); ?>" alt="" aria-hidden="true" class="nl-pcard__img-secondary" width="600" height="600" loading="lazy">
											<?php endif; ?>
										</a>
									</div>

									<div class="nl-pcard__body">
										<h3 class="nl-pcard__title">
											<a href="<?php echo esc_url( $nl_plink ); ?>"><?php echo esc_html( $nl_prod->get_name() ); ?></a>
										</h3>

										<?php if ( $nl_rev_count > 0 && $nl_avg > 0 ) : ?>
											<div class="nl-pcard__rating">
												<span class="nl-stars" aria-hidden="true"><?php echo esc_html( str_repeat( '★', (int) round( $nl_avg ) ) . str_repeat( '☆', max( 0, 5 - (int) round( $nl_avg ) ) ) ); ?></span>
												<span>(<?php echo esc_html( (string) $nl_rev_count ); ?>)</span>
											</div>
										<?php endif; ?>

										<div class="nl-pcard__stock">
											<?php if ( $nl_prod->is_in_stock() ) : ?>
												<span class="nl-stock nl-stock--in"><?php esc_html_e( 'In stock', 'neolife-ayurveda' ); ?></span>
											<?php else : ?>
												<span class="nl-stock nl-stock--out"><?php esc_html_e( 'Out of stock', 'neolife-ayurveda' ); ?></span>
											<?php endif; ?>
										</div>

										<div class="nl-pcard__price"><?php echo wp_kses_post( $nl_prod->get_price_html() ); ?></div>

										<div class="nl-cta-pair<?php echo $nl_is_simple ? ' has-two-btns' : ''; ?>">
											<a
												href="<?php echo esc_url( $nl_is_simple ? $nl_prod->add_to_cart_url() : $nl_plink ); ?>"
												class="nl-btn nl-btn--primary nl-pcard__cta<?php echo $nl_is_simple ? ' ajax_add_to_cart add_to_cart_button' : ''; ?>"
												data-quantity="1"
												data-product_id="<?php echo esc_attr( (string) $nl_pid ); ?>"
												data-product_sku="<?php echo esc_attr( $nl_prod->get_sku() ); ?>"
											>
												<?php echo esc_html( $nl_is_simple ? __( 'Add to Cart', 'neolife-ayurveda' ) : __( 'View Options', 'neolife-ayurveda' ) ); ?>
											</a>
											<?php if ( $nl_is_simple && function_exists( 'neolife_get_buy_now_url' ) ) : ?>
												<a
													href="<?php echo esc_url( neolife_get_buy_now_url( $nl_prod ) ); ?>"
													class="nl-btn nl-btn--gold nl-pcard__cta nl-buy-now-link"
													rel="nofollow"
												>
													<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
												</a>
											<?php endif; ?>
										</div>
									</div>
								</article>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<div class="nl-empty-state">
							<p><?php esc_html_e( 'Published WooCommerce products will populate the Bestsellers carousel automatically as orders are placed.', 'neolife-ayurveda' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- 5. Shop by Wellness Needs (Configurable Live WooCommerce Categories — Lifestyle Framed) -->
		<?php if ( (bool) get_theme_mod( 'nl_show_wellness', true ) ) : ?>
			<?php
			$nl_need_terms = [];
			if ( $nl_wc_active ) {
				$nl_slugs_raw = trim( (string) get_theme_mod( 'nl_wellness_needs_slugs', '' ) );
				if ( '' !== $nl_slugs_raw ) {
					$nl_slugs = array_filter( array_map( 'sanitize_title', explode( ',', $nl_slugs_raw ) ) );
					if ( ! empty( $nl_slugs ) ) {
						$nl_q = get_terms(
							[
								'taxonomy'   => 'product_cat',
								'slug'       => $nl_slugs,
								'hide_empty' => true,
							]
						);
						if ( ! is_wp_error( $nl_q ) && ! empty( $nl_q ) ) {
							$nl_need_terms = $nl_q;
						}
					}
				}
				if ( empty( $nl_need_terms ) && ! empty( $nl_wc_cats ) ) {
					$nl_need_terms = array_slice( $nl_wc_cats, 0, 6 );
				}
			}
			?>
			<section class="nl-section nl-section--ivory">
				<div class="nl-container">
					<div class="nl-section-header nl-section-header--center" data-nl-reveal="flip">
						<span class="nl-eyebrow"><?php esc_html_e( 'Daily Rituals & Balance', 'neolife-ayurveda' ); ?></span>
						<h2 class="nl-section-title"><?php esc_html_e( 'Shop by Wellness Needs', 'neolife-ayurveda' ); ?></h2>
						<p class="nl-section-lead">
							<?php esc_html_e( 'Explore collections organized around everyday Ayurvedic routines, traditional self-care practices, and herbal pantry essentials.', 'neolife-ayurveda' ); ?>
						</p>
					</div>

					<?php if ( ! empty( $nl_need_terms ) ) : ?>
						<div class="nl-wellness-grid" data-nl-stagger="alternate">
							<?php foreach ( $nl_need_terms as $nl_idx => $nl_term ) : ?>
								<?php
								$nl_term_url = get_term_link( $nl_term );
								if ( is_wp_error( $nl_term_url ) ) {
									continue;
								}
								$nl_desc       = trim( wp_strip_all_tags( (string) $nl_term->description ) );
								$nl_t_thumb_id = (int) get_term_meta( $nl_term->term_id, 'thumbnail_id', true );
								$nl_t_img      = $nl_t_thumb_id
									? (string) wp_get_attachment_image_url( $nl_t_thumb_id, 'neolife-card' )
									: $nl_img_uri . $nl_wellness_imgs[ $nl_idx % count( $nl_wellness_imgs ) ];
								?>
								<a href="<?php echo esc_url( $nl_term_url ); ?>" class="nl-wellness-tile">
									<div class="nl-wellness-tile__media">
										<img src="<?php echo esc_url( $nl_t_img ); ?>" alt="<?php echo esc_attr( $nl_term->name ); ?>" width="640" height="420" loading="lazy">
									</div>
									<div class="nl-wellness-tile__body">
										<span class="nl-wellness-tile__num"><?php echo esc_html( sprintf( '%02d', $nl_idx + 1 ) ); ?></span>
										<h3 class="nl-wellness-tile__title"><?php echo esc_html( $nl_term->name ); ?></h3>
										<?php if ( '' !== $nl_desc ) : ?>
											<p class="nl-wellness-tile__desc"><?php echo esc_html( wp_trim_words( $nl_desc, 14 ) ); ?></p>
										<?php endif; ?>
										<span class="nl-wellness-tile__link">
											<?php
											printf(
												/* translators: %d: product count */
												esc_html( _n( 'Explore %d item →', 'Explore %d items →', (int) $nl_term->count, 'neolife-ayurveda' ) ),
												(int) $nl_term->count
											);
											?>
										</span>
									</div>
								</a>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<div class="nl-empty-state">
							<p><?php esc_html_e( 'Configure product category slugs under Appearance → Customize → NeoLives Mart Theme Control Center to curate Wellness Needs tiles.', 'neolife-ayurveda' ); ?></p>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>

		<!-- 6. Featured Collection Editorial Banner -->
		<?php if ( (bool) get_theme_mod( 'nl_show_collection', true ) ) : ?>
			<?php
			$nl_coll_custom = (string) get_theme_mod( 'nl_featured_collection_image', '' );
			$nl_coll_img    = '' !== $nl_coll_custom ? $nl_coll_custom : $nl_img_uri . 'wellness-morning-ritual.jpg';
			?>
			<section class="nl-section nl-section--white">
				<div class="nl-container">
					<div class="nl-editorial-banner" data-nl-reveal="zoom">
						<div class="nl-editorial-banner__content" data-nl-reveal="left">
							<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Featured Collection', 'neolife-ayurveda' ); ?></span>
							<h2 class="nl-editorial-banner__title"><?php esc_html_e( 'Classical Botanical Oils & Daily Infusions', 'neolife-ayurveda' ); ?></h2>
							<p class="nl-editorial-banner__text">
								<?php esc_html_e( 'Thoughtfully prepared essentials rooted in coastal Karnataka traditions, presented in protective packaging for modern Indian households.', 'neolife-ayurveda' ); ?>
							</p>
							<div class="nl-editorial-banner__actions">
								<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-btn nl-btn--gold nl-btn--sheen"><?php esc_html_e( 'Explore Collection', 'neolife-ayurveda' ); ?></a>
								<a href="<?php echo esc_url( home_url( '/our-brand/' ) ); ?>" class="nl-btn nl-btn--outline-light"><?php esc_html_e( 'Our Philosophy', 'neolife-ayurveda' ); ?></a>
							</div>
						</div>
						<div class="nl-editorial-banner__media" data-nl-reveal="right">
							<img src="<?php echo esc_url( $nl_coll_img ); ?>" alt="<?php esc_attr_e( 'Morning Ayurvedic herbal tea and turmeric wellness ritual', 'neolife-ayurveda' ); ?>" width="1024" height="576" loading="lazy">
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- 7. New Arrivals (Live WooCommerce Recent Products) -->
		<?php if ( (bool) get_theme_mod( 'nl_show_new_arrivals', true ) && $nl_wc_active && function_exists( 'neolife_render_shortcode_safe' ) ) : ?>
			<?php
			$nl_new_sc   = (string) get_theme_mod( 'nl_wc_new_arrivals_shortcode', '[recent_products limit="4" columns="4"]' );
			$nl_new_html = neolife_render_shortcode_safe( $nl_new_sc );
			?>
			<?php if ( false !== strpos( $nl_new_html, 'li class="product' ) ) : ?>
				<section id="new-arrivals" class="nl-section nl-section--ivory nl-hp-products" data-nl-reveal="down">
					<div class="nl-container">
						<div class="nl-section-header">
							<div>
								<span class="nl-eyebrow"><?php esc_html_e( 'Fresh Additions', 'neolife-ayurveda' ); ?></span>
								<h2 class="nl-section-title"><?php esc_html_e( 'New Arrivals', 'neolife-ayurveda' ); ?></h2>
							</div>
							<a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $nl_shop_url ) ); ?>" class="nl-btn nl-btn--outline">
								<?php esc_html_e( 'Shop Latest', 'neolife-ayurveda' ); ?>
							</a>
						</div>
						<?php
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by native WooCommerce shortcode.
						echo $nl_new_html;
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php endif; ?>

		<!-- 8. Brand Story & Coastal Karnataka Centers -->
		<?php if ( (bool) get_theme_mod( 'nl_show_brand_story', true ) ) : ?>
			<?php
			$nl_custom_story = (string) get_theme_mod( 'nl_story_image', '' );
			$nl_story_src    = '' !== $nl_custom_story ? $nl_custom_story : $nl_img_uri . 'brand-story.jpg';
			?>
			<section class="nl-section nl-section--white">
				<div class="nl-container nl-hp-story">
					<div class="nl-hp-story__media" data-nl-reveal="left">
						<img src="<?php echo esc_url( $nl_story_src ); ?>" alt="<?php esc_attr_e( 'NeoLife Wellness Center in Udupi and Brahmavara, Karnataka', 'neolife-ayurveda' ); ?>" width="720" height="540" loading="lazy">
					</div>

					<div class="nl-hp-story__content" data-nl-reveal="right">
						<span class="nl-eyebrow"><?php esc_html_e( 'Our Story', 'neolife-ayurveda' ); ?></span>
						<h2 class="nl-section-title"><?php esc_html_e( 'From Coastal Karnataka to Homes Across India', 'neolife-ayurveda' ); ?></h2>
						<p class="nl-hp-story__lead">
							<?php esc_html_e( 'NeoLives Mart brings the trusted service standards of Neolives Wellness Center Private Limited online. Every order is carefully checked, packed for safe transit, and backed by transparent policies and accessible customer support.', 'neolife-ayurveda' ); ?>
						</p>

						<div class="nl-hp-pillars">
							<div class="nl-hp-pillar">
								<strong><?php esc_html_e( 'Udupi Center', 'neolife-ayurveda' ); ?></strong>
								<span><?php esc_html_e( 'Brahmagiri, Ambalpadi, Karnataka', 'neolife-ayurveda' ); ?></span>
							</div>
							<div class="nl-hp-pillar">
								<strong><?php esc_html_e( 'Brahmavara Center', 'neolife-ayurveda' ); ?></strong>
								<span><?php esc_html_e( 'Varambally, Chanthar, Udupi', 'neolife-ayurveda' ); ?></span>
							</div>
							<div class="nl-hp-pillar">
								<strong><?php esc_html_e( 'Careful Dispatch', 'neolife-ayurveda' ); ?></strong>
								<span><?php esc_html_e( 'Protective glass & sealed packaging', 'neolife-ayurveda' ); ?></span>
							</div>
						</div>

						<?php if ( '' !== $nl_manufacturer || '' !== $nl_license ) : ?>
							<div class="nl-compliance-box">
								<?php if ( '' !== $nl_manufacturer ) : ?>
									<span><strong><?php esc_html_e( 'Marketed by:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $nl_manufacturer ); ?></span>
								<?php endif; ?>
								<?php if ( '' !== $nl_license ) : ?>
									<span><strong><?php esc_html_e( 'Licence / Reg:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $nl_license ); ?></span>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<div class="nl-hp-story__actions">
							<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="nl-btn nl-btn--primary">
								<?php esc_html_e( 'Read Our Story', 'neolife-ayurveda' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/order-tracking/' ) ); ?>" class="nl-btn nl-btn--outline">
								<?php esc_html_e( 'Track an Order', 'neolife-ayurveda' ); ?>
							</a>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- 8b. Ayurvedic Wellness Sanctuary Gallery -->
		<section class="nl-section nl-section--ivory nl-wellness-gallery" aria-label="<?php esc_attr_e( 'Wellness gallery', 'neolife-ayurveda' ); ?>">
			<div class="nl-container">
				<div class="nl-section-header">
					<div data-nl-reveal="left">
						<span class="nl-eyebrow"><?php esc_html_e( 'Sanctuary & Craft', 'neolife-ayurveda' ); ?></span>
						<h2 class="nl-section-title"><?php esc_html_e( 'Inside the Ayurvedic Ritual', 'neolife-ayurveda' ); ?></h2>
					</div>
					<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>" class="nl-btn nl-btn--outline nl-btn--sm" data-nl-reveal="right">
						<?php esc_html_e( 'Explore Centers', 'neolife-ayurveda' ); ?>
					</a>
				</div>

				<div class="nl-gallery-bento" data-nl-stagger="zoom">
					<figure class="nl-gallery-tile nl-gallery-tile--wide">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-garden.jpg' ); ?>" alt="<?php esc_attr_e( 'Coastal Karnataka Ayurvedic courtyard garden at golden hour', 'neolife-ayurveda' ); ?>" width="1200" height="675" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Herbal Courtyard', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Coastal Karnataka · Golden Hour Sanctuary', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>

					<figure class="nl-gallery-tile">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-abhyanga.jpg' ); ?>" alt="<?php esc_attr_e( 'Warm brass bowl prepared for Abhyanga herbal oil therapy', 'neolife-ayurveda' ); ?>" width="800" height="600" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Abhyanga Oil Ritual', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Slow-warmed classical oils & jasmine', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>

					<figure class="nl-gallery-tile">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-herbs-mortar.jpg' ); ?>" alt="<?php esc_attr_e( 'Brass mortar with ashwagandha roots, amla, cardamom, and cinnamon', 'neolife-ayurveda' ); ?>" width="800" height="600" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Whole Botanicals', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Amla, ashwagandha, cardamom & rose', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>

					<figure class="nl-gallery-tile">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-consultation.jpg' ); ?>" alt="<?php esc_attr_e( 'NeoLife Wellness Center consultation lounge with teak apothecary shelves', 'neolife-ayurveda' ); ?>" width="800" height="600" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Consultation Lounge', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Quiet teak apothecary & practitioner care', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>

					<figure class="nl-gallery-tile">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-skincare.jpg' ); ?>" alt="<?php esc_attr_e( 'Sandalwood paste, saffron strands, rose petals, and amber glass dropper', 'neolife-ayurveda' ); ?>" width="800" height="600" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Saffron & Sandalwood', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Traditional evening skin care rituals', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>

					<figure class="nl-gallery-tile nl-gallery-tile--wide">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-morning-ritual.jpg' ); ?>" alt="<?php esc_attr_e( 'Morning herbal infusion ritual overlooking tropical greenery', 'neolife-ayurveda' ); ?>" width="1200" height="675" loading="lazy">
						<figcaption class="nl-gallery-tile__scrim">
							<strong><?php esc_html_e( 'Morning Dinacharya', 'neolife-ayurveda' ); ?></strong>
							<span><?php esc_html_e( 'Fresh tulsi, turmeric & warm herbal infusions', 'neolife-ayurveda' ); ?></span>
						</figcaption>
					</figure>
				</div>
			</div>
		</section>

		<!-- 8c. Daily Ritual Guide (Morning · Midday · Evening) -->
		<section class="nl-section nl-section--white" aria-label="<?php esc_attr_e( 'Daily Ayurvedic ritual guide', 'neolife-ayurveda' ); ?>">
			<div class="nl-container">
				<div class="nl-section-header nl-section-header--center" data-nl-reveal="down">
					<span class="nl-eyebrow"><?php esc_html_e( 'Dinacharya Guide', 'neolife-ayurveda' ); ?></span>
					<h2 class="nl-section-title"><?php esc_html_e( 'From Sunrise to Restful Evening', 'neolife-ayurveda' ); ?></h2>
					<p class="nl-section-lead">
						<?php esc_html_e( 'Three calm, approachable daily rituals inspired by traditional coastal Karnataka routines.', 'neolife-ayurveda' ); ?>
					</p>
				</div>

				<div class="nl-rituals-grid">
					<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-ritual-card" data-nl-reveal="left">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-morning-ritual.jpg' ); ?>" alt="<?php esc_attr_e( 'Morning warm herbal infusion ritual', 'neolife-ayurveda' ); ?>" width="720" height="900" loading="lazy">
						<div class="nl-ritual-card__scrim">
							<span class="nl-ritual-card__index"><?php esc_html_e( 'I. Morning · 6:30 AM', 'neolife-ayurveda' ); ?></span>
							<h3 class="nl-ritual-card__title"><?php esc_html_e( 'Awaken & Warm', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-ritual-card__desc"><?php esc_html_e( 'Begin gently with warm hydration, fresh tulsi infusions, and steady breath.', 'neolife-ayurveda' ); ?></p>
							<span class="nl-ritual-card__cta"><?php esc_html_e( 'Explore Morning Care →', 'neolife-ayurveda' ); ?></span>
						</div>
					</a>

					<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-ritual-card" data-nl-reveal="down">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-herbs-mortar.jpg' ); ?>" alt="<?php esc_attr_e( 'Whole Ayurvedic botanicals around brass mortar', 'neolife-ayurveda' ); ?>" width="720" height="900" loading="lazy">
						<div class="nl-ritual-card__scrim">
							<span class="nl-ritual-card__index"><?php esc_html_e( 'II. Midday · 1:00 PM', 'neolife-ayurveda' ); ?></span>
							<h3 class="nl-ritual-card__title"><?php esc_html_e( 'Nourish & Balance', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-ritual-card__desc"><?php esc_html_e( 'Support steady daily vitality with seasonal spices, whole herbs, and mindful meals.', 'neolife-ayurveda' ); ?></p>
							<span class="nl-ritual-card__cta"><?php esc_html_e( 'Explore Botanicals →', 'neolife-ayurveda' ); ?></span>
						</div>
					</a>

					<a href="<?php echo esc_url( $nl_shop_url ); ?>" class="nl-ritual-card" data-nl-reveal="right">
						<img src="<?php echo esc_url( $nl_img_uri . 'wellness-abhyanga.jpg' ); ?>" alt="<?php esc_attr_e( 'Warm brass oil bowl for evening Abhyanga ritual', 'neolife-ayurveda' ); ?>" width="720" height="900" loading="lazy">
						<div class="nl-ritual-card__scrim">
							<span class="nl-ritual-card__index"><?php esc_html_e( 'III. Evening · 8:30 PM', 'neolife-ayurveda' ); ?></span>
							<h3 class="nl-ritual-card__title"><?php esc_html_e( 'Unwind & Restore', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-ritual-card__desc"><?php esc_html_e( 'Slow down with warm botanical oil care, soothing aromatics, and unhurried rest.', 'neolife-ayurveda' ); ?></p>
							<span class="nl-ritual-card__cta"><?php esc_html_e( 'Explore Evening Care →', 'neolife-ayurveda' ); ?></span>
						</div>
					</a>
				</div>
			</div>
		</section>

		<!-- 9. Why Choose NeoLives Mart? -->
		<?php if ( (bool) get_theme_mod( 'nl_show_why_choose', true ) ) : ?>
			<section class="nl-hp-trust-band" aria-label="<?php esc_attr_e( 'Why choose NeoLives Mart', 'neolife-ayurveda' ); ?>">
				<div class="nl-container">
					<div class="nl-section-header nl-section-header--center" data-nl-reveal="flip">
						<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Our Promise', 'neolife-ayurveda' ); ?></span>
						<h2 class="nl-section-title nl-section-title--light"><?php esc_html_e( 'Why Choose NeoLives Mart?', 'neolife-ayurveda' ); ?></h2>
					</div>

					<div class="nl-hp-trust__cards" data-nl-stagger="alternate">
						<div class="nl-hp-trust-card">
							<span class="nl-hp-trust-card__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
							</span>
							<h3 class="nl-hp-trust-card__title"><?php esc_html_e( 'Transparent Product Details', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-hp-trust-card__text"><?php esc_html_e( 'Clear ingredient, usage, and packaging information published directly from our verified catalog.', 'neolife-ayurveda' ); ?></p>
						</div>

						<div class="nl-hp-trust-card">
							<span class="nl-hp-trust-card__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
							</span>
							<h3 class="nl-hp-trust-card__title"><?php esc_html_e( 'Trusted Indian Payments', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-hp-trust-card__text"><?php esc_html_e( 'Encrypted checkout with official payment gateways supporting UPI, cards, net banking, and COD.', 'neolife-ayurveda' ); ?></p>
						</div>

						<div class="nl-hp-trust-card">
							<span class="nl-hp-trust-card__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="3" width="15" height="13"></rect><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon><circle cx="5.5" cy="18.5" r="2.5"></circle><circle cx="18.5" cy="18.5" r="2.5"></circle></svg>
							</span>
							<h3 class="nl-hp-trust-card__title"><?php esc_html_e( 'Tracked Pan-India Shipping', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-hp-trust-card__text"><?php esc_html_e( 'Dedicated logistics partner integration for reliable dispatch notifications and shipment tracking.', 'neolife-ayurveda' ); ?></p>
						</div>

						<div class="nl-hp-trust-card">
							<span class="nl-hp-trust-card__icon" aria-hidden="true">
								<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
							</span>
							<h3 class="nl-hp-trust-card__title"><?php esc_html_e( 'Clear Policies & Support', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-hp-trust-card__text"><?php esc_html_e( 'Dedicated Legal & Policies Centre with return, cancellation, safety, and grievance redressal pages.', 'neolife-ayurveda' ); ?></p>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- 10. Special Offers (Live WooCommerce Sale Items) -->
		<?php if ( (bool) get_theme_mod( 'nl_show_offers', true ) && $nl_wc_active && function_exists( 'neolife_render_shortcode_safe' ) ) : ?>
			<?php $nl_sale_html = neolife_render_shortcode_safe( '[sale_products limit="4" columns="4"]' ); ?>
			<?php if ( false !== strpos( $nl_sale_html, 'li class="product' ) ) : ?>
				<section id="special-offers" class="nl-section nl-section--ivory nl-hp-products" data-nl-reveal="right">
					<div class="nl-container">
						<div class="nl-section-header">
							<div>
								<span class="nl-eyebrow"><?php esc_html_e( 'Limited Time', 'neolife-ayurveda' ); ?></span>
								<h2 class="nl-section-title"><?php esc_html_e( 'Special Offers', 'neolife-ayurveda' ); ?></h2>
							</div>
							<a href="<?php echo esc_url( add_query_arg( 'on_sale', '1', $nl_shop_url ) ); ?>" class="nl-btn nl-btn--gold">
								<?php esc_html_e( 'View All Offers', 'neolife-ayurveda' ); ?>
							</a>
						</div>
						<?php
						// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered by native WooCommerce shortcode.
						echo $nl_sale_html;
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php endif; ?>

		<!-- 11. Customer Reviews (100% Live Google Reviews + Approved WooCommerce Reviews + Write a Review) -->
		<?php if ( (bool) get_theme_mod( 'nl_show_reviews', true ) ) : ?>
			<?php
			$nl_google_data = function_exists( 'neolife_get_google_reviews' )
				? neolife_get_google_reviews( false )
				: [
					'configured'      => false,
					'displayName'     => '',
					'rating'          => 0.0,
					'userRatingCount' => 0,
					'googleMapsUri'   => '',
					'writeReviewUri'  => '',
					'reviews'         => [],
					'error'           => '',
				];
			$nl_google_reviews = is_array( $nl_google_data['reviews'] ) ? $nl_google_data['reviews'] : [];
			$nl_write_g_url    = (string) ( $nl_google_data['writeReviewUri'] ?? '' );

			$nl_reviews = [];
			if ( $nl_wc_active ) {
				$nl_reviews = get_comments(
					[
						'post_type' => 'product',
						'status'    => 'approve',
						'type'      => 'review',
						'number'    => 6,
					]
				);
			}

			$nl_store_products = [];
			if ( $nl_wc_active ) {
				$nl_store_products = wc_get_products(
					[
						'status' => 'publish',
						'limit'  => 50,
						'orderby' => 'title',
						'order'  => 'ASC',
					]
				);
			}

			$nl_has_google = ! empty( $nl_google_reviews );
			$nl_has_wc     = ! empty( $nl_reviews );
			?>
			<section id="customer-reviews" class="nl-section nl-section--white">
				<div class="nl-container">
					<div class="nl-section-header nl-reviews-header" data-nl-reveal="left">
						<div>
							<span class="nl-eyebrow"><?php esc_html_e( 'Verified Customer Feedback', 'neolife-ayurveda' ); ?></span>
							<h2 class="nl-section-title"><?php esc_html_e( 'Google & Store Reviews', 'neolife-ayurveda' ); ?></h2>
							<?php if ( ! empty( $nl_google_data['userRatingCount'] ) && (float) $nl_google_data['rating'] > 0 ) : ?>
								<div class="nl-google-summary">
									<span class="nl-google-badge" aria-label="<?php esc_attr_e( 'Google rating summary', 'neolife-ayurveda' ); ?>">
										<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5c-.3 1.5-1.1 2.7-2.4 3.6v3h3.9c2.3-2.1 3.5-5.2 3.5-8.7z"/><path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.2 0-5.8-2.1-6.8-5H1.2v3.1C3.2 21.4 7.3 24 12 24z"/><path fill="#FBBC05" d="M5.2 14.3c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3V6.6H1.2C.4 8.2 0 10.1 0 12s.4 3.8 1.2 5.4l4-3.1z"/><path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C18 1.2 15.2 0 12 0 7.3 0 3.2 2.6 1.2 6.6l4 3.1c1-2.9 3.6-4.9 6.8-4.9z"/></svg>
										<strong><?php echo esc_html( number_format_i18n( (float) $nl_google_data['rating'], 1 ) ); ?></strong>
										<span class="nl-stars" aria-hidden="true"><?php echo esc_html( str_repeat( '★', (int) round( (float) $nl_google_data['rating'] ) ) ); ?></span>
										<span class="nl-google-summary__count">
											<?php
											printf(
												/* translators: %d: review count */
												esc_html( _n( '(%d Google review)', '(%d Google reviews)', (int) $nl_google_data['userRatingCount'], 'neolife-ayurveda' ) ),
												(int) $nl_google_data['userRatingCount']
											);
											?>
										</span>
									</span>
								</div>
							<?php endif; ?>
						</div>

						<div class="nl-reviews-header__actions" data-nl-reveal="right">
							<?php if ( '' !== $nl_write_g_url ) : ?>
								<a href="<?php echo esc_url( $nl_write_g_url ); ?>" target="_blank" rel="noopener noreferrer" class="nl-btn nl-btn--outline">
									<?php esc_html_e( 'Review on Google ↗', 'neolife-ayurveda' ); ?>
								</a>
							<?php endif; ?>
							<a href="#write-review" class="nl-btn nl-btn--primary">
								<?php esc_html_e( 'Write a Review', 'neolife-ayurveda' ); ?>
							</a>
						</div>
					</div>

					<?php if ( $nl_has_google && $nl_has_wc ) : ?>
						<div class="nl-review-filters" role="tablist" aria-label="<?php esc_attr_e( 'Filter reviews by source', 'neolife-ayurveda' ); ?>" data-nl-review-filters>
							<button type="button" class="nl-review-filter is-active" data-nl-filter="all" role="tab" aria-selected="true"><?php esc_html_e( 'All Verified', 'neolife-ayurveda' ); ?></button>
							<button type="button" class="nl-review-filter" data-nl-filter="google" role="tab" aria-selected="false"><?php esc_html_e( 'Google Reviews', 'neolife-ayurveda' ); ?></button>
							<button type="button" class="nl-review-filter" data-nl-filter="store" role="tab" aria-selected="false"><?php esc_html_e( 'Store Reviews', 'neolife-ayurveda' ); ?></button>
						</div>
					<?php endif; ?>

					<?php if ( $nl_has_google || $nl_has_wc ) : ?>
						<div class="nl-hp-quotes" data-nl-stagger="alternate" data-nl-review-grid>
							<?php foreach ( $nl_google_reviews as $nl_g_rev ) : ?>
								<blockquote class="nl-hp-quote nl-hp-quote--google" data-nl-review-source="google">
									<div>
										<div class="nl-quote-top">
											<div class="nl-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'neolife-ayurveda' ), (int) $nl_g_rev['rating'] ) ); ?>">
												<?php echo esc_html( str_repeat( '★', (int) $nl_g_rev['rating'] ) . str_repeat( '☆', max( 0, 5 - (int) $nl_g_rev['rating'] ) ) ); ?>
											</div>
											<span class="nl-source-tag nl-source-tag--google"><?php esc_html_e( 'Google', 'neolife-ayurveda' ); ?></span>
										</div>
										<p>“<?php echo esc_html( wp_trim_words( (string) $nl_g_rev['text'], 40 ) ); ?>”</p>
									</div>
									<footer class="nl-quote-footer">
										<?php if ( ! empty( $nl_g_rev['photoUri'] ) ) : ?>
											<img src="<?php echo esc_url( (string) $nl_g_rev['photoUri'] ); ?>" alt="" class="nl-quote-avatar" width="32" height="32" loading="lazy" referrerpolicy="no-referrer">
										<?php endif; ?>
										<div>
											<strong><?php echo esc_html( (string) $nl_g_rev['author'] ); ?></strong>
											<?php if ( ! empty( $nl_g_rev['relativeTime'] ) ) : ?>
												<span class="nl-quote-meta">· <?php echo esc_html( (string) $nl_g_rev['relativeTime'] ); ?></span>
											<?php endif; ?>
											<?php if ( ! empty( $nl_g_rev['googleUri'] ) ) : ?>
												<a href="<?php echo esc_url( (string) $nl_g_rev['googleUri'] ); ?>" target="_blank" rel="noopener noreferrer" class="nl-quote-link"><?php esc_html_e( 'View on Google', 'neolife-ayurveda' ); ?></a>
											<?php endif; ?>
										</div>
									</footer>
								</blockquote>
							<?php endforeach; ?>

							<?php foreach ( $nl_reviews as $nl_review ) : ?>
								<?php
								$nl_rating     = (int) get_comment_meta( $nl_review->comment_ID, 'rating', true );
								$nl_city       = trim( (string) get_comment_meta( $nl_review->comment_ID, 'neolife_reviewer_city', true ) );
								$nl_prod_id    = (int) $nl_review->comment_post_ID;
								$nl_prod_title = get_the_title( $nl_prod_id );
								$nl_prod_link  = get_permalink( $nl_prod_id );
								?>
								<blockquote class="nl-hp-quote" data-nl-review-source="store">
									<div>
										<div class="nl-quote-top">
											<?php if ( $nl_rating > 0 ) : ?>
												<div class="nl-stars" aria-label="<?php echo esc_attr( sprintf( __( '%d out of 5 stars', 'neolife-ayurveda' ), $nl_rating ) ); ?>">
													<?php echo esc_html( str_repeat( '★', min( 5, $nl_rating ) ) . str_repeat( '☆', max( 0, 5 - $nl_rating ) ) ); ?>
												</div>
											<?php endif; ?>
											<span class="nl-source-tag"><?php esc_html_e( 'Verified Store', 'neolife-ayurveda' ); ?></span>
										</div>
										<p>“<?php echo esc_html( wp_trim_words( wp_strip_all_tags( $nl_review->comment_content ), 38 ) ); ?>”</p>
									</div>
									<footer>
										<strong><?php echo esc_html( $nl_review->comment_author ); ?></strong>
										<?php if ( '' !== $nl_city ) : ?>
											· <?php echo esc_html( $nl_city ); ?>
										<?php endif; ?>
										<?php if ( $nl_prod_title && $nl_prod_link ) : ?>
											· <a href="<?php echo esc_url( $nl_prod_link ); ?>"><?php echo esc_html( $nl_prod_title ); ?></a>
										<?php endif; ?>
									</footer>
								</blockquote>
							<?php endforeach; ?>
						</div>
					<?php else : ?>
						<div class="nl-empty-state">
							<p><?php esc_html_e( 'No customer reviews published yet. We never display sample or fabricated reviews—only genuine Google Reviews (Settings → NeoLives Google Reviews) and approved WooCommerce customer reviews appear here.', 'neolife-ayurveda' ); ?></p>
						</div>
					<?php endif; ?>

					<!-- Write a Review Panel (Google + Live Store Review Form) -->
					<div id="write-review" class="nl-write-review" data-nl-reveal="up">
						<div class="nl-write-review__google">
							<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Share Your Experience', 'neolife-ayurveda' ); ?></span>
							<h3 class="nl-write-review__title"><?php esc_html_e( 'Write a Review', 'neolife-ayurveda' ); ?></h3>
							<p class="nl-write-review__text">
								<?php esc_html_e( 'Had a great experience with NeoLives Mart or our wellness centers in Udupi & Brahmavara? Your genuine review helps families across India choose authentic Ayurvedic care.', 'neolife-ayurveda' ); ?>
							</p>
							<?php if ( '' !== $nl_write_g_url ) : ?>
								<a href="<?php echo esc_url( $nl_write_g_url ); ?>" target="_blank" rel="noopener noreferrer" class="nl-btn nl-btn--gold nl-btn--sheen">
									<?php esc_html_e( 'Write a Review on Google ↗', 'neolife-ayurveda' ); ?>
								</a>
							<?php else : ?>
								<p class="nl-write-review__hint">
									<?php esc_html_e( 'Site admins: add your Google Place ID under Settings → NeoLives Google Reviews to enable the direct Google review button.', 'neolife-ayurveda' ); ?>
								</p>
							<?php endif; ?>
							<?php if ( ! empty( $nl_google_data['googleMapsUri'] ) ) : ?>
								<a href="<?php echo esc_url( (string) $nl_google_data['googleMapsUri'] ); ?>" target="_blank" rel="noopener noreferrer" class="nl-write-review__maplink">
									<?php esc_html_e( 'See all reviews on Google Maps →', 'neolife-ayurveda' ); ?>
								</a>
							<?php endif; ?>
						</div>

						<div class="nl-write-review__form-wrap">
							<form class="nl-review-form" data-nl-review-form novalidate>
								<input type="text" name="nl_website" class="nl-honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">

								<div class="nl-review-form__rating">
									<span class="nl-review-form__label"><?php esc_html_e( 'Your Rating *', 'neolife-ayurveda' ); ?></span>
									<div class="nl-star-picker" role="radiogroup" aria-label="<?php esc_attr_e( 'Select star rating', 'neolife-ayurveda' ); ?>">
										<?php for ( $nl_s = 1; $nl_s <= 5; $nl_s++ ) : ?>
											<button
												type="button"
												class="nl-star-picker__btn<?php echo 5 === $nl_s ? ' is-filled' : ''; ?>"
												data-nl-star="<?php echo esc_attr( (string) $nl_s ); ?>"
												role="radio"
												aria-checked="<?php echo 5 === $nl_s ? 'true' : 'false'; ?>"
												aria-label="<?php echo esc_attr( sprintf( __( '%d star', 'neolife-ayurveda' ), $nl_s ) ); ?>"
											>★</button>
										<?php endfor; ?>
										<input type="hidden" name="rating" value="5">
									</div>
								</div>

								<div class="nl-review-form__row">
									<label>
										<span><?php esc_html_e( 'Your Name *', 'neolife-ayurveda' ); ?></span>
										<input type="text" name="author" required placeholder="<?php esc_attr_e( 'Full name', 'neolife-ayurveda' ); ?>">
									</label>
									<label>
										<span><?php esc_html_e( 'Email Address *', 'neolife-ayurveda' ); ?></span>
										<input type="email" name="email" required placeholder="<?php esc_attr_e( 'Not published publicly', 'neolife-ayurveda' ); ?>">
									</label>
								</div>

								<div class="nl-review-form__row">
									<label>
										<span><?php esc_html_e( 'City (Optional)', 'neolife-ayurveda' ); ?></span>
										<input type="text" name="city" placeholder="<?php esc_attr_e( 'e.g. Udupi, Bengaluru', 'neolife-ayurveda' ); ?>">
									</label>
									<?php if ( ! empty( $nl_store_products ) ) : ?>
										<label>
											<span><?php esc_html_e( 'Product Reviewed *', 'neolife-ayurveda' ); ?></span>
											<select name="product_id" required>
												<option value=""><?php esc_html_e( 'Select a WooCommerce product…', 'neolife-ayurveda' ); ?></option>
												<?php foreach ( $nl_store_products as $nl_opt_prod ) : ?>
													<?php if ( $nl_opt_prod instanceof WC_Product ) : ?>
														<option value="<?php echo esc_attr( (string) $nl_opt_prod->get_id() ); ?>">
															<?php echo esc_html( $nl_opt_prod->get_name() ); ?>
														</option>
													<?php endif; ?>
												<?php endforeach; ?>
											</select>
										</label>
									<?php else : ?>
										<input type="hidden" name="product_id" value="0">
									<?php endif; ?>
								</div>

								<label class="nl-review-form__full">
									<span><?php esc_html_e( 'Your Review *', 'neolife-ayurveda' ); ?></span>
									<textarea name="comment" rows="3" required minlength="15" placeholder="<?php esc_attr_e( 'Share what you ordered and how your experience was (minimum 15 characters)…', 'neolife-ayurveda' ); ?>"></textarea>
								</label>

								<div class="nl-review-form__footer">
									<button type="submit" class="nl-btn nl-btn--primary">
										<?php esc_html_e( 'Submit Review', 'neolife-ayurveda' ); ?>
									</button>
									<span class="nl-review-form__note"><?php esc_html_e( 'Published after quick moderation check.', 'neolife-ayurveda' ); ?></span>
								</div>

								<p class="nl-review-form__status" data-nl-review-status role="status" aria-live="polite"></p>
							</form>
						</div>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<!-- 12 & 13. Wellness Journal & Newsletter -->
		<?php if ( (bool) get_theme_mod( 'nl_show_journal', true ) || (bool) get_theme_mod( 'nl_show_newsletter', true ) ) : ?>
			<section class="nl-section nl-section--ivory">
				<div class="nl-container nl-hp-editorial">
					<?php if ( (bool) get_theme_mod( 'nl_show_journal', true ) ) : ?>
						<div class="nl-hp-editorial__posts" data-nl-reveal="left">
							<div class="nl-section-header">
								<div>
									<span class="nl-eyebrow"><?php esc_html_e( 'Wellness Journal', 'neolife-ayurveda' ); ?></span>
									<h2 class="nl-section-title"><?php esc_html_e( 'Seasonal Reading & Guides', 'neolife-ayurveda' ); ?></h2>
								</div>
							</div>

							<?php
							$nl_posts = new WP_Query(
								[
									'post_type'      => 'post',
									'posts_per_page' => 2,
									'post_status'    => 'publish',
								]
							);
							if ( $nl_posts->have_posts() ) :
								echo '<div class="nl-grid nl-grid--2">';
								while ( $nl_posts->have_posts() ) :
									$nl_posts->the_post();
									?>
									<article <?php post_class( 'nl-card' ); ?>>
										<?php if ( has_post_thumbnail() ) : ?>
											<a href="<?php the_permalink(); ?>" class="nl-card__media">
												<?php the_post_thumbnail( 'neolife-card', [ 'loading' => 'lazy' ] ); ?>
											</a>
										<?php endif; ?>
										<div class="nl-card__body">
											<div class="nl-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
											<h3 class="nl-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
											<div class="nl-card__excerpt"><?php the_excerpt(); ?></div>
										</div>
									</article>
									<?php
								endwhile;
								echo '</div>';
								wp_reset_postdata();
							else :
								?>
								<div class="nl-empty-state">
									<p><?php esc_html_e( 'Publish articles under Posts → Add New to share Ayurvedic wellness reading with shoppers.', 'neolife-ayurveda' ); ?></p>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php if ( (bool) get_theme_mod( 'nl_show_newsletter', true ) ) : ?>
						<div class="nl-hp-editorial__cta" data-nl-reveal="right">
							<span class="nl-eyebrow nl-eyebrow--gold"><?php esc_html_e( 'Stay Connected', 'neolife-ayurveda' ); ?></span>
							<h3><?php esc_html_e( 'Newsletter & Exclusive Updates', 'neolife-ayurveda' ); ?></h3>
							<p>
								<?php esc_html_e( 'Receive seasonal wellness guides, restock announcements, and NeoLives Mart updates directly in your inbox.', 'neolife-ayurveda' ); ?>
							</p>
							<?php
							$nl_news_sc   = (string) get_theme_mod( 'nl_newsletter_shortcode', '' );
							$nl_news_html = ( '' !== trim( $nl_news_sc ) && function_exists( 'neolife_render_shortcode_safe' ) )
								? neolife_render_shortcode_safe( $nl_news_sc )
								: '';
							if ( '' !== trim( $nl_news_html ) ) {
								// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Output from configured active plugin shortcode.
								echo $nl_news_html;
							} else {
								?>
								<a href="<?php echo esc_url( $nl_wc_active ? wc_get_page_permalink( 'myaccount' ) : home_url( '/contact-us/' ) ); ?>" class="nl-btn nl-btn--gold" style="width:100%;">
									<?php esc_html_e( 'Create Customer Account', 'neolife-ayurveda' ); ?>
								</a>
							<?php } ?>
						</div>
					<?php endif; ?>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>
</main>

<?php
get_footer();
