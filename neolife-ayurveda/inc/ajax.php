<?php
/**
 * Enterprise AJAX Endpoints — Predictive Product Search & Quick View
 *
 * Strictly queries live WooCommerce catalog data with nonce verification,
 * input sanitization, and full output escaping. Never returns hardcoded products.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Predictive AJAX Live Search querying WooCommerce products by title, SKU,
 * category name, and product tags.
 */
function neolife_ajax_live_search(): void {
	check_ajax_referer( 'neolife_storefront_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_success(
			[
				'items'    => [],
				'total'    => 0,
				'view_all' => home_url( '/' ),
			]
		);
	}

	$raw_query = isset( $_GET['q'] ) ? wp_unslash( (string) $_GET['q'] ) : '';
	$query     = trim( sanitize_text_field( $raw_query ) );

	$q_len = function_exists( 'mb_strlen' ) ? mb_strlen( $query ) : strlen( $query );
	if ( $q_len < 2 ) {
		wp_send_json_success(
			[
				'items'    => [],
				'total'    => 0,
				'view_all' => wc_get_page_permalink( 'shop' ),
			]
		);
	}

	$product_ids = [];

	// 1. Standard title / description / keyword search.
	$kw_query = new WP_Query(
		[
			'post_type'              => 'product',
			'post_status'            => 'publish',
			'posts_per_page'         => 6,
			's'                      => $query,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_meta_cache' => false,
			'update_post_term_cache' => false,
		]
	);
	if ( ! empty( $kw_query->posts ) ) {
		foreach ( $kw_query->posts as $pid ) {
			$product_ids[] = (int) $pid;
		}
	}

	// 2. SKU match search.
	$sku_query = new WP_Query(
		[
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 4,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_query'     => [
				[
					'key'     => '_sku',
					'value'   => $query,
					'compare' => 'LIKE',
				],
			],
		]
	);
	if ( ! empty( $sku_query->posts ) ) {
		foreach ( $sku_query->posts as $pid ) {
			$product_ids[] = (int) $pid;
		}
	}

	// 3. Category / Tag taxonomy match.
	$matching_cats = get_terms(
		[
			'taxonomy'   => [ 'product_cat', 'product_tag' ],
			'name__like' => $query,
			'hide_empty' => true,
			'fields'     => 'ids',
			'number'     => 6,
		]
	);
	if ( ! is_wp_error( $matching_cats ) && ! empty( $matching_cats ) ) {
		$tax_query = new WP_Query(
			[
				'post_type'      => 'product',
				'post_status'    => 'publish',
				'posts_per_page' => 4,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'tax_query'      => [
					'relation' => 'OR',
					[
						'taxonomy' => 'product_cat',
						'field'    => 'term_id',
						'terms'    => array_map( 'absint', $matching_cats ),
					],
					[
						'taxonomy' => 'product_tag',
						'field'    => 'term_id',
						'terms'    => array_map( 'absint', $matching_cats ),
					],
				],
			]
		);
		if ( ! empty( $tax_query->posts ) ) {
			foreach ( $tax_query->posts as $pid ) {
				$product_ids[] = (int) $pid;
			}
		}
	}

	$unique_ids = array_slice( array_values( array_unique( $product_ids ) ), 0, 6 );
	$items      = [];

	foreach ( $unique_ids as $product_id ) {
		$product = wc_get_product( $product_id );
		if ( ! $product instanceof WC_Product ) {
			continue;
		}

		$img_id    = $product->get_image_id();
		$img_url   = function_exists( 'neolife_resolve_product_image_url' )
			? neolife_resolve_product_image_url( $product, 'thumbnail' )
			: ( $img_id ? (string) wp_get_attachment_image_url( $img_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' ) );
		$terms     = wp_get_post_terms( $product_id, 'product_cat', [ 'fields' => 'names' ] );
		$cat_label = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? (string) $terms[0] : '';

		$items[] = [
			'id'         => $product_id,
			'title'      => wp_strip_all_tags( $product->get_name() ),
			'url'        => esc_url_raw( get_permalink( $product_id ) ),
			'image'      => esc_url_raw( $img_url ),
			'price_html' => wp_kses_post( $product->get_price_html() ),
			'category'   => sanitize_text_field( $cat_label ),
			'in_stock'   => $product->is_in_stock(),
			'stock_text' => $product->is_in_stock()
				? __( 'In stock', 'neolife-ayurveda' )
				: __( 'Out of stock', 'neolife-ayurveda' ),
		];
	}

	$view_all_url = add_query_arg(
		[
			's'         => $query,
			'post_type' => 'product',
		],
		home_url( '/' )
	);

	wp_send_json_success(
		[
			'items'    => $items,
			'total'    => count( $items ),
			'view_all' => esc_url_raw( $view_all_url ),
		]
	);
}
add_action( 'wp_ajax_neolife_live_search', 'neolife_ajax_live_search' );
add_action( 'wp_ajax_nopriv_neolife_live_search', 'neolife_ajax_live_search' );

/**
 * Product Quick View Modal Endpoint returning live WooCommerce product markup.
 */
function neolife_ajax_quick_view(): void {
	check_ajax_referer( 'neolife_storefront_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( [ 'message' => __( 'WooCommerce is required.', 'neolife-ayurveda' ) ], 400 );
	}

	$product_id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0;
	if ( $product_id <= 0 ) {
		wp_send_json_error( [ 'message' => __( 'Invalid product ID.', 'neolife-ayurveda' ) ], 400 );
	}

	$product = wc_get_product( $product_id );
	if ( ! $product instanceof WC_Product || 'publish' !== get_post_status( $product_id ) ) {
		wp_send_json_error( [ 'message' => __( 'Product not found.', 'neolife-ayurveda' ) ], 404 );
	}

	$img_id      = $product->get_image_id();
	$img_url     = function_exists( 'neolife_resolve_product_image_url' )
		? neolife_resolve_product_image_url( $product, 'woocommerce_single' )
		: ( $img_id ? (string) wp_get_attachment_image_url( $img_id, 'woocommerce_single' ) : wc_placeholder_img_src( 'woocommerce_single' ) );
	$permalink   = (string) get_permalink( $product_id );
	$cat_names   = wc_get_product_category_list( $product_id, ', ' );
	$rating_avg  = (float) $product->get_average_rating();
	$review_cnt  = (int) $product->get_review_count();
	$short_desc  = $product->get_short_description();
	$sku         = $product->get_sku();
	$is_simple   = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	$cta_url     = $is_simple ? $product->add_to_cart_url() : $permalink;
	$cta_label   = $is_simple ? $product->add_to_cart_text() : __( 'Select Options / Details', 'neolife-ayurveda' );
	$cta_classes = $is_simple ? 'nl-btn nl-btn--primary ajax_add_to_cart add_to_cart_button' : 'nl-btn nl-btn--primary';

	ob_start();
	?>
	<div class="nl-qv-grid">
		<div class="nl-qv-media">
			<?php if ( $product->is_on_sale() ) : ?>
				<span class="nl-qv-badge"><?php esc_html_e( 'Sale', 'neolife-ayurveda' ); ?></span>
			<?php endif; ?>
			<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" loading="lazy">
		</div>

		<div class="nl-qv-details">
			<?php if ( $cat_names ) : ?>
				<div class="nl-qv-cats"><?php echo wp_kses_post( $cat_names ); ?></div>
			<?php endif; ?>

			<h2 class="nl-qv-title"><?php echo esc_html( $product->get_name() ); ?></h2>

			<?php if ( $review_cnt > 0 && $rating_avg > 0 ) : ?>
				<div class="nl-qv-rating">
					<span class="nl-stars" aria-hidden="true"><?php echo esc_html( str_repeat( '★', (int) round( $rating_avg ) ) . str_repeat( '☆', max( 0, 5 - (int) round( $rating_avg ) ) ) ); ?></span>
					<span>
						<?php
						printf(
							/* translators: 1: rating, 2: review count */
							esc_html__( '%1$s (%2$d reviews)', 'neolife-ayurveda' ),
							esc_html( number_format_i18n( $rating_avg, 1 ) ),
							$review_cnt
						);
						?>
					</span>
				</div>
			<?php endif; ?>

			<div class="nl-qv-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

			<div class="nl-qv-stock">
				<?php if ( $product->is_in_stock() ) : ?>
					<span class="nl-stock nl-stock--in"><?php esc_html_e( 'In stock', 'neolife-ayurveda' ); ?></span>
				<?php else : ?>
					<span class="nl-stock nl-stock--out"><?php esc_html_e( 'Out of stock', 'neolife-ayurveda' ); ?></span>
				<?php endif; ?>
				<?php if ( '' !== $sku ) : ?>
					<span class="nl-qv-sku"><?php echo esc_html( 'SKU: ' . $sku ); ?></span>
				<?php endif; ?>
			</div>

			<?php if ( '' !== trim( $short_desc ) ) : ?>
				<div class="nl-qv-excerpt"><?php echo wp_kses_post( wpautop( wp_trim_words( $short_desc, 42 ) ) ); ?></div>
			<?php endif; ?>

			<div class="nl-qv-actions">
				<div class="nl-cta-pair<?php echo $is_simple ? ' has-two-btns' : ''; ?>">
					<a
						href="<?php echo esc_url( $cta_url ); ?>"
						class="<?php echo esc_attr( $cta_classes ); ?>"
						data-quantity="1"
						data-product_id="<?php echo esc_attr( (string) $product_id ); ?>"
						data-product_sku="<?php echo esc_attr( $sku ); ?>"
					>
						<?php echo esc_html( $is_simple ? __( 'Add to Cart', 'neolife-ayurveda' ) : $cta_label ); ?>
					</a>
					<?php if ( $is_simple && function_exists( 'neolife_get_buy_now_url' ) ) : ?>
						<a
							href="<?php echo esc_url( neolife_get_buy_now_url( $product ) ); ?>"
							class="nl-btn nl-btn--gold nl-buy-now-link"
							rel="nofollow"
						>
							<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
						</a>
					<?php endif; ?>
				</div>
				<a href="<?php echo esc_url( $permalink ); ?>" class="nl-btn nl-btn--outline nl-qv-details-link">
					<?php esc_html_e( 'Full Product Details', 'neolife-ayurveda' ); ?>
				</a>
			</div>
		</div>
	</div>
	<?php
	$html = (string) ob_get_clean();

	wp_send_json_success( [ 'html' => $html ] );
}
add_action( 'wp_ajax_neolife_quick_view', 'neolife_ajax_quick_view' );
add_action( 'wp_ajax_nopriv_neolife_quick_view', 'neolife_ajax_quick_view' );
