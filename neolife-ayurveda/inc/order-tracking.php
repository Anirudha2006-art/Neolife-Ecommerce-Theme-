<?php
/**
 * NeoLives Mart — Order Tracking Reference & Shiprocket / Courier AWB Display
 *
 * Reads ONLY real, saved order tracking data from:
 *  - Theme admin meta box (_nl_tracking_id, _nl_courier_name, _nl_tracking_url)
 *  - Shiprocket for WooCommerce plugin order meta keys
 *  - WooCommerce Shipment Tracking / AST (_wc_shipment_tracking_items)
 *
 * Never fabricates fake courier AWB numbers. Always displays the real
 * WooCommerce Order Tracking Reference (#order_number) right after checkout,
 * and shows live AWB + tracking link automatically once saved or pushed by Shiprocket.
 *
 * @package NeoLife_Ayurveda
 * @version 2.20.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Retrieve real saved shipment tracking details for a WooCommerce order.
 *
 * @param WC_Order $order WooCommerce order object.
 * @return array{tracking_id: string, courier: string, tracking_url: string, shiprocket_order_id: string}
 */
function neolife_get_order_tracking_info( WC_Order $order ): array {
	$tracking_id         = '';
	$courier             = '';
	$tracking_url        = '';
	$shiprocket_order_id = '';

	$id_keys = [
		'_nl_tracking_id',
		'_shiprocket_awb',
		'shiprocket_awb',
		'_wc_shiprocket_awb',
		'_awb_number',
		'awb_number',
		'awb_code',
		'_tracking_number',
	];
	foreach ( $id_keys as $key ) {
		$val = trim( (string) $order->get_meta( $key, true ) );
		if ( '' !== $val ) {
			$tracking_id = sanitize_text_field( $val );
			break;
		}
	}

	$courier_keys = [
		'_nl_courier_name',
		'_shiprocket_courier_name',
		'shiprocket_courier_name',
		'courier_name',
		'_courier_name',
		'_tracking_provider',
	];
	foreach ( $courier_keys as $key ) {
		$val = trim( (string) $order->get_meta( $key, true ) );
		if ( '' !== $val ) {
			$courier = sanitize_text_field( $val );
			break;
		}
	}

	$url_keys = [
		'_nl_tracking_url',
		'_shiprocket_tracking_url',
		'shiprocket_tracking_url',
		'tracking_url',
		'_tracking_url',
	];
	foreach ( $url_keys as $key ) {
		$val = trim( (string) $order->get_meta( $key, true ) );
		if ( '' !== $val && ( str_starts_with( $val, 'https://' ) || str_starts_with( $val, 'http://' ) ) ) {
			$tracking_url = esc_url_raw( $val );
			break;
		}
	}

	$sr_id_keys = [ '_shiprocket_order_id', 'shiprocket_order_id', '_wc_shiprocket_order_id' ];
	foreach ( $sr_id_keys as $key ) {
		$val = trim( (string) $order->get_meta( $key, true ) );
		if ( '' !== $val ) {
			$shiprocket_order_id = sanitize_text_field( $val );
			break;
		}
	}

	// Fallback: check WooCommerce Shipment Tracking / AST serialized items array.
	if ( '' === $tracking_id ) {
		$ast_items = $order->get_meta( '_wc_shipment_tracking_items', true );
		if ( is_array( $ast_items ) && ! empty( $ast_items ) ) {
			$first = reset( $ast_items );
			if ( is_array( $first ) ) {
				if ( ! empty( $first['tracking_number'] ) ) {
					$tracking_id = sanitize_text_field( (string) $first['tracking_number'] );
				}
				if ( '' === $courier && ! empty( $first['tracking_provider'] ) ) {
					$courier = sanitize_text_field( (string) $first['tracking_provider'] );
				}
				if ( '' === $tracking_url && ! empty( $first['custom_tracking_link'] ) ) {
					$link = trim( (string) $first['custom_tracking_link'] );
					if ( str_starts_with( $link, 'https://' ) || str_starts_with( $link, 'http://' ) ) {
						$tracking_url = esc_url_raw( $link );
					}
				}
			}
		}
	}

	// If Shiprocket AWB is saved without an explicit URL, point to official Shiprocket tracking page.
	if ( '' !== $tracking_id && '' === $tracking_url && ( '' !== $shiprocket_order_id || false !== stripos( $courier, 'shiprocket' ) ) ) {
		$tracking_url = esc_url_raw( 'https://shiprocket.co/tracking/' . rawurlencode( $tracking_id ) );
	}

	return [
		'tracking_id'         => $tracking_id,
		'courier'             => $courier,
		'tracking_url'        => $tracking_url,
		'shiprocket_order_id' => $shiprocket_order_id,
	];
}

