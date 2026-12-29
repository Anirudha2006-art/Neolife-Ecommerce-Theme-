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
 * Map Neolives medicine SKUs/names strictly to real uploaded medicine photos.
 * All dummy/AI-generated studio medicine photos have been removed.
 *
 * @return array<string, array{primary: string, hover: string}>
 */
function neolife_get_bundled_product_image_map(): array {
	return [
		'nl-0001'                    => [
			'primary' => 'neodia-kashayam.jpg',
			'hover'   => '',
		],
		'neodia kashayam'            => [
			'primary' => 'neodia-kashayam.jpg',
			'hover'   => '',
		],
		'nl-0003'                    => [
			'primary' => 'neopainil-big-real.jpg',
			'hover'   => '',
		],
		'neopainil big'              => [
			'primary' => 'neopainil-big-real.jpg',
			'hover'   => '',
		],
		'nl-0004'                    => [
			'primary' => 'madhuniwarana-kwatha-real.jpg',
			'hover'   => '',
		],
		'madhuniwarana kwatha'       => [
			'primary' => 'madhuniwarana-kwatha-real.jpg',
			'hover'   => '',
		],
		'nl-0005'                    => [
			'primary' => 'vatahara-kashaya-real.jpg',
			'hover'   => '',
		],
		'vatahara kashaya'           => [
			'primary' => 'vatahara-kashaya-real.jpg',
			'hover'   => '',
		],
		'nl-0006'                    => [
			'primary' => 'neolife-joints-care-churna-real.jpg',
			'hover'   => '',
		],
		'neolife joints care churna' => [
			'primary' => 'neolife-joints-care-churna-real.jpg',
			'hover'   => '',
		],
		'nl-0007'                    => [
			'primary' => 'madhumeha-nivarana-churna.jpg',
			'hover'   => '',
		],
		'madhumeha nivarana churna'  => [
			'primary' => 'madhumeha-nivarana-churna.jpg',
			'hover'   => '',
		],
		'nl-0009'                    => [
			'primary' => 'mulvyadi-churna.jpg',
			'hover'   => 'mulvyadi-churna-benefits.jpg',
		],
		'mulvyadi churna'            => [
			'primary' => 'mulvyadi-churna.jpg',
			'hover'   => 'mulvyadi-churna-benefits.jpg',
		],
		'nl-0010'                    => [
			'primary' => 'weight-loss-churna.jpg',
			'hover'   => '',
		],
		'weight loss churna'         => [
			'primary' => 'weight-loss-churna.jpg',
			'hover'   => '',
		],
		'neo9 kh'                    => [
			'primary' => 'neo9-kh-syrup.jpg',
			'hover'   => '',
		],
		'neo9 kh syrup'              => [
			'primary' => 'neo9-kh-syrup.jpg',
			'hover'   => '',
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
 * Safely resolve a real WordPress Media Library attachment URL with size fallbacks
 * so even newly uploaded photos without regenerated thumbnails display immediately.
 */
function neolife_get_attachment_url_safe( int $attachment_id, string $size = 'woocommerce_thumbnail' ): string {
	if ( $attachment_id <= 0 ) {
		return '';
	}
	$sizes = array_values( array_unique( [ $size, 'woocommerce_single', 'large', 'full' ] ) );
	foreach ( $sizes as $candidate ) {
		$url = wp_get_attachment_image_url( $attachment_id, $candidate );
		if ( is_string( $url ) && '' !== $url ) {
			return $url;
		}
	}
	return '';
}

/**
 * Find the real WordPress Media Library image ID uploaded for a product:
 * 1) Featured / Product Image (_thumbnail_id)
 * 2) First Product Gallery image (_product_image_gallery)
 * 3) First Variation image (for variable products)
 * 4) First image attachment uploaded directly to the product post
 *
 * Returns 0 only when the store owner has not uploaded any real image yet.
 */
function neolife_find_real_uploaded_product_image_id( WC_Product $product ): int {
	static $cache     = [];
	static $resolving = false;

	$pid = (int) $product->get_id();
	if ( isset( $cache[ $pid ] ) ) {
		return $cache[ $pid ];
	}
	if ( $resolving ) {
		return 0;
	}
	$resolving = true;

	try {
		// 1. Real Featured Image (always highest priority).
		$raw_thumb_id = (int) get_post_thumbnail_id( $pid );
		if ( $raw_thumb_id <= 0 ) {
			$raw_thumb_id = (int) $product->get_meta( '_thumbnail_id', true );
		}
		if ( $raw_thumb_id > 0 && '' !== neolife_get_attachment_url_safe( $raw_thumb_id, 'full' ) ) {
			$cache[ $pid ] = $raw_thumb_id;
			return $raw_thumb_id;
		}

		// 2. Real Product Gallery images (if uploaded into Gallery without setting Featured Image).
		$gallery_ids = $product->get_gallery_image_ids();
		if ( is_array( $gallery_ids ) ) {
			foreach ( $gallery_ids as $gid ) {
				$gid = (int) $gid;
				if ( $gid > 0 && '' !== neolife_get_attachment_url_safe( $gid, 'full' ) ) {
					$cache[ $pid ] = $gid;
					return $gid;
				}
			}
		}

		// 3. Real Variation image (for variable products).
		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $child_id ) {
				$var_thumb_id = (int) get_post_thumbnail_id( (int) $child_id );
				if ( $var_thumb_id > 0 && '' !== neolife_get_attachment_url_safe( $var_thumb_id, 'full' ) ) {
					$cache[ $pid ] = $var_thumb_id;
					return $var_thumb_id;
				}
			}
		}

		// 4. Real image attached directly to the product post via WordPress Media Library.
		if ( $pid > 0 ) {
			$attached = get_attached_media( 'image', $pid );
			if ( is_array( $attached ) && ! empty( $attached ) ) {
				$first_att = reset( $attached );
				if ( $first_att instanceof WP_Post ) {
					$att_id = (int) $first_att->ID;
					if ( $att_id > 0 && '' !== neolife_get_attachment_url_safe( $att_id, 'full' ) ) {
						$cache[ $pid ] = $att_id;
						return $att_id;
					}
				}
			}
		}

		$cache[ $pid ] = 0;
		return 0;
	} finally {
		$resolving = false;
	}
}

/**
 * Automatically expose a product's real uploaded Gallery / Variation / attached image
 * as its front-end image ID when no Featured Image is explicitly assigned.
 * Never modifies the WordPress Admin product edit screen.
 *
 * @param mixed      $value   Current image ID.
 * @param WC_Product $product Product object.
 * @return mixed
 */
function neolife_wc_auto_resolve_uploaded_image_id( $value, $product ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return $value;
	}
	if ( (int) $value > 0 || ! $product instanceof WC_Product ) {
		return $value;
	}
	$found_id = neolife_find_real_uploaded_product_image_id( $product );
	return $found_id > 0 ? $found_id : $value;
}
add_filter( 'woocommerce_product_get_image_id', 'neolife_wc_auto_resolve_uploaded_image_id', 15, 2 );

