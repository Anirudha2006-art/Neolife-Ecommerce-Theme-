<?php
/**
 * Enterprise WooCommerce Compatibility, Product Cards & PDP Enhancements
 *
 * Strictly uses official WooCommerce hooks & filters so Razorpay, PayU,
 * Shiprocket, Subscriptions, PDF Invoices, YITH/TI Wishlist, Rank Math,
 * and Yoast continue working without modification.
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

/**
 * Replace default WooCommerce content wrappers with NeoLives container.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function neolife_wc_wrapper_start(): void {
	echo '<main id="primary" class="nl-main nl-section--compact"><div class="nl-container">';
}
add_action( 'woocommerce_before_main_content', 'neolife_wc_wrapper_start', 10 );

function neolife_wc_wrapper_end(): void {
	echo '</div></main>';
}
add_action( 'woocommerce_after_main_content', 'neolife_wc_wrapper_end', 10 );

/**
 * Respect Customizer shop column count.
 */
function neolife_wc_loop_columns(): int {
	return (int) get_theme_mod( 'nl_shop_columns', 3 );
}
add_filter( 'loop_shop_columns', 'neolife_wc_loop_columns' );

/**
 * Display 12 products per archive page by default.
 */
function neolife_wc_products_per_page(): int {
	return 12;
}
add_filter( 'loop_shop_per_page', 'neolife_wc_products_per_page', 20 );

/**
 * Match related products grid to Customizer columns.
 *
 * @param array<string, mixed> $args Related products args.
 * @return array<string, mixed>
 */
function neolife_wc_related_products_args( array $args ): array {
	$cols                   = (int) get_theme_mod( 'nl_shop_columns', 3 );
	$args['posts_per_page'] = $cols;
	$args['columns']        = $cols;
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'neolife_wc_related_products_args', 20 );

/**
 * Disable default WooCommerce breadcrumbs ONLY when Rank Math or Yoast handles them.
 */
function neolife_wc_maybe_replace_breadcrumbs(): void {
	if ( function_exists( 'rank_math_the_breadcrumbs' ) || function_exists( 'yoast_breadcrumb' ) ) {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
	}
}
add_action( 'wp', 'neolife_wc_maybe_replace_breadcrumbs' );

/**
 * Map the 5 bundled Neolives medicine SKUs/names to their exact theme product photos.
 *
 * @return array<string, array{primary: string, hover: string}>
 */
function neolife_get_bundled_product_image_map(): array {
	return [
		'nl-0003'                    => [
			'primary' => 'neopainil-big.jpg',
			'hover'   => 'neopainil-big-brass.jpg',
		],
		'neopainil big'              => [
			'primary' => 'neopainil-big.jpg',
			'hover'   => 'neopainil-big-brass.jpg',
		],
		'nl-0188'                    => [
			'primary' => 'neopainil-small.jpg',
			'hover'   => 'neopainil-small-brass.jpg',
		],
		'neopainil small'            => [
			'primary' => 'neopainil-small.jpg',
			'hover'   => 'neopainil-small-brass.jpg',
		],
		'nl-0004'                    => [
			'primary' => 'madhuniwarana-kwatha.jpg',
			'hover'   => 'madhuniwarana-kwatha-brass.jpg',
		],
		'madhuniwarana kwatha'       => [
			'primary' => 'madhuniwarana-kwatha.jpg',
			'hover'   => 'madhuniwarana-kwatha-brass.jpg',
		],
		'nl-0005'                    => [
			'primary' => 'vatahara-kashaya.jpg',
			'hover'   => 'vatahara-kashaya-brass.jpg',
		],
		'vatahara kashaya'           => [
			'primary' => 'vatahara-kashaya.jpg',
			'hover'   => 'vatahara-kashaya-brass.jpg',
		],
		'nl-0006'                    => [
			'primary' => 'neolife-joints-care-churna.jpg',
			'hover'   => 'neolife-joints-care-churna-brass.jpg',
		],
		'neolife joints care churna' => [
			'primary' => 'neolife-joints-care-churna.jpg',
			'hover'   => 'neolife-joints-care-churna-brass.jpg',
		],
	];
}