/**
 * Render the Order Reference & Shipment Tracking card on Thank You / Order View pages.
 */
function neolife_render_order_tracking_card( WC_Order $order ): void {
	$info         = neolife_get_order_tracking_info( $order );
	$order_number = $order->get_order_number();
	$tracking_url = home_url( '/order-tracking/' );
	$has_awb      = '' !== $info['tracking_id'];
	?>
	<section class="nl-tracking-card" aria-label="<?php esc_attr_e( 'Order & Shipment Tracking', 'neolife-ayurveda' ); ?>">
		<div class="nl-tracking-card__head">
			<div>
				<span class="nl-tracking-card__eyebrow"><?php esc_html_e( 'Dispatch & Tracking', 'neolife-ayurveda' ); ?></span>
				<h2 class="nl-tracking-card__title">
					<?php
					echo $has_awb
						? esc_html__( 'Your Shipment Is Trackable', 'neolife-ayurveda' )
						: esc_html__( 'Order Confirmed — Tracking Reference', 'neolife-ayurveda' );
					?>
				</h2>
			</div>
			<span class="nl-tracking-card__status<?php echo $has_awb ? ' is-ready' : ''; ?>">
				<?php echo $has_awb ? esc_html__( 'AWB Assigned', 'neolife-ayurveda' ) : esc_html__( 'Pending Dispatch', 'neolife-ayurveda' ); ?>
			</span>
		</div>

		<div class="nl-tracking-card__grid">
			<div class="nl-tracking-card__item">
				<span class="nl-tracking-card__label"><?php esc_html_e( 'Order Tracking Reference', 'neolife-ayurveda' ); ?></span>
				<strong class="nl-tracking-card__value nl-mono">#<?php echo esc_html( $order_number ); ?></strong>
			</div>

			<div class="nl-tracking-card__item">
				<span class="nl-tracking-card__label"><?php esc_html_e( 'Shipment Tracking ID (AWB)', 'neolife-ayurveda' ); ?></span>
				<?php if ( $has_awb ) : ?>
					<strong class="nl-tracking-card__value nl-mono"><?php echo esc_html( $info['tracking_id'] ); ?></strong>
				<?php else : ?>
					<span class="nl-tracking-card__pending">
						<?php esc_html_e( 'Will appear here once Shiprocket or our team dispatches your parcel.', 'neolife-ayurveda' ); ?>
					</span>
				<?php endif; ?>
			</div>

			<?php if ( '' !== $info['courier'] ) : ?>
				<div class="nl-tracking-card__item">
					<span class="nl-tracking-card__label"><?php esc_html_e( 'Courier Partner', 'neolife-ayurveda' ); ?></span>
					<strong class="nl-tracking-card__value"><?php echo esc_html( $info['courier'] ); ?></strong>
				</div>
			<?php endif; ?>
		</div>

		<div class="nl-tracking-card__actions">
			<?php if ( '' !== $info['tracking_url'] ) : ?>
				<a href="<?php echo esc_url( $info['tracking_url'] ); ?>" class="nl-btn nl-btn--gold nl-btn--sm" target="_blank" rel="noopener noreferrer">
					<?php esc_html_e( 'Track Live Package', 'neolife-ayurveda' ); ?> &rarr;
				</a>
			<?php endif; ?>
			<a href="<?php echo esc_url( $tracking_url ); ?>" class="nl-btn nl-btn--outline nl-btn--sm">
				<?php esc_html_e( 'Open Order Tracking Page', 'neolife-ayurveda' ); ?>
			</a>
		</div>
	</section>
	<?php
}

