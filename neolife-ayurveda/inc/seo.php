<?php
/**
 * Production SEO, OpenGraph, Twitter Cards & Schema.org JSON-LD
 *
 * Automatically defers to dedicated SEO plugins (Rank Math, Yoast SEO, AIOSEO,
 * SEOPress) whenever active so duplicate meta or schema tags are never emitted.
 * Uses only real live WordPress / WooCommerce data — zero fabricated ratings or licences.
 *
 * @package NeoLife_Ayurveda
 * @version 2.27.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detect whether a dedicated SEO plugin manages meta tags and JSON-LD schema.
 */
function neolife_has_seo_plugin(): bool {
	return defined( 'RANK_MATH_VERSION' )
		|| defined( 'WPSEO_VERSION' )
		|| defined( 'AIOSEO_VERSION' )
		|| defined( 'SEOPRESS_VERSION' );
}

/**
 * Clean, single-line plain-text summary for meta descriptions & schema.
 */
function neolife_seo_clean_text( string $raw, int $max_chars = 160 ): string {
	$text = wp_strip_all_tags( strip_shortcodes( $raw ) );
	$text = trim( preg_replace( '/\s+/', ' ', $text ) ?? '' );
	if ( '' === $text ) {
		return '';
	}
	if ( function_exists( 'mb_strlen' ) && function_exists( 'mb_substr' ) ) {
		return mb_strlen( $text ) > $max_chars ? rtrim( mb_substr( $text, 0, $max_chars - 1 ) ) . '…' : $text;
	}
	return strlen( $text ) > $max_chars ? rtrim( substr( $text, 0, $max_chars - 1 ) ) . '…' : $text;
}

/**
 * Output OpenGraph, Twitter Card, meta description & Schema.org JSON-LD in wp_head.
 */