/**
 * Look up bundled primary/hover medicine photo filenames for a WooCommerce product.
 *
 * @return array{primary: string, hover: string}|null
 */
function neolife_match_bundled_product_images( WC_Product $product ): ?array {
	$map = neolife_get_bundled_product_image_map();
	$sku = strtolower( trim( $product->get_sku() ) );
	if ( '' !== $sku && isset( $map[ $sku ] ) ) {
		return $map[ $sku ];
	}
	$norm_name = preg_replace( '/\s+/', ' ', strtolower( trim( $product->get_name() ) ) ) ?? '';
	if ( '' !== $norm_name && isset( $map[ $norm_name ] ) ) {
		return $map[ $norm_name ];
	}
	return null;
}

/**
 * Return a clean, unbranded Ayurvedic vessel fallback photo matching dosage form / category.
 * Prevents WooCommerce's grey placeholder box on products awaiting custom photography.
 */
function neolife_get_product_form_fallback_url( WC_Product $product ): string {
	$img_uri = trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/';
	$form    = strtolower( trim( (string) get_post_meta( $product->get_id(), '_nl_dosage_form', true ) ) );
	$name    = strtolower( trim( $product->get_name() ) );
	$cats    = wc_get_product_category_list( $product->get_id(), ' ' );
	$hay     = $form . ' ' . $name . ' ' . strtolower( wp_strip_all_tags( is_string( $cats ) ? $cats : '' ) );

	if ( str_contains( $hay, 'oil' ) || str_contains( $hay, 'taila' ) || str_contains( $hay, 'thaila' ) ) {
		return $img_uri . 'cat-taila.jpg';
	}
	if ( str_contains( $hay, 'capsule' ) || str_contains( $hay, 'tablet' ) || str_contains( $hay, 'vati' ) ) {
		return $img_uri . 'cat-capsules.jpg';
	}
	if ( str_contains( $hay, 'churna' ) || str_contains( $hay, 'powder' ) || str_contains( $hay, 'tea' ) || str_contains( $hay, 'quatha' ) ) {
		return $img_uri . 'cat-tea.jpg';
	}
	return $img_uri . 'cat-rasayana.jpg';
}

/**
 * Resolve the best available product image URL:
 * 1) Real WordPress Media Library Featured Image
 * 2) Exact matching bundled medicine photo in assets/images/products/
 * 3) Clean unbranded dosage-form Ayurvedic photo in assets/images/
 */