/**
 * Show tracking card immediately after order placement (Thank You page).
 */
function neolife_wc_thankyou_tracking_card( $order_id ): void {
	if ( ! $order_id ) {
		return;
	}
	$order = wc_get_order( (int) $order_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	neolife_render_order_tracking_card( $order );
}
add_action( 'woocommerce_thankyou', 'neolife_wc_thankyou_tracking_card', 18 );

/**
 * Show tracking card on My Account → View Order and Order Tracking lookup results.
 */
function neolife_wc_order_details_tracking_card( $order ): void {
	if ( is_wc_endpoint_url( 'order-received' ) ) {
		// Already rendered via woocommerce_thankyou hook to avoid duplicate box.
		return;
	}
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	neolife_render_order_tracking_card( $order );
}
add_action( 'woocommerce_order_details_after_order_table', 'neolife_wc_order_details_tracking_card', 12 );

/**
 * Include real AWB / Tracking ID (when assigned) inside WooCommerce customer emails.
 */
function neolife_wc_email_tracking_info( $order, bool $sent_to_admin, bool $plain_text ): void {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$info = neolife_get_order_tracking_info( $order );
	if ( '' === $info['tracking_id'] ) {
		return;
	}

	if ( $plain_text ) {
		echo "\n" . esc_html__( 'Shipment Tracking ID (AWB):', 'neolife-ayurveda' ) . ' ' . esc_html( $info['tracking_id'] ) . "\n";
		if ( '' !== $info['courier'] ) {
			echo esc_html__( 'Courier:', 'neolife-ayurveda' ) . ' ' . esc_html( $info['courier'] ) . "\n";
		}
		if ( '' !== $info['tracking_url'] ) {
			echo esc_html__( 'Track Package:', 'neolife-ayurveda' ) . ' ' . esc_url_raw( $info['tracking_url'] ) . "\n";
		}
		return;
	}

	echo '<div style="margin:18px 0;padding:14px 16px;border:1px solid #C6A45B;border-radius:6px;background:#F8F6EF;">';
	echo '<p style="margin:0 0 6px;font-weight:700;color:#073B2B;">' . esc_html__( 'Shipment Tracking Details', 'neolife-ayurveda' ) . '</p>';
	echo '<p style="margin:0;color:#202720;font-size:14px;">';
	echo '<strong>' . esc_html__( 'Tracking ID / AWB:', 'neolife-ayurveda' ) . '</strong> ' . esc_html( $info['tracking_id'] );
	if ( '' !== $info['courier'] ) {
		echo '<br><strong>' . esc_html__( 'Courier Partner:', 'neolife-ayurveda' ) . '</strong> ' . esc_html( $info['courier'] );
	}
	echo '</p>';
	if ( '' !== $info['tracking_url'] ) {
		echo '<p style="margin:10px 0 0;"><a href="' . esc_url( $info['tracking_url'] ) . '" style="display:inline-block;padding:8px 14px;background:#0C5138;color:#FFFFFF;text-decoration:none;border-radius:4px;font-size:13px;font-weight:600;">' . esc_html__( 'Track Live Package', 'neolife-ayurveda' ) . ' &rarr;</a></p>';
	}
	echo '</div>';
}
add_action( 'woocommerce_email_after_order_table', 'neolife_wc_email_tracking_info', 15, 3 );

/**
 * Add an admin Order Meta Box so store staff can enter or edit Shiprocket / Courier AWB anytime.
 * Supports both WooCommerce HPOS and classic shop_order screens.
 */
function neolife_register_order_tracking_metabox(): void {
	$screens = [ 'shop_order' ];
	if ( function_exists( 'wc_get_page_screen_id' ) ) {
		$hpos_screen = wc_get_page_screen_id( 'shop-order' );
		if ( is_string( $hpos_screen ) && '' !== $hpos_screen ) {
			$screens[] = $hpos_screen;
		}
	}
	foreach ( array_unique( $screens ) as $screen ) {
		add_meta_box(
			'nl_order_tracking_box',
			__( 'NeoLives — Shipment Tracking / Shiprocket AWB', 'neolife-ayurveda' ),
			'neolife_render_order_tracking_metabox',
			$screen,
			'side',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'neolife_register_order_tracking_metabox' );

/**
 * Render admin meta box fields.
 */
function neolife_render_order_tracking_metabox( $post_or_order ): void {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order );
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	wp_nonce_field( 'neolife_save_order_tracking', 'neolife_order_tracking_nonce' );
	$tracking_id  = (string) $order->get_meta( '_nl_tracking_id', true );
	$courier_name = (string) $order->get_meta( '_nl_courier_name', true );
	$tracking_url = (string) $order->get_meta( '_nl_tracking_url', true );
	$detected     = neolife_get_order_tracking_info( $order );
	?>
	<p>
		<label for="nl_tracking_id"><strong><?php esc_html_e( 'Tracking ID / AWB', 'neolife-ayurveda' ); ?></strong></label><br>
		<input type="text" id="nl_tracking_id" name="nl_tracking_id" value="<?php echo esc_attr( $tracking_id ); ?>" style="width:100%;" placeholder="<?php echo esc_attr( $detected['tracking_id'] ?: __( 'e.g. Shiprocket AWB', 'neolife-ayurveda' ) ); ?>">
	</p>
	<p>
		<label for="nl_courier_name"><strong><?php esc_html_e( 'Courier Partner', 'neolife-ayurveda' ); ?></strong></label><br>
		<input type="text" id="nl_courier_name" name="nl_courier_name" value="<?php echo esc_attr( $courier_name ); ?>" style="width:100%;" placeholder="<?php echo esc_attr( $detected['courier'] ?: __( 'e.g. Shiprocket / Delhivery', 'neolife-ayurveda' ) ); ?>">
	</p>
	<p>
		<label for="nl_tracking_url"><strong><?php esc_html_e( 'Live Tracking URL', 'neolife-ayurveda' ); ?></strong></label><br>
		<input type="url" id="nl_tracking_url" name="nl_tracking_url" value="<?php echo esc_attr( $tracking_url ); ?>" style="width:100%;" placeholder="https://shiprocket.co/tracking/...">
	</p>
	<p class="description">
		<?php esc_html_e( 'Shown automatically on Order Confirmation, My Account, Order Tracking, emails, and Payment Bill. Also auto-reads Shiprocket AWB keys when Shiprocket updates the order.', 'neolife-ayurveda' ); ?>
	</p>
	<?php
}

/**
 * Save admin meta box values safely for both HPOS and classic orders.
 */
function neolife_save_order_tracking_metabox( int $order_id ): void {
	if ( ! isset( $_POST['neolife_order_tracking_nonce'] ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( (string) $_POST['neolife_order_tracking_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'neolife_save_order_tracking' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_woocommerce' ) && ! current_user_can( 'edit_shop_orders' ) ) {
		return;
	}

	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}

	$tracking_id  = isset( $_POST['nl_tracking_id'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['nl_tracking_id'] ) ) : '';
	$courier_name = isset( $_POST['nl_courier_name'] ) ? sanitize_text_field( wp_unslash( (string) $_POST['nl_courier_name'] ) ) : '';
	$tracking_url = isset( $_POST['nl_tracking_url'] ) ? esc_url_raw( trim( wp_unslash( (string) $_POST['nl_tracking_url'] ) ) ) : '';

	if ( '' !== $tracking_id ) {
		$order->update_meta_data( '_nl_tracking_id', $tracking_id );
	} else {
		$order->delete_meta_data( '_nl_tracking_id' );
	}

	if ( '' !== $courier_name ) {
		$order->update_meta_data( '_nl_courier_name', $courier_name );
	} else {
		$order->delete_meta_data( '_nl_courier_name' );
	}

	if ( '' !== $tracking_url && ( str_starts_with( $tracking_url, 'https://' ) || str_starts_with( $tracking_url, 'http://' ) ) ) {
		$order->update_meta_data( '_nl_tracking_url', $tracking_url );
	} else {
		$order->delete_meta_data( '_nl_tracking_url' );
	}

	$order->save();
}
add_action( 'woocommerce_process_shop_order_meta', 'neolife_save_order_tracking_metabox', 20 );