/**
 * Return an honest neutral product placeholder SVG when no real photo is uploaded yet.
 * Never substitutes a generic amber jar or unrelated category photo for a medicine.
 */
function neolife_get_product_form_fallback_url( WC_Product $product ): string {
	unset( $product );
	$svg_abs = NEOLIFE_THEME_DIR . '/assets/images/product-photo-pending.svg';
	if ( is_readable( $svg_abs ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/product-photo-pending.svg';
	}
	return function_exists( 'wc_placeholder_img_src' ) ? wc_placeholder_img_src( 'woocommerce_single' ) : '';
}

/**
 * Resolve the best available REAL product image URL:
 * 1) Real uploaded WordPress Media Library image (Featured, Gallery, Variation, or Attached)
 * 2) Exact matching bundled medicine label photo (only for the 5 real bundled SKUs when no photo is uploaded yet)
 * 3) Clean neutral "Real Product Photo Pending" placeholder SVG (never a generic category jar)
 */
function neolife_resolve_product_image_url( WC_Product $product, string $size = 'woocommerce_thumbnail' ): string {
	$real_id = neolife_find_real_uploaded_product_image_id( $product );
	if ( $real_id > 0 ) {
		$url = neolife_get_attachment_url_safe( $real_id, $size );
		if ( '' !== $url ) {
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
 * Resolve secondary hover image URL from WooCommerce gallery.
 * Uses only real uploaded gallery photos or exact mapped real secondary photos.
 */
function neolife_resolve_product_hover_image_url( WC_Product $product, string $size = 'woocommerce_thumbnail' ): string {
	$real_primary_id = neolife_find_real_uploaded_product_image_id( $product );
	$gallery_ids     = $product->get_gallery_image_ids();
	if ( is_array( $gallery_ids ) && ! empty( $gallery_ids ) ) {
		foreach ( $gallery_ids as $gid ) {
			$gid = (int) $gid;
			if ( $gid > 0 && $gid !== $real_primary_id ) {
				$secondary_url = neolife_get_attachment_url_safe( $gid, $size );
				if ( '' !== $secondary_url ) {
					return $secondary_url;
				}
			}
		}
	}

	// Only use bundled hover image when no real WordPress photo has been uploaded.
	if ( $real_primary_id > 0 ) {
		return '';
	}

	$bundled = neolife_match_bundled_product_images( $product );
	if ( null !== $bundled && '' !== $bundled['hover'] && is_readable( NEOLIFE_THEME_DIR . '/assets/images/products/' . $bundled['hover'] ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/products/' . $bundled['hover'];
	}

	return '';
}

/**
 * Replace WooCommerce's grey placeholder with an honest neutral ivory/gold SVG.
 */
function neolife_wc_placeholder_img_src( string $src ): string {
	if ( is_readable( NEOLIFE_THEME_DIR . '/assets/images/product-photo-pending.svg' ) ) {
		return trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/product-photo-pending.svg';
	}
	return $src;
}
add_filter( 'woocommerce_placeholder_img_src', 'neolife_wc_placeholder_img_src', 20 );

/**
 * Ensure Shop, Archives, Shortcodes, Cart, and Mini-Cart always display the real
 * uploaded medicine photo (Featured, Gallery, Variation, or Attached). Never
 * overrides a product that already has a valid WordPress Media Library image.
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
	$size_str = is_string( $size ) ? $size : 'woocommerce_thumbnail';
	$img_id   = (int) get_post_thumbnail_id( $product->get_id() );
	if ( $img_id > 0 && '' !== neolife_get_attachment_url_safe( $img_id, $size_str ) ) {
		return $image;
	}

	$resolved_url = neolife_resolve_product_image_url( $product, $size_str );
	$class        = 'attachment-' . $size_str . ' size-' . $size_str . ' wp-post-image nl-fallback-product-img';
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
 * Ensure Single Product Pages ALWAYS show the real uploaded medicine image first
 * (Featured, Gallery, Variation, or Attached Media) with full zoom/lightbox support.
 * Only uses the exact bundled SKU photo or honest pending SVG when nothing is uploaded.
 */
function neolife_wc_single_product_image_fallback( string $html, $post_thumbnail_id ): string {
	if ( (int) $post_thumbnail_id > 0 && '' !== neolife_get_attachment_url_safe( (int) $post_thumbnail_id, 'woocommerce_single' ) ) {
		return $html;
	}

	global $product;
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}

	// Prefer any real uploaded image from Gallery, Variations, or post attachments.
	$real_id = neolife_find_real_uploaded_product_image_id( $product );
	if ( $real_id > 0 ) {
		$full_url   = neolife_get_attachment_url_safe( $real_id, 'full' );
		$single_url = neolife_get_attachment_url_safe( $real_id, 'woocommerce_single' );
		$thumb_url  = neolife_get_attachment_url_safe( $real_id, 'woocommerce_gallery_thumbnail' );
		if ( '' !== $single_url ) {
			return sprintf(
				'<div data-thumb="%s" data-thumb-alt="%s" class="woocommerce-product-gallery__image"><a href="%s"><img src="%s" alt="%s" class="wp-post-image nl-real-uploaded-img" data-src="%s" data-large_image="%s" decoding="async" /></a></div>',
				esc_url( $thumb_url ?: $single_url ),
				esc_attr( $product->get_name() ),
				esc_url( $full_url ?: $single_url ),
				esc_url( $single_url ),
				esc_attr( $product->get_name() ),
				esc_url( $full_url ?: $single_url ),
				esc_url( $full_url ?: $single_url )
			);
		}
	}

	$resolved_url = neolife_resolve_product_image_url( $product, 'woocommerce_single' );
	$is_pending   = str_ends_with( $resolved_url, 'product-photo-pending.svg' );
	$extra_class  = $is_pending ? ' nl-product-photo-pending' : '';
	return sprintf(
		'<div class="woocommerce-product-gallery__image woocommerce-product-gallery__image--placeholder%s"><img src="%s" alt="%s" class="wp-post-image nl-fallback-product-img" width="800" height="800" decoding="async" /></div>',
		esc_attr( $extra_class ),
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
	global $product;
	$product_id = $product instanceof WC_Product ? (int) $product->get_id() : 0;
	// Keep only the 1st pincode checker form on Single Product Pages (avoid duplicate form below SKU).
	// Sites that do not use a third-party pincode plugin can re-enable this via the filter below.
	if ( apply_filters( 'neolife_show_theme_pdp_pincode_widget', false, $product_id ) && function_exists( 'neolife_render_pincode_checker_widget' ) ) {
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all dynamic output.
		echo neolife_render_pincode_checker_widget(
			[
				'context'    => 'pdp',
				'product_id' => $product_id,
				'heading'    => __( 'Check Delivery & Location', 'neolife-ayurveda' ),
			]
		);
	}
	$goal          = 999.0;
	$product_price = $product instanceof WC_Product ? (float) $product->get_price() : 0.0;
	$cart_total    = ( function_exists( 'WC' ) && WC()->cart ) ? (float) WC()->cart->get_subtotal() : 0.0;
	$combined      = max( $cart_total, $product_price );
	$ship_pct      = (int) min( 100, round( ( $combined / $goal ) * 100 ) );
	$ship_rem      = max( 0.0, $goal - $combined );
	$ship_free     = $ship_rem <= 0.0;
	$share_title   = $product instanceof WC_Product ? $product->get_name() : get_bloginfo( 'name' );
	$share_url     = $product instanceof WC_Product ? (string) $product->get_permalink() : home_url( '/' );
	?>
	<div class="nl-pdp-free-ship<?php echo $ship_free ? ' is-unlocked' : ''; ?>">
		<div class="nl-pdp-free-ship__row">
			<span>
				<?php
				if ( $ship_free ) {
					esc_html_e( 'Qualifies for Free Pan-India Shipping!', 'neolife-ayurveda' );
				} else {
					printf(
						/* translators: %s: remaining formatted INR amount */
						esc_html__( 'Add %s more for Free Pan-India Shipping', 'neolife-ayurveda' ),
						wp_kses_post( function_exists( 'wc_price' ) ? wc_price( $ship_rem ) : '₹' . number_format( $ship_rem, 0 ) )
					);
				}
				?>
			</span>
			<strong><?php echo esc_html( $ship_pct . '%' ); ?></strong>
		</div>
		<div class="nl-pdp-free-ship__track" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $ship_pct ); ?>" aria-valuemin="0" aria-valuemax="100">
			<span class="nl-pdp-free-ship__fill" style="width:<?php echo esc_attr( (string) $ship_pct ); ?>%;"></span>
		</div>
	</div>
	<div class="nl-pdp-assurance">
		<div class="nl-pdp-assurance__row">
			<span><?php esc_html_e( 'Pan-India delivery to serviceable PIN codes', 'neolife-ayurveda' ); ?></span>
		</div>
		<div class="nl-pdp-assurance__row">
			<span><?php esc_html_e( 'Secure checkout: UPI, cards, net banking & COD (where available)', 'neolife-ayurveda' ); ?></span>
		</div>
		<div class="nl-pdp-assurance__actions">
			<button
				type="button"
				class="nl-pdp-share-btn"
				data-nl-share-url="<?php echo esc_url( $share_url ); ?>"
				data-nl-share-title="<?php echo esc_attr( $share_title ); ?>"
			>
				<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<circle cx="18" cy="5" r="3"></circle>
					<circle cx="6" cy="12" r="3"></circle>
					<circle cx="18" cy="19" r="3"></circle>
					<line x1="8.59" y1="13.51" x2="15.42" y2="17.49"></line>
					<line x1="15.41" y1="6.51" x2="8.59" y2="10.49"></line>
				</svg>
				<span><?php esc_html_e( 'Share Product', 'neolife-ayurveda' ); ?></span>
			</button>
		</div>
		<?php do_action( 'neolife_after_single_product_summary_meta' ); ?>
	</div>
	<?php
}
add_action( 'woocommerce_single_product_summary', 'neolife_wc_single_product_trust_slot', 45 );

/**
 * Build direct WooCommerce Checkout URL that adds a simple product and skips the cart page.
 */
function neolife_get_buy_now_url( WC_Product $product ): string {
	$checkout_url = function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	return add_query_arg(
		[
			'add-to-cart'     => $product->get_id(),
			'neolife_buy_now' => '1',
		],
		$checkout_url
	);
}

/**
 * Redirect straight to Checkout whenever a shopper clicks a Buy Now button.
 *
 * @param string|false $url Default WooCommerce redirect URL.
 * @return string|false
 */
function neolife_wc_buy_now_redirect( $url ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- WooCommerce handles add-to-cart form action; flag only selects redirect target.
	$flag = isset( $_REQUEST['neolife_buy_now'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['neolife_buy_now'] ) ) : '';
	if ( '1' !== $flag ) {
		return $url;
	}
	if ( function_exists( 'wc_notice_count' ) && wc_notice_count( 'error' ) > 0 ) {
		return $url;
	}
	if ( function_exists( 'WC' ) && WC()->cart && ! WC()->cart->is_empty() && function_exists( 'wc_get_checkout_url' ) ) {
		return wc_get_checkout_url();
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'neolife_wc_buy_now_redirect', 20 );

/**
 * Standardize primary add-to-cart label to "Add to Cart" for purchasable simple products.
 *
 * @param string     $text    Default WooCommerce label.
 * @param WC_Product $product Product object.
 */
function neolife_wc_add_to_cart_label( string $text, $product ): string {
	if ( $product instanceof WC_Product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ) {
		return __( 'Add to Cart', 'neolife-ayurveda' );
	}
	return $text;
}
add_filter( 'woocommerce_product_single_add_to_cart_text', 'neolife_wc_add_to_cart_label', 20, 2 );
add_filter( 'woocommerce_product_add_to_cart_text', 'neolife_wc_add_to_cart_label', 20, 2 );

/**
 * Render Buy Now button directly alongside Add to Cart inside Single Product form.cart.
 * Supports both simple and variable products natively with zero plugins.
 */
function neolife_wc_single_buy_now_button(): void {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	$is_variable = $product->is_type( 'variable' );
	if ( ! $is_variable && ! $product->is_type( 'simple' ) ) {
		return;
	}
	$product_id  = (int) $product->get_id();
	$form_action = add_query_arg( 'neolife_buy_now', '1', $product->get_permalink() );
	$btn_classes = 'nl-btn nl-btn--gold nl-buy-now-btn' . ( $is_variable ? ' disabled wc-variation-selection-needed' : '' );
	?>
	<input type="hidden" name="neolife_buy_now" value="0" data-nl-buy-now-flag>
	<button
		type="submit"
		<?php if ( ! $is_variable ) : ?>
			name="add-to-cart"
			value="<?php echo esc_attr( (string) $product_id ); ?>"
		<?php endif; ?>
		class="<?php echo esc_attr( $btn_classes ); ?>"
		data-nl-buy-now="1"
		formaction="<?php echo esc_url( $form_action ); ?>"
		<?php echo $is_variable ? 'aria-disabled="true"' : ''; ?>
	>
		<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
	</button>
	<?php
}
add_action( 'woocommerce_after_add_to_cart_button', 'neolife_wc_single_buy_now_button', 15 );

/**
 * Render Add to Cart + Buy Now side by side on WooCommerce Shop & Archive product cards.
 */
function neolife_wc_loop_cta_buttons(): void {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}
	$is_simple_ready = $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock();
	?>
	<div class="nl-loop-cta-row<?php echo $is_simple_ready ? ' has-two-btns' : ''; ?>">
		<?php woocommerce_template_loop_add_to_cart(); ?>
		<?php if ( $is_simple_ready ) : ?>
			<a
				href="<?php echo esc_url( neolife_get_buy_now_url( $product ) ); ?>"
				class="nl-btn nl-btn--gold nl-buy-now-link"
				rel="nofollow"
				aria-label="<?php echo esc_attr( sprintf( /* translators: %s: product title */ __( 'Buy %s now', 'neolife-ayurveda' ), $product->get_name() ) ); ?>"
			>
				<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Swap WooCommerce's standalone loop button for our dual Add to Cart + Buy Now row.
 */
function neolife_wc_setup_loop_dual_buttons(): void {
	if ( function_exists( 'woocommerce_template_loop_add_to_cart' ) ) {
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );
		add_action( 'woocommerce_after_shop_loop_item', 'neolife_wc_loop_cta_buttons', 10 );
	}
}
add_action( 'init', 'neolife_wc_setup_loop_dual_buttons', 25 );

/**
 * Sticky mobile Add to Cart + Buy Now bar on Single Product Pages.
 */
function neolife_wc_sticky_mobile_pdp_bar(): void {
	if ( ! is_product() ) {
		return;
	}
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		return;
	}
	$img_url         = neolife_resolve_product_image_url( $product, 'thumbnail' );
	$is_simple_ready = $product->is_type( 'simple' );
	?>
	<div class="nl-mobile-pdp-bar" data-nl-sticky-pdp aria-label="<?php esc_attr_e( 'Quick purchase bar', 'neolife-ayurveda' ); ?>">
		<div class="nl-mobile-pdp-bar__info">
			<img src="<?php echo esc_url( $img_url ); ?>" alt="" width="40" height="40" loading="lazy">
			<div>
				<strong><?php echo esc_html( $product->get_name() ); ?></strong>
				<span><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
			</div>
		</div>
		<div class="nl-mobile-pdp-bar__actions">
			<button type="button" class="nl-btn nl-btn--primary nl-btn--sm" data-nl-scroll-cart>
				<?php echo $is_simple_ready ? esc_html__( 'Add to Cart', 'neolife-ayurveda' ) : esc_html__( 'Options', 'neolife-ayurveda' ); ?>
			</button>
			<?php if ( $is_simple_ready ) : ?>
				<a href="<?php echo esc_url( neolife_get_buy_now_url( $product ) ); ?>" class="nl-btn nl-btn--gold nl-btn--sm nl-buy-now-link" rel="nofollow">
					<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
				</a>
			<?php else : ?>
				<button type="button" class="nl-btn nl-btn--gold nl-btn--sm" data-nl-scroll-cart>
					<?php esc_html_e( 'Buy Now', 'neolife-ayurveda' ); ?>
				</button>
			<?php endif; ?>
		</div>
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
add_action( 'woocommerce_before_cart_totals', 'neolife_wc_mini_cart_shipping_meter', 5 );