function neolife_resolve_product_image_url( WC_Product $product, string $size = 'woocommerce_thumbnail' ): string {
	$img_id = (int) $product->get_image_id();
	if ( $img_id > 0 ) {
		$url = wp_get_attachment_image_url( $img_id, $size );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}

	$bundled = neolife_match_bundled_product_images( $product );
	if ( null !== $bundled && is_readable( NEOLIFE_THEME_DIR . '/assets/images/products/' . $bundled['primary'] ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/products/' . $bundled['primary'];
	}

	return neolife_get_product_form_fallback_url( $product );
}

/**
 * Resolve secondary hover image URL from WooCommerce gallery or bundled -brass.jpg photo.
 */
function neolife_resolve_product_hover_image_url( WC_Product $product, string $size = 'woocommerce_thumbnail' ): string {
	$gallery_ids = $product->get_gallery_image_ids();
	if ( ! empty( $gallery_ids ) ) {
		$secondary_url = wp_get_attachment_image_url( (int) $gallery_ids[0], $size );
		if ( is_string( $secondary_url ) && '' !== $secondary_url ) {
			return $secondary_url;
		}
	}

	$bundled = neolife_match_bundled_product_images( $product );
	if ( null !== $bundled && is_readable( NEOLIFE_THEME_DIR . '/assets/images/products/' . $bundled['hover'] ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/products/' . $bundled['hover'];
	}

	return '';
}

/**
 * Use a clean unbranded Ayurvedic bottle photo anywhere WooCommerce requests a placeholder.
 */
function neolife_wc_placeholder_img_src( string $src ): string {
	if ( is_readable( NEOLIFE_THEME_DIR . '/assets/images/cat-rasayana.jpg' ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/cat-rasayana.jpg';
	}
	return $src;
}
add_filter( 'woocommerce_placeholder_img_src', 'neolife_wc_placeholder_img_src', 20 );

/**
 * Replace WooCommerce placeholder product <img> tags on Shop, Archives, Shortcodes,
 * Cart, and Mini-Cart with the exact bundled medicine photo or dosage-form photo.
 * Never overrides a product that already has a valid WordPress Media Library image.
 *
 * @param string               $image   HTML <img> output.
 * @param WC_Product|null      $product Product instance.
 * @param string               $size    Requested size.
 * @param array<string, mixed> $attr    HTML attributes.
 */
function neolife_wc_product_get_image_fallback( string $image, $product, $size = 'woocommerce_thumbnail', $attr = [] ): string {
	if ( ! $product instanceof WC_Product ) {
		return $image;
	}
	$img_id = (int) $product->get_image_id();
	if ( $img_id > 0 ) {
		$existing_url = wp_get_attachment_image_url( $img_id, is_string( $size ) ? $size : 'woocommerce_thumbnail' );
		if ( is_string( $existing_url ) && '' !== $existing_url ) {
			return $image;
		}
	}

	$resolved_url = neolife_resolve_product_image_url( $product, is_string( $size ) ? $size : 'woocommerce_thumbnail' );
	$class        = 'attachment-' . ( is_string( $size ) ? $size : 'woocommerce_thumbnail' ) . ' size-' . ( is_string( $size ) ? $size : 'woocommerce_thumbnail' ) . ' wp-post-image nl-fallback-product-img';
	if ( is_array( $attr ) && ! empty( $attr['class'] ) ) {
		$class .= ' ' . (string) $attr['class'];
	}
	$alt = ( is_array( $attr ) && isset( $attr['alt'] ) ) ? (string) $attr['alt'] : $product->get_name();

	return sprintf(
		'<img src="%s" alt="%s" class="%s" width="600" height="600" loading="lazy" decoding="async" />',
		esc_url( $resolved_url ),
		esc_attr( $alt ),
		esc_attr( trim( $class ) )
	);
}
add_filter( 'woocommerce_product_get_image', 'neolife_wc_product_get_image_fallback', 20, 4 );

/**
 * Ensure Single Product Pages display the matching bundled medicine photo or clean
 * dosage-form vessel photo when no Media Library featured image is attached yet.
 */
function neolife_wc_single_product_image_fallback( string $html, $post_thumbnail_id ): string {
	if ( (int) $post_thumbnail_id > 0 ) {
		$existing_url = wp_get_attachment_image_url( (int) $post_thumbnail_id, 'woocommerce_single' );
		if ( is_string( $existing_url ) && '' !== $existing_url ) {
			return $html;
		}
	}

	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}

	$resolved_url = neolife_resolve_product_image_url( $product, 'woocommerce_single' );
	return sprintf(
		'<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder"><img src="%s" alt="%s" class="wp-post-image nl-fallback-product-img" width="800" height="800" decoding="async" /></div>',
		esc_url( $resolved_url ),
		esc_attr( $product->get_name() )
	);
}
add_filter( 'woocommerce_single_product_image_thumbnail_html', 'neolife_wc_single_product_image_fallback', 20, 2 );

/**
 * Render secondary gallery hover image inside WooCommerce loop product cards.
 */
function neolife_wc_loop_secondary_image(): void {
	if ( ! (bool) get_theme_mod( 'nl_card_hover_image', true ) ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$secondary_url = neolife_resolve_product_hover_image_url( $product, 'woocommerce_thumbnail' );
	if ( '' === $secondary_url ) {
		return;
	}
	echo '<img src="' . esc_url( $secondary_url ) . '" alt="" aria-hidden="true" class="nl-loop-hover-img" loading="lazy">';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'neolife_wc_loop_secondary_image', 11 );

/**
 * Render Quick View button inside product loop cards.
 */
function neolife_wc_loop_quick_view_button(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	echo '<button type="button" class="nl-qv-trigger nl-loop-qv" data-nl-quick-view="' . esc_attr( (string) $product->get_id() ) . '">' . esc_html__( 'Quick View', 'neolife-ayurveda' ) . '</button>';
}
add_action( 'woocommerce_before_shop_loop_item_title', 'neolife_wc_loop_quick_view_button', 14 );

/**
 * Render Wishlist button overlay from YITH or TI WooCommerce Wishlist when installed.
 */
function neolife_wc_wishlist_button_loop(): void {
	if ( shortcode_exists( 'ti_wishlists_addtowishlist' ) ) {
		echo '<div class="nl-card-wishlist">' . do_shortcode( '[ti_wishlists_addtowishlist loop=yes]' ) . '</div>';
	} elseif ( shortcode_exists( 'yith_wcwl_add_to_wishlist' ) ) {
		echo '<div class="nl-card-wishlist">' . do_shortcode( '[yith_wcwl_add_to_wishlist]' ) . '</div>';
	}
}
add_action( 'woocommerce_before_shop_loop_item_title', 'neolife_wc_wishlist_button_loop', 15 );

/**
 * Display real stock status, variation indicator & review count on loop cards.
 */
function neolife_wc_loop_meta_row(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$review_count = (int) $product->get_review_count();
	if ( $review_count > 0 ) {
		echo '<span class="nl-review-count">';
		printf(
			/* translators: %d: review count */
			esc_html( _n( '(%d review)', '(%d reviews)', $review_count, 'neolife-ayurveda' ) ),
			$review_count
		);
		echo '</span>';
	}

	if ( $product->is_type( 'variable' ) ) {
		$attrs = $product->get_variation_attributes();
		if ( ! empty( $attrs ) ) {
			$first_values = reset( $attrs );
			$opt_count    = is_array( $first_values ) ? count( $first_values ) : 0;
			if ( $opt_count > 1 ) {
				echo '<span class="nl-var-indicator">';
				printf(
					/* translators: %d: option count */
					esc_html__( '%d options available', 'neolife-ayurveda' ),
					$opt_count
				);
				echo '</span>';
			}
		}
	}

	if ( ! $product->is_in_stock() ) {
		echo '<span class="nl-stock nl-stock--out">' . esc_html__( 'Out of stock', 'neolife-ayurveda' ) . '</span>';
		return;
	}

	if ( $product->managing_stock() ) {
		$qty = $product->get_stock_quantity();
		if ( null !== $qty && $qty > 0 && $qty <= 5 ) {
			echo '<span class="nl-stock nl-stock--low">';
			printf(
				/* translators: %d: remaining stock count */
				esc_html__( 'Only %d left', 'neolife-ayurveda' ),
				(int) $qty
			);
			echo '</span>';
			return;
		}
	}

	echo '<span class="nl-stock nl-stock--in">' . esc_html__( 'In stock', 'neolife-ayurveda' ) . '</span>';
}
add_action( 'woocommerce_after_shop_loop_item_title', 'neolife_wc_loop_meta_row', 12 );

/**
 * Show dynamic sale percentage inside WooCommerce sale badge for simple & variable products.
 */
function neolife_wc_sale_badge_html( string $html, mixed $post, WC_Product $product ): string {
	$pct = 0;
	if ( $product->is_on_sale() && $product->is_type( 'simple' ) ) {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$pct = (int) round( ( ( $regular - $sale ) / $regular ) * 100 );
		}
	} elseif ( $product->is_on_sale() && $product->is_type( 'variable' ) && method_exists( $product, 'get_variation_prices' ) ) {
		$prices = $product->get_variation_prices( true );
		if ( ! empty( $prices['regular_price'] ) && ! empty( $prices['sale_price'] ) ) {
			foreach ( $prices['regular_price'] as $vid => $reg_val ) {
				$reg  = (float) $reg_val;
				$sale = isset( $prices['sale_price'][ $vid ] ) ? (float) $prices['sale_price'][ $vid ] : 0.0;
				if ( $reg > 0 && $sale > 0 && $sale < $reg ) {
					$candidate = (int) round( ( ( $reg - $sale ) / $reg ) * 100 );
					if ( $candidate > $pct ) {
						$pct = $candidate;
					}
				}
			}
		}
	}

	if ( $pct >= 1 ) {
		return '<span class="onsale">' . esc_html( '-' . $pct . '%' ) . '</span>';
	}
	return $html;
}
add_filter( 'woocommerce_sale_flash', 'neolife_wc_sale_badge_html', 10, 3 );

/**
 * Display active WooCommerce filter chips above shop grid when filters are applied.
 */
function neolife_wc_active_filters_bar(): void {
	if ( ! is_shop() && ! is_product_taxonomy() ) {
		return;
	}
	$active_chips = [];
	$min_price    = isset( $_GET['min_price'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['min_price'] ) ) : '';
	$max_price    = isset( $_GET['max_price'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['max_price'] ) ) : '';
	$on_sale      = isset( $_GET['on_sale'] ) && '1' === sanitize_text_field( wp_unslash( (string) $_GET['on_sale'] ) );
	$search_term  = get_search_query();

	if ( '' !== $search_term ) {
		$active_chips[] = sprintf( __( 'Search: %s', 'neolife-ayurveda' ), $search_term );
	}
	if ( '' !== $min_price || '' !== $max_price ) {
		$active_chips[] = sprintf(
			__( 'Price: ₹%1$s – ₹%2$s', 'neolife-ayurveda' ),
			'' !== $min_price ? $min_price : '0',
			'' !== $max_price ? $max_price : '∞'
		);
	}
	if ( $on_sale ) {
		$active_chips[] = __( 'On Sale', 'neolife-ayurveda' );
	}

	if ( empty( $active_chips ) ) {
		return;
	}

	$clear_url = wc_get_page_permalink( 'shop' );
	echo '<div class="nl-active-filters" aria-label="' . esc_attr__( 'Active filters', 'neolife-ayurveda' ) . '">';
	foreach ( $active_chips as $chip ) {
		echo '<span class="nl-filter-chip">' . esc_html( $chip ) . '</span>';
	}
	echo '<a href="' . esc_url( $clear_url ) . '" class="nl-filter-clear">' . esc_html__( 'Clear all', 'neolife-ayurveda' ) . '</a>';
	echo '</div>';
}
add_action( 'woocommerce_before_shop_loop', 'neolife_wc_active_filters_bar', 15 );

/**
 * Add conditional Single Product tabs for Ayurvedic/product metadata populated
 * via ACF or standard WordPress post meta (NEVER displays fabricated defaults).
 *
 * @param array<string, array<string, mixed>> $tabs WooCommerce product tabs.
 * @return array<string, array<string, mixed>>
 */
function neolife_wc_conditional_product_tabs( array $tabs ): array {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $tabs;
	}
	$product_id = $product->get_id();

	$meta_tabs = [
		'nl_ingredients' => [
			'keys'     => [ 'ingredients', '_nl_ingredients', 'key_ingredients' ],
			'title'    => __( 'Ingredients', 'neolife-ayurveda' ),
			'priority' => 25,
		],
		'nl_usage'       => [
			'keys'     => [ 'usage_directions', '_nl_usage_directions', 'how_to_use' ],
			'title'    => __( 'Usage Directions', 'neolife-ayurveda' ),
			'priority' => 28,
		],
		'nl_regulatory'  => [
			'keys'     => [ 'manufacturer_details', '_nl_manufacturer_details', 'regulatory_info', '_nl_regulatory_info' ],
			'title'    => __( 'Manufacturer & Regulatory Info', 'neolife-ayurveda' ),
			'priority' => 35,
		],
	];

	foreach ( $meta_tabs as $tab_id => $cfg ) {
		$value = '';
		foreach ( $cfg['keys'] as $meta_key ) {
			if ( function_exists( 'get_field' ) ) {
				$acf_val = get_field( $meta_key, $product_id );
				if ( is_string( $acf_val ) && '' !== trim( $acf_val ) ) {
					$value = $acf_val;
					break;
				}
			}
			$raw = (string) get_post_meta( $product_id, $meta_key, true );
			if ( '' !== trim( $raw ) ) {
				$value = $raw;
				break;
			}
		}

		if ( '' !== trim( $value ) ) {
			$tabs[ $tab_id ] = [
				'title'    => $cfg['title'],
				'priority' => $cfg['priority'],
				'callback' => static function () use ( $value ): void {
					echo '<div class="nl-pdp-meta-tab">' . wp_kses_post( wpautop( $value ) ) . '</div>';
				},
			];
		}
	}

	// Add factual Product Specifications tab strictly from stored CSV / custom meta.
	$spec_fields = [
		'_nl_net_qty'              => __( 'Net Quantity', 'neolife-ayurveda' ),
		'_nl_dosage_form'          => __( 'Dosage Form', 'neolife-ayurveda' ),
		'_nl_medicine_type'        => __( 'Type', 'neolife-ayurveda' ),
		'_nl_manufacturer_details' => __( 'Manufacturer Name', 'neolife-ayurveda' ),
		'_nl_expiry_date'          => __( 'Expiry Date', 'neolife-ayurveda' ),
	];
	$specs = [];
	$sku   = $product->get_sku();
	if ( '' !== $sku ) {
		$specs[ __( 'SKU', 'neolife-ayurveda' ) ] = $sku;
	}
	foreach ( $spec_fields as $key => $label ) {
		$val = trim( (string) get_post_meta( $product_id, $key, true ) );
		if ( '' !== $val ) {
			$specs[ $label ] = $val;
		}
	}
	$weight = $product->get_weight();
	if ( '' !== $weight ) {
		$specs[ __( 'Weight (kg)', 'neolife-ayurveda' ) ] = $weight;
	}
	if ( ! empty( $specs ) ) {
		$tabs['nl_specifications'] = [
			'title'    => __( 'Product Specifications', 'neolife-ayurveda' ),
			'priority' => 22,
			'callback' => static function () use ( $specs ): void {
				echo '<table class="woocommerce-product-attributes shop_attributes nl-pdp-specs-table"><tbody>';
				foreach ( $specs as $label => $val ) {
					echo '<tr class="woocommerce-product-attributes-item">';
					echo '<th class="woocommerce-product-attributes-item__label">' . esc_html( $label ) . '</th>';
					echo '<td class="woocommerce-product-attributes-item__value">' . esc_html( $val ) . '</td>';
					echo '</tr>';
				}
				echo '</tbody></table>';
			},
		];
	}

	return $tabs;
}
add_filter( 'woocommerce_product_tabs', 'neolife_wc_conditional_product_tabs', 20 );

/**
 * Provide clean delivery / Shiprocket PIN checker extension slot + policy note on PDP.
 */
function neolife_wc_single_product_trust_slot(): void {
	?>
	<div class="nl-pdp-assurance">
		<div class="nl-pdp-assurance__row">
			<span><?php esc_html_e( 'Pan-India delivery to serviceable PIN codes', 'neolife-ayurveda' ); ?></span>
		</div>
		<div class="nl-pdp-assurance__row">
			<span><?php esc_html_e( 'Secure checkout: UPI, cards, net banking & COD (where available)', 'neolife-ayurveda' ); ?></span>
		</div>
		<?php do_action( 'neolife_after_single_product_summary_meta' ); ?>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'neolife_wc_single_product_trust_slot', 45 );

/**
 * Sticky mobile Add to Cart bar on Single Product Pages.
 */
function neolife_wc_sticky_mobile_pdp_bar(): void {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() ) {
		return;
	}
	$img_url = neolife_resolve_product_image_url( $product, 'thumbnail' );
	?>
	<div class="nl-mobile-pdp-bar" data-nl-sticky-pdp aria-label="<?php esc_attr_e( 'Quick purchase bar', 'neolife-ayurveda' ); ?>">
		<div class="nl-mobile-pdp-bar__info">
			<img src="<?php echo esc_url( $img_url ); ?>" alt="" width="40" height="40" loading="lazy">
			<div>
				<strong><?php echo esc_html( $product->get_name() ); ?></strong>
				<span><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			</div>
		</div>
		<button type="button" class="nl-btn nl-btn--gold nl-btn--sm" data-nl-scroll-cart>
			<?php echo $product->is_type( 'variable' ) ? esc_html__( 'Choose Options', 'neolife-ayurveda' ) : esc_html__( 'Add to Bag', 'neolife-ayurveda' ); ?>
		</button>
	</div>
	<?php
}
add_action( 'wp_footer', 'neolife_wc_sticky_mobile_pdp_bar', 25 );