function neolife_output_seo_and_schema(): void {
	if ( is_admin() || is_feed() || neolife_has_seo_plugin() ) {
		return;
	}

	$site_name = get_bloginfo( 'name' );
	$home_url  = home_url( '/' );
	$logo_url  = trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/neolives-logo.jpg';
	$title     = wp_get_document_title();
	$desc      = neolife_seo_clean_text( (string) get_bloginfo( 'description' ) );
	$og_type   = 'website';
	$og_url    = $home_url;
	$og_image  = $logo_url;

	if ( '' === $desc ) {
		$desc = __( 'Authentic Ayurvedic formulations, botanical oils, and daily herbal wellness from Neolives Wellness Center Private Limited with pan-India delivery.', 'neolife-ayurveda' );
	}

	$product_schema = null;

	if ( is_singular() ) {
		$post_id = get_queried_object_id();
		$og_url  = (string) get_permalink( $post_id );
		$excerpt = get_post_field( 'post_excerpt', $post_id );
		$content = get_post_field( 'post_content', $post_id );
		$picked  = neolife_seo_clean_text( (string) ( $excerpt ?: $content ) );
		if ( '' !== $picked ) {
			$desc = $picked;
		}
		if ( has_post_thumbnail( $post_id ) ) {
			$thumb = wp_get_attachment_image_url( (int) get_post_thumbnail_id( $post_id ), 'large' );
			if ( is_string( $thumb ) && '' !== $thumb ) {
				$og_image = $thumb;
			}
		}
		$og_type = is_single() ? 'article' : 'website';

		if ( function_exists( 'is_product' ) && is_product() && function_exists( 'wc_get_product' ) ) {
			$product = wc_get_product( $post_id );
			if ( $product instanceof WC_Product ) {
				$og_type = 'product';
				if ( function_exists( 'neolife_resolve_product_image_url' ) ) {
					$resolved_img = neolife_resolve_product_image_url( $product, 'woocommerce_single' );
					if ( '' !== $resolved_img && ! str_ends_with( $resolved_img, 'product-photo-pending.svg' ) ) {
						$og_image = $resolved_img;
					}
				}
				$price_raw = $product->get_price();
				$availability = $product->is_in_stock()
					? 'https://schema.org/InStock'
					: 'https://schema.org/OutOfStock';

				$product_schema = [
					'@context'    => 'https://schema.org',
					'@type'       => 'Product',
					'name'        => $product->get_name(),
					'description' => $desc,
					'url'         => $og_url,
					'brand'       => [
						'@type' => 'Brand',
						'name'  => 'NeoLives Mart',
					],
				];
				if ( '' !== $og_image ) {
					$product_schema['image'] = [ $og_image ];
				}
				$sku = trim( (string) $product->get_sku() );
				if ( '' !== $sku ) {
					$product_schema['sku'] = $sku;
				}
				if ( '' !== $price_raw && is_numeric( $price_raw ) && (float) $price_raw > 0 ) {
					$product_schema['offers'] = [
						'@type'         => 'Offer',
						'price'         => number_format( (float) $price_raw, 2, '.', '' ),
						'priceCurrency' => function_exists( 'get_woocommerce_currency' ) ? get_woocommerce_currency() : 'INR',
						'availability'  => $availability,
						'url'           => $og_url,
					];
				}
				$rev_count = (int) $product->get_review_count();
				$rev_avg   = (float) $product->get_average_rating();
				if ( $rev_count > 0 && $rev_avg > 0 ) {
					$product_schema['aggregateRating'] = [
						'@type'       => 'AggregateRating',
						'ratingValue' => number_format( $rev_avg, 1, '.', '' ),
						'reviewCount' => $rev_count,
					];
				}
			}
		}
	} elseif ( function_exists( 'is_shop' ) && is_shop() && function_exists( 'wc_get_page_permalink' ) ) {
		$og_url = (string) wc_get_page_permalink( 'shop' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$term_link = get_term_link( $term );
			if ( ! is_wp_error( $term_link ) ) {
				$og_url = (string) $term_link;
			}
			$term_desc = neolife_seo_clean_text( (string) $term->description );
			if ( '' !== $term_desc ) {
				$desc = $term_desc;
			}
		}
	}

	?>
	<meta name="description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:site_name" content="<?php echo esc_attr( $site_name ); ?>">
	<meta property="og:type" content="<?php echo esc_attr( $og_type ); ?>">
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>">
	<meta property="og:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta property="og:url" content="<?php echo esc_url( $og_url ); ?>">
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>">
	<meta name="twitter:card" content="summary_large_image">
	<meta name="twitter:title" content="<?php echo esc_attr( $title ); ?>">
	<meta name="twitter:description" content="<?php echo esc_attr( $desc ); ?>">
	<meta name="twitter:image" content="<?php echo esc_url( $og_image ); ?>">
	<?php
	$org_schema = [
		'@context'  => 'https://schema.org',
		'@type'     => 'Organization',
		'name'      => 'NeoLives Mart',
		'legalName' => 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED',
		'url'       => $home_url,
		'logo'      => $logo_url,
		'taxID'     => '29AAMCN0647B1ZI',
		'identifier'=> 'U21003KA2026PTC227457',
		'telephone' => '+91-7353969969',
		'email'     => 'neolivesprivatelimited@gmail.com',
		'address'   => [
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje',
			'addressLocality' => 'Udupi',
			'addressRegion'   => 'Karnataka',
			'postalCode'      => '576101',
			'addressCountry'  => 'IN',
		],
	];
	$site_schema = [
		'@context'        => 'https://schema.org',
		'@type'           => 'WebSite',
		'name'            => $site_name,
		'url'             => $home_url,
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => add_query_arg( 's', '{search_term_string}', $home_url ),
			'query-input' => 'required name=search_term_string',
		],
	];
	$json_flags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $org_schema, $json_flags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
	<script type="application/ld+json"><?php echo wp_json_encode( $site_schema, $json_flags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
	<?php if ( null !== $product_schema ) : ?>
		<script type="application/ld+json"><?php echo wp_json_encode( $product_schema, $json_flags ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>
	<?php endif; ?>
	<?php
}
add_action( 'wp_head', 'neolife_output_seo_and_schema', 5 );
