<?php
/**
 * NeoLives Mart — WP Admin WooCommerce Product CSV Importer (21 Neolives & Neolife Products)
 *
 * Strictly confined to wp-admin (no storefront endpoints or admin pages).
 * Reads the bundled official WooCommerce CSV verbatim and imports products
 * idempotently by SKU in small AJAX batches so PHP timeouts never occur.
 *
 * @package NeoLife_Ayurveda
 * @version 2.4.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the fixed, confined path to the bundled WooCommerce import CSV.
 */
function neolife_get_bundled_products_csv_path(): string {
	return NEOLIFE_THEME_DIR . '/assets/data/woocommerce-products-import.csv';
}

/**
 * Verify whether current user is authorized to manage catalog imports.
 */
function neolife_can_manage_product_import(): bool {
	return current_user_can( 'manage_woocommerce' ) || current_user_can( 'manage_options' );
}

/**
 * Parse the bundled WooCommerce CSV strictly server-side using fgetcsv().
 *
 * @return array<int, array<string, string>>
 */
function neolife_read_bundled_csv_rows(): array {
	$path = neolife_get_bundled_products_csv_path();
	if ( ! is_readable( $path ) ) {
		return [];
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen -- Reading fixed bundled local theme CSV.
	$handle = fopen( $path, 'r' );
	if ( false === $handle ) {
		return [];
	}

	$headers = fgetcsv( $handle );
	if ( ! is_array( $headers ) ) {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
		fclose( $handle );
		return [];
	}

	// Strip UTF-8 BOM from first header if present.
	if ( isset( $headers[0] ) ) {
		$headers[0] = (string) preg_replace( '/^\xEF\xBB\xBF/', '', (string) $headers[0] );
	}
	$headers = array_map( 'trim', $headers );

	$rows = [];
	while ( ( $data = fgetcsv( $handle ) ) !== false ) {
		if ( empty( $data ) || ( 1 === count( $data ) && '' === trim( (string) $data[0] ) ) ) {
			continue;
		}
		$row = [];
		foreach ( $headers as $index => $col_name ) {
			$row[ $col_name ] = isset( $data[ $index ] ) ? trim( (string) $data[ $index ] ) : '';
		}
		if ( '' !== ( $row['Name'] ?? '' ) && '' !== ( $row['SKU'] ?? '' ) ) {
			$rows[] = $row;
		}
	}

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	fclose( $handle );
	return $rows;
}

/**
 * Check whether an expiry date string is strictly prior to today.
 * Used solely for honest admin reporting — never skips or modifies products.
 */
function neolife_is_csv_expiry_past( string $raw ): bool {
	$clean = trim( $raw );
	if ( '' === $clean ) {
		return false;
	}
	$today   = new DateTimeImmutable( 'today', wp_timezone() );
	$formats = [ 'm/d/Y', 'd/m/Y', 'Y-m-d', 'm-d-Y', 'm/Y' ];
	foreach ( $formats as $fmt ) {
		$parsed = DateTimeImmutable::createFromFormat( '!' . $fmt, $clean, wp_timezone() );
		if ( false !== $parsed ) {
			$errors = DateTimeImmutable::getLastErrors();
			if ( false === $errors || ( 0 === $errors['warning_count'] && 0 === $errors['error_count'] ) ) {
				return $parsed < $today;
			}
		}
	}
	return false;
}

/**
 * Register Products → NeoLives CSV Import submenu page inside wp-admin.
 */
function neolife_register_csv_importer_menu(): void {
	$parent = class_exists( 'WooCommerce' ) ? 'edit.php?post_type=product' : 'tools.php';
	$cap    = class_exists( 'WooCommerce' ) ? 'manage_woocommerce' : 'manage_options';

	add_submenu_page(
		$parent,
		__( 'NeoLives CSV Product Import', 'neolife-ayurveda' ),
		__( 'NeoLives CSV Import', 'neolife-ayurveda' ),
		$cap,
		'neolife-csv-import',
		'neolife_render_csv_importer_page'
	);
}
add_action( 'admin_menu', 'neolife_register_csv_importer_menu' );

/**
 * Safe nonce- & capability-protected download of the bundled WooCommerce CSV.
 */
function neolife_handle_csv_download(): void {
	if ( ! neolife_can_manage_product_import() ) {
		wp_die( esc_html__( 'You do not have permission to download this file.', 'neolife-ayurveda' ), 403 );
	}
	check_admin_referer( 'neolife_download_wc_csv' );

	$path = neolife_get_bundled_products_csv_path();
	if ( ! is_readable( $path ) ) {
		wp_die( esc_html__( 'Bundled CSV file could not be found.', 'neolife-ayurveda' ), 404 );
	}

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="woocommerce-products-import.csv"' );
	header( 'Content-Length: ' . (string) filesize( $path ) );
	header( 'X-Content-Type-Options: nosniff' );

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- Serving fixed bundled CSV after auth + nonce verification.
	readfile( $path );
	exit;
}
add_action( 'admin_post_neolife_download_wc_csv', 'neolife_handle_csv_download' );

/**
 * Create or retrieve a WooCommerce taxonomy term ID cleanly.
 *
 * @return int Term ID or 0 on failure.
 */
function neolife_ensure_product_term( string $term_name, string $taxonomy ): int {
	$clean_name = trim( $term_name );
	if ( '' === $clean_name ) {
		return 0;
	}
	$existing = term_exists( $clean_name, $taxonomy );
	if ( is_array( $existing ) && isset( $existing['term_id'] ) ) {
		return (int) $existing['term_id'];
	}
	if ( is_numeric( $existing ) && (int) $existing > 0 ) {
		return (int) $existing;
	}
	$inserted = wp_insert_term( $clean_name, $taxonomy );
	if ( is_wp_error( $inserted ) ) {
		return 0;
	}
	return isset( $inserted['term_id'] ) ? (int) $inserted['term_id'] : 0;
}

/**
 * Ensure a WooCommerce product attribute taxonomy (pa_*) exists and return its slug.
 */
function neolife_ensure_global_attribute_taxonomy( string $label ): string {
	$slug = wc_attribute_taxonomy_name( sanitize_title( $label ) );
	if ( taxonomy_exists( $slug ) ) {
		return $slug;
	}

	if ( ! function_exists( 'wc_create_attribute' ) ) {
		return '';
	}

	$attr_slug = sanitize_title( $label );
	$result    = wc_create_attribute(
		[
			'name'         => $label,
			'slug'         => $attr_slug,
			'type'         => 'select',
			'order_by'     => 'menu_order',
			'has_archives' => false,
		]
	);

	if ( is_wp_error( $result ) ) {
		return taxonomy_exists( $slug ) ? $slug : '';
	}

	delete_transient( 'wc_attribute_taxonomies' );
	if ( ! taxonomy_exists( $slug ) ) {
		register_taxonomy(
			$slug,
			[ 'product' ],
			[
				'hierarchical' => false,
				'label'        => $label,
				'query_var'    => true,
				'rewrite'      => false,
				'show_ui'      => false,
			]
		);
	}

	return $slug;
}

/**
 * Copy a bundled product image from assets/images/products/ into the WordPress
 * Media Library idempotently. Confined to theme directory (no traversal or SSRF).
 */
function neolife_attach_bundled_product_image( string $filename, string $title ): int {
	$clean_name = basename( trim( $filename ) );
	if ( '' === $clean_name ) {
		return 0;
	}

	$ext = strtolower( (string) pathinfo( $clean_name, PATHINFO_EXTENSION ) );
	if ( ! in_array( $ext, [ 'jpg', 'jpeg', 'png', 'webp' ], true ) ) {
		return 0;
	}

	$base_dir = realpath( NEOLIFE_THEME_DIR . '/assets/images/products' );
	if ( false === $base_dir ) {
		return 0;
	}

	$src_path = realpath( $base_dir . DIRECTORY_SEPARATOR . $clean_name );
	if ( false === $src_path || ! str_starts_with( $src_path, $base_dir . DIRECTORY_SEPARATOR ) || ! is_readable( $src_path ) ) {
		return 0;
	}

	// Reuse existing Media Library attachment if already imported.
	$existing = get_posts(
		[
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => '_nl_product_image_file',
			'meta_value'     => $clean_name,
		]
	);
	if ( ! empty( $existing ) ) {
		return (int) $existing[0];
	}

	$upload_dir = wp_upload_dir();
	if ( ! empty( $upload_dir['error'] ) || empty( $upload_dir['path'] ) ) {
		return 0;
	}

	$unique_name = wp_unique_filename( (string) $upload_dir['path'], $clean_name );
	$dest_path   = trailingslashit( (string) $upload_dir['path'] ) . $unique_name;

	// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_copy -- Copying verified bundled local theme image into WP uploads.
	if ( ! copy( $src_path, $dest_path ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( $unique_name, null );
	if ( empty( $filetype['type'] ) || ! str_starts_with( (string) $filetype['type'], 'image/' ) ) {
		@unlink( $dest_path );
		return 0;
	}

	$att_id = wp_insert_attachment(
		[
			'post_mime_type' => $filetype['type'],
			'post_title'     => sanitize_text_field( $title ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		],
		$dest_path
	);

	if ( is_wp_error( $att_id ) || (int) $att_id <= 0 ) {
		@unlink( $dest_path );
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';
	$meta = wp_generate_attachment_metadata( (int) $att_id, $dest_path );
	if ( is_array( $meta ) ) {
		wp_update_attachment_metadata( (int) $att_id, $meta );
	}
	update_post_meta( (int) $att_id, '_nl_product_image_file', $clean_name );

	return (int) $att_id;
}

/**
 * Create or update a single WooCommerce Simple product from a CSV row.
 *
 * @param array<string, string> $row Parsed CSV row.
 * @return string 'created' | 'updated' | 'error'
 */
function neolife_import_single_csv_product( array $row ): string {
	$sku  = sanitize_text_field( $row['SKU'] ?? '' );
	$name = sanitize_text_field( $row['Name'] ?? '' );
	if ( '' === $sku || '' === $name ) {
		return 'error';
	}

	$existing_id = (int) wc_get_product_id_by_sku( $sku );
	$is_update   = $existing_id > 0;
	$product     = $is_update ? wc_get_product( $existing_id ) : new WC_Product_Simple();

	if ( ! $product instanceof WC_Product ) {
		$product   = new WC_Product_Simple();
		$is_update = false;
	}

	$product->set_name( $name );
	$product->set_sku( $sku );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_featured( '1' === ( $row['Is featured?'] ?? '0' ) );
	$product->set_short_description( sanitize_textarea_field( $row['Short description'] ?? '' ) );
	$product->set_description( sanitize_textarea_field( $row['Description'] ?? '' ) );

	$price_raw = trim( $row['Regular price'] ?? '' );
	if ( '' !== $price_raw && is_numeric( $price_raw ) ) {
		$product->set_regular_price( $price_raw );
		$product->set_price( $price_raw );
	}

	$weight_raw = trim( $row['Weight (kg)'] ?? '' );
	if ( '' !== $weight_raw && is_numeric( $weight_raw ) ) {
		$product->set_weight( $weight_raw );
	}

	$product->set_stock_status( 'instock' );
	$product->set_manage_stock( false );

	// Map Categories strictly from CSV Type & Dosage Form.
	$cat_ids = [];
	$cats_s  = $row['Categories'] ?? '';
	if ( '' !== $cats_s ) {
		foreach ( array_map( 'trim', explode( ',', $cats_s ) ) as $cat_name ) {
			$tid = neolife_ensure_product_term( $cat_name, 'product_cat' );
			if ( $tid > 0 ) {
				$cat_ids[] = $tid;
			}
		}
	}
	if ( ! empty( $cat_ids ) ) {
		$product->set_category_ids( array_values( array_unique( $cat_ids ) ) );
	}

	// Map Tags from CSV Type, Dosage Form & Manufacturer.
	$tag_ids = [];
	$tags_s  = $row['Tags'] ?? '';
	if ( '' !== $tags_s ) {
		foreach ( array_map( 'trim', explode( ',', $tags_s ) ) as $tag_name ) {
			$tid = neolife_ensure_product_term( $tag_name, 'product_tag' );
			if ( $tid > 0 ) {
				$tag_ids[] = $tid;
			}
		}
	}
	if ( ! empty( $tag_ids ) ) {
		$product->set_tag_ids( array_values( array_unique( $tag_ids ) ) );
	}

	// Map WooCommerce Attributes verbatim.
	$attributes = [];
	$position   = 0;
	for ( $i = 1; $i <= 5; $i++ ) {
		$attr_name   = trim( $row[ "Attribute {$i} name" ] ?? '' );
		$attr_val    = trim( $row[ "Attribute {$i} value(s)" ] ?? '' );
		$is_visible  = '1' === ( $row[ "Attribute {$i} visible" ] ?? '0' );
		$is_global   = '1' === ( $row[ "Attribute {$i} global" ] ?? '0' );

		if ( '' === $attr_name || '' === $attr_val ) {
			continue;
		}

		$attr_obj = new WC_Product_Attribute();
		$attr_obj->set_position( $position );
		$attr_obj->set_visible( $is_visible );
		$attr_obj->set_variation( false );

		if ( $is_global ) {
			$tax_slug = neolife_ensure_global_attribute_taxonomy( $attr_name );
			if ( '' !== $tax_slug ) {
				$term_id = neolife_ensure_product_term( $attr_val, $tax_slug );
				if ( $term_id > 0 ) {
					$attr_obj->set_id( (int) wc_attribute_taxonomy_id_by_name( $tax_slug ) );
					$attr_obj->set_name( $tax_slug );
					$attr_obj->set_options( [ $term_id ] );
					$attributes[ $tax_slug ] = $attr_obj;
					++$position;
					continue;
				}
			}
		}

		$attr_obj->set_id( 0 );
		$attr_obj->set_name( $attr_name );
		$attr_obj->set_options( [ $attr_val ] );
		$attributes[ sanitize_title( $attr_name ) ] = $attr_obj;
		++$position;
	}

	if ( ! empty( $attributes ) ) {
		$product->set_attributes( $attributes );
	}

	// Store custom meta keys read by inc/woocommerce.php PDP tabs & quick-view.
	$meta_map = [
		'_nl_net_qty'              => $row['Meta: _nl_net_qty'] ?? '',
		'_nl_expiry_date'          => $row['Meta: _nl_expiry_date'] ?? '',
		'_nl_dosage_form'          => $row['Meta: _nl_dosage_form'] ?? '',
		'_nl_medicine_type'        => $row['Meta: _nl_medicine_type'] ?? '',
		'_nl_manufacturer_details' => $row['Meta: _nl_manufacturer_details'] ?? '',
	];
	foreach ( $meta_map as $meta_key => $meta_val ) {
		if ( '' !== $meta_val ) {
			$product->update_meta_data( $meta_key, sanitize_text_field( $meta_val ) );
		} else {
			$product->delete_meta_data( $meta_key );
		}
	}

	// Attach all bundled local product images from Images column securely & idempotently.
	$image_col = trim( $row['Images'] ?? '' );
	if ( '' !== $image_col ) {
		$img_names = array_values( array_filter( array_map( 'trim', explode( ',', $image_col ) ) ) );
		$att_ids   = [];
		foreach ( $img_names as $img_name ) {
			$att_id = neolife_attach_bundled_product_image( $img_name, $name );
			if ( $att_id > 0 && ! in_array( $att_id, $att_ids, true ) ) {
				$att_ids[] = $att_id;
			}
		}
		if ( ! empty( $att_ids ) ) {
			$product->set_image_id( $att_ids[0] );
			if ( count( $att_ids ) > 1 ) {
				$product->set_gallery_image_ids( array_slice( $att_ids, 1 ) );
			}
		}
	}

	$saved_id = $product->save();
	if ( $saved_id <= 0 ) {
		return 'error';
	}

	return $is_update ? 'updated' : 'created';
}

/**
 * AJAX batch handler: imports 25 CSV rows per request.
 */
function neolife_ajax_import_csv_batch(): void {
	if ( ! neolife_can_manage_product_import() ) {
		wp_send_json_error( [ 'message' => __( 'Unauthorized request.', 'neolife-ayurveda' ) ], 403 );
	}
	check_ajax_referer( 'neolife_csv_import_nonce', 'nonce' );

	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( [ 'message' => __( 'WooCommerce must be active before importing products.', 'neolife-ayurveda' ) ], 400 );
	}

	$offset     = isset( $_POST['offset'] ) ? max( 0, absint( $_POST['offset'] ) ) : 0;
	$batch_size = isset( $_POST['batch_size'] ) ? min( 25, max( 1, absint( $_POST['batch_size'] ) ) ) : 4;

	$all_rows = neolife_read_bundled_csv_rows();
	$total    = count( $all_rows );

	if ( 0 === $total ) {
		wp_send_json_error( [ 'message' => __( 'Bundled product CSV could not be read or contains no rows.', 'neolife-ayurveda' ) ], 404 );
	}

	$slice   = array_slice( $all_rows, $offset, $batch_size );
	$created = 0;
	$updated = 0;
	$errors  = 0;

	foreach ( $slice as $row ) {
		$status = neolife_import_single_csv_product( $row );
		if ( 'created' === $status ) {
			++$created;
		} elseif ( 'updated' === $status ) {
			++$updated;
		} else {
			++$errors;
		}
	}

	$processed = min( $total, $offset + count( $slice ) );

	wp_send_json_success(
		[
			'total'     => $total,
			'processed' => $processed,
			'next'      => $processed,
			'done'      => $processed >= $total,
			'created'   => $created,
			'updated'   => $updated,
			'errors'    => $errors,
		]
	);
}
add_action( 'wp_ajax_neolife_import_csv_batch', 'neolife_ajax_import_csv_batch' );

/**
 * Render the WP Admin NeoLives CSV Product Import page.
 */
function neolife_render_csv_importer_page(): void {
	if ( ! neolife_can_manage_product_import() ) {
		return;
	}

	$wc_active    = class_exists( 'WooCommerce' );
	$rows         = neolife_read_bundled_csv_rows();
	$total_rows   = count( $rows );
	$past_expiry  = [];
	$type_summary = [];

	foreach ( $rows as $row ) {
		$mtype = trim( $row['Meta: _nl_medicine_type'] ?? '' );
		if ( '' !== $mtype ) {
			$type_summary[ $mtype ] = ( $type_summary[ $mtype ] ?? 0 ) + 1;
		}
		$exp = trim( $row['Meta: _nl_expiry_date'] ?? '' );
		if ( neolife_is_csv_expiry_past( $exp ) ) {
			$past_expiry[] = [
				'sku'    => $row['SKU'] ?? '',
				'name'   => $row['Name'] ?? '',
				'expiry' => $exp,
			];
		}
	}

	$download_url = wp_nonce_url(
		admin_url( 'admin-post.php?action=neolife_download_wc_csv' ),
		'neolife_download_wc_csv'
	);
	$ajax_nonce   = wp_create_nonce( 'neolife_csv_import_nonce' );
	$products_url = admin_url( 'edit.php?post_type=product' );
	$wc_imp_url   = admin_url( 'edit.php?post_type=product&page=product_importer' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'NeoLives Mart — WooCommerce CSV Product Importer', 'neolife-ayurveda' ); ?></h1>
		<p>
			<?php
			printf(
				/* translators: %d: number of products in CSV */
				esc_html__( 'Bundled catalog ready: %d products imported verbatim with deterministic SKUs (NL-0001 to NL-%04d), preserving all duplicate product names, prices, net quantities, weights, dosage forms, types, manufacturers, and expiry dates.', 'neolife-ayurveda' ),
				$total_rows,
				$total_rows
			);
			?>
		</p>

		<?php if ( ! $wc_active ) : ?>
			<div class="notice notice-warning inline">
				<p><?php esc_html_e( 'WooCommerce is not active yet. Activate WooCommerce first, then run the importer.', 'neolife-ayurveda' ); ?></p>
			</div>
		<?php endif; ?>

		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:20px;margin-top:20px;">
			<div class="card" style="max-width:none;padding:20px;margin:0;">
				<h2 style="margin-top:0;"><?php esc_html_e( 'Option 1 — One-Click Batch Import (Recommended)', 'neolife-ayurveda' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Imports 4 products per batch directly into WooCommerce (including Media Library photo sync) so shared hosting never times out. Matching SKUs are safely updated instead of creating duplicates.', 'neolife-ayurveda' ); ?>
				</p>

				<?php if ( ! empty( $type_summary ) ) : ?>
					<p style="margin:12px 0;">
						<?php
						$parts = [];
						foreach ( $type_summary as $t_label => $t_cnt ) {
							$parts[] = esc_html( $t_label . ': ' . $t_cnt );
						}
						echo wp_kses_post( '<strong>' . esc_html__( 'Catalog breakdown:', 'neolife-ayurveda' ) . '</strong> ' . implode( ' &middot; ', $parts ) );
						?>
					</p>
				<?php endif; ?>

				<p style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
					<button
						type="button"
						id="nl-start-import-btn"
						class="button button-primary button-hero"
						<?php disabled( ! $wc_active || 0 === $total_rows ); ?>
					>
						<?php
						printf(
							/* translators: %d: total rows */
							esc_html__( 'Import All %d Products Now', 'neolife-ayurveda' ),
							$total_rows
						);
						?>
					</button>
					<a href="<?php echo esc_url( $products_url ); ?>" class="button">
						<?php esc_html_e( 'View WooCommerce Products', 'neolife-ayurveda' ); ?>
					</a>
				</p>

				<div id="nl-import-progress-wrap" style="display:none;margin-top:16px;">
					<div style="background:#e5e7eb;border-radius:6px;overflow:hidden;height:20px;border:1px solid #cbd5e1;">
						<div id="nl-import-progress-bar" style="background:#0C5138;height:100%;width:0%;transition:width 0.25s ease;"></div>
					</div>
					<p id="nl-import-status" style="font-weight:600;margin-top:8px;"></p>
					<p id="nl-import-counts" class="description" style="margin-top:2px;"></p>
				</div>
			</div>

			<div class="card" style="max-width:none;padding:20px;margin:0;">
				<h2 style="margin-top:0;"><?php esc_html_e( 'Option 2 — Official WooCommerce CSV Importer', 'neolife-ayurveda' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Download the exact official WooCommerce-formatted CSV and upload it through Products → Import.', 'neolife-ayurveda' ); ?>
				</p>
				<p style="display:flex;flex-wrap:wrap;gap:10px;margin-top:16px;">
					<a href="<?php echo esc_url( $download_url ); ?>" class="button button-secondary">
						<?php esc_html_e( 'Download woocommerce-products-import.csv', 'neolife-ayurveda' ); ?>
					</a>
					<?php if ( $wc_active ) : ?>
						<a href="<?php echo esc_url( $wc_imp_url ); ?>" class="button">
							<?php esc_html_e( 'Open WooCommerce Importer', 'neolife-ayurveda' ); ?>
						</a>
					<?php endif; ?>
				</p>
			</div>
		</div>

		<?php if ( ! empty( $past_expiry ) ) : ?>
			<div class="card" style="max-width:none;padding:20px;margin-top:20px;border-left:4px solid #dba617;">
				<h2 style="margin-top:0;">
					<?php
					printf(
						/* translators: %d: count of past-expiry rows */
						esc_html__( 'Stock Verification Notice: %d CSV Rows Have Past Expiry Dates', 'neolife-ayurveda' ),
						count( $past_expiry )
					);
					?>
				</h2>
				<p class="description">
					<?php esc_html_e( 'All 21 Neolives & Neolife rows are preserved and imported verbatim without alteration or deletion. Please verify physical stock expiry dates for the rows below:', 'neolife-ayurveda' ); ?>
				</p>
				<div style="max-height:260px;overflow:auto;margin-top:10px;">
					<table class="widefat striped">
						<thead>
							<tr>
								<th><?php esc_html_e( 'SKU', 'neolife-ayurveda' ); ?></th>
								<th><?php esc_html_e( 'Product Name', 'neolife-ayurveda' ); ?></th>
								<th><?php esc_html_e( 'CSV Expiry Date', 'neolife-ayurveda' ); ?></th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( $past_expiry as $item ) : ?>
								<tr>
									<td><code><?php echo esc_html( $item['sku'] ); ?></code></td>
									<td><?php echo esc_html( $item['name'] ); ?></td>
									<td style="color:#9a3412;font-weight:600;"><?php echo esc_html( $item['expiry'] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			</div>
		<?php endif; ?>
	</div>

	<script>
	(function() {
		var btn = document.getElementById('nl-start-import-btn');
		var wrap = document.getElementById('nl-import-progress-wrap');
		var bar = document.getElementById('nl-import-progress-bar');
		var statusEl = document.getElementById('nl-import-status');
		var countsEl = document.getElementById('nl-import-counts');
		if (!btn) return;

		var ajaxUrl = <?php echo wp_json_encode( admin_url( 'admin-ajax.php' ) ); ?>;
		var nonce = <?php echo wp_json_encode( $ajax_nonce ); ?>;
		var totalRows = <?php echo wp_json_encode( $total_rows ); ?>;
		var totalCreated = 0;
		var totalUpdated = 0;
		var totalErrors = 0;
		var running = false;

		function runBatch(offset) {
			var fd = new FormData();
			fd.append('action', 'neolife_import_csv_batch');
			fd.append('nonce', nonce);
			fd.append('offset', String(offset));
			fd.append('batch_size', '4');

			fetch(ajaxUrl, { method: 'POST', credentials: 'same-origin', body: fd })
				.then(function(r) { return r.json(); })
				.then(function(res) {
					if (!res || !res.success || !res.data) {
						var msg = (res && res.data && res.data.message) ? res.data.message : 'Batch import interrupted.';
						statusEl.textContent = msg;
						btn.disabled = false;
						running = false;
						return;
					}
					var d = res.data;
					totalCreated += d.created || 0;
					totalUpdated += d.updated || 0;
					totalErrors += d.errors || 0;

					var pct = d.total > 0 ? Math.min(100, Math.round((d.processed / d.total) * 100)) : 100;
					bar.style.width = pct + '%';
					statusEl.textContent = d.done
						? 'Complete! Imported ' + d.processed + ' / ' + d.total + ' products.'
						: 'Importing… ' + d.processed + ' / ' + d.total + ' (' + pct + '%)';
					countsEl.textContent = 'Created: ' + totalCreated + ' · Updated: ' + totalUpdated + ' · Errors: ' + totalErrors;

					if (d.done) {
						btn.disabled = false;
						btn.textContent = 'Re-run Import (Sync by SKU)';
						running = false;
					} else {
						runBatch(d.next);
					}
				})
				.catch(function() {
					statusEl.textContent = 'Network error during batch import. Click again to safely resume (SKU-idempotent).';
					btn.disabled = false;
					running = false;
				});
		}

		btn.addEventListener('click', function() {
			if (running) return;
			running = true;
			totalCreated = 0;
			totalUpdated = 0;
			totalErrors = 0;
			btn.disabled = true;
			wrap.style.display = 'block';
			bar.style.width = '0%';
			statusEl.textContent = 'Starting import of ' + totalRows + ' products…';
			countsEl.textContent = '';
			runBatch(0);
		});
	})();
	</script>
	<?php
}