/**
 * Render optional Social Login plugin shortcode inside WooCommerce Login/Register forms.
 */
function neolife_wc_social_login_slot(): void {
	$shortcode = (string) get_theme_mod( 'nl_social_login_shortcode', '' );
	if ( '' === trim( $shortcode ) || ! function_exists( 'neolife_render_shortcode_safe' ) ) {
		return;
	}
	$output = neolife_render_shortcode_safe( $shortcode );
	if ( '' !== $output ) {
		echo '<div class="nl-social-login-slot">';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode output is generated by active trusted plugin.
		echo $output;
		echo '</div>';
	}
}
add_action( 'woocommerce_login_form_end', 'neolife_wc_social_login_slot', 20 );
add_action( 'woocommerce_register_form_end', 'neolife_wc_social_login_slot', 20 );

/**
 * Free Pan-India Shipping threshold meter (₹999) inside slide-out mini-cart drawer.
 */
function neolife_wc_mini_cart_shipping_meter(): void {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}
	$goal     = 999.0;
	$subtotal = (float) WC()->cart->get_subtotal();
	if ( $subtotal <= 0 ) {
		return;
	}
	$pct       = (int) min( 100, round( ( $subtotal / $goal ) * 100 ) );
	$remaining = max( 0.0, $goal - $subtotal );
	$unlocked  = $remaining <= 0.0;
	?>
	<div class="nl-shipping-meter<?php echo $unlocked ? ' is-unlocked' : ''; ?>">
		<div class="nl-shipping-meter__row">
			<span>
				<?php
				if ( $unlocked ) {
					esc_html_e( 'Complimentary Pan-India Shipping Unlocked!', 'neolife-ayurveda' );
				} else {
					printf(
						/* translators: %s: remaining formatted INR amount */
						esc_html__( 'Add %s more for Free Shipping', 'neolife-ayurveda' ),
						wp_kses_post( wc_price( $remaining ) )
					);
				}
				?>
			</span>
			<strong><?php echo esc_html( $pct . '%' ); ?></strong>
		</div>
		<div class="nl-shipping-meter__track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $pct ); ?>" aria-valuemin="0" aria-valuemax="100">
			<span class="nl-shipping-meter__fill" style="width:<?php echo esc_attr( (string) $pct ); ?>%;"></span>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_widget_shopping_cart_before_buttons', 'neolife_wc_mini_cart_shipping_meter', 5 );

