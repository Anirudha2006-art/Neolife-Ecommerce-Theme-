<?php
/**
 * Branded Printable Payment Bill / Order Receipt (WooCommerce)
 *
 * Provides a standalone, A4 print-ready Payment Bill with the deep-emerald and
 * gold Neolives Mart letterhead, circular Neolives logo, itemized WooCommerce
 * order table, INR amount in words (Indian numbering), and statutory details
 * read exclusively from non-empty, verified WP Admin Legal & Policies settings.
 *
 * Zero fabricated GSTIN, CIN, drug licence, address, email, or phone values.
 *
 * @package NeoLife_Ayurveda
 * @version 2.10.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Strip whitespace and reject unfilled [PLACEHOLDER] tokens.
 */
function neolife_invoice_clean_value( string $raw ): string {
	$val = trim( $raw );
	if ( '' === $val ) {
		return '';
	}
	if ( str_starts_with( $val, '[' ) && str_ends_with( $val, ']' ) ) {
		return '';
	}
	return $val;
}

/**
 * Convert two-digit integer (0-99) to English words.
 */
function neolife_invoice_two_digits( int $n ): string {
	$ones = [
		'', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
		'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
		'Seventeen', 'Eighteen', 'Nineteen',
	];
	$tens = [ '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety' ];

	if ( $n < 20 ) {
		return $ones[ $n ] ?? '';
	}
	$t = intdiv( $n, 10 );
	$o = $n % 10;
	return trim( ( $tens[ $t ] ?? '' ) . ( $o > 0 ? ' ' . ( $ones[ $o ] ?? '' ) : '' ) );
}

/**
 * Convert three-digit integer (0-999) to English words.
 */
function neolife_invoice_three_digits( int $n ): string {
	$ones = [
		'', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
	];
	$h   = intdiv( $n, 100 );
	$rem = $n % 100;
	if ( 0 === $h ) {
		return neolife_invoice_two_digits( $rem );
	}
	return trim( ( $ones[ $h ] ?? '' ) . ' Hundred' . ( $rem > 0 ? ' ' . neolife_invoice_two_digits( $rem ) : '' ) );
}

/**
 * Format an INR amount in Indian numbering words (Crore / Lakh / Thousand / Rupees / Paise).
 */
function neolife_invoice_amount_in_words( float $amount ): string {
	$safe   = max( 0.0, $amount );
	$rupees = (int) floor( $safe );
	$paise  = (int) round( ( $safe - $rupees ) * 100 );

	if ( 0 === $rupees && 0 === $paise ) {
		return 'Zero Rupees Only';
	}

	$parts = [];
	$rem   = $rupees;

	$crores = intdiv( $rem, 10000000 );
	if ( $crores > 0 ) {
		$parts[] = neolife_invoice_three_digits( $crores ) . ' Crore';
		$rem    %= 10000000;
	}

	$lakhs = intdiv( $rem, 100000 );
	if ( $lakhs > 0 ) {
		$parts[] = neolife_invoice_two_digits( $lakhs ) . ' Lakh';
		$rem    %= 100000;
	}

	$thousands = intdiv( $rem, 1000 );
	if ( $thousands > 0 ) {
		$parts[] = neolife_invoice_two_digits( $thousands ) . ' Thousand';
		$rem    %= 1000;
	}

	if ( $rem > 0 ) {
		$parts[] = neolife_invoice_three_digits( $rem );
	}

	$rupee_text = ! empty( $parts ) ? implode( ' ', $parts ) . ( 1 === $rupees ? ' Rupee' : ' Rupees' ) : '';
	$paise_text = $paise > 0 ? neolife_invoice_two_digits( $paise ) . ' Paise' : '';

	if ( '' !== $rupee_text && '' !== $paise_text ) {
		return $rupee_text . ' and ' . $paise_text . ' Only';
	}
	if ( '' !== $rupee_text ) {
		return $rupee_text . ' Only';
	}
	return $paise_text . ' Only';
}

/**
 * Format numeric money cleanly using the order's currency symbol.
 */
function neolife_invoice_format_money( float $amount, WC_Order $order ): string {
	$currency = $order->get_currency();
	$symbol   = 'INR' === $currency ? '₹' : html_entity_decode( get_woocommerce_currency_symbol( $currency ), ENT_QUOTES, 'UTF-8' );
	$decimals = ( floor( $amount ) === $amount ) ? 2 : 2;
	return $symbol . number_format( $amount, $decimals, '.', ',' );
}

/**
 * Build the signed invoice URL for a WooCommerce order.
 */
function neolife_get_invoice_url( WC_Order $order ): string {
	return add_query_arg(
		[
			'nl_invoice' => $order->get_id(),
			'key'        => $order->get_order_key(),
		],
		home_url( '/' )
	);
}

/**
 * Verify whether the current visitor may view an order's payment bill.
 */
function neolife_current_visitor_can_view_invoice( WC_Order $order, string $provided_key ): bool {
	if ( current_user_can( 'manage_woocommerce' ) || current_user_can( 'manage_options' ) ) {
		return true;
	}

	if ( '' !== $provided_key && hash_equals( $order->get_order_key(), $provided_key ) ) {
		return true;
	}

	if ( is_user_logged_in() ) {
		$current_uid  = get_current_user_id();
		$customer_uid = (int) $order->get_customer_id();
		if ( $current_uid > 0 && $customer_uid === $current_uid ) {
			return true;
		}
	}

	return false;
}

/**
 * Render a standalone branded A4 HTML Payment Bill when ?nl_invoice=<id> is requested.
 */
function neolife_maybe_render_branded_invoice(): void {
	if ( ! isset( $_GET['nl_invoice'] ) || ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Protected by order_key hash_equals, ownership, or admin capability check.
	$order_id = absint( wp_unslash( $_GET['nl_invoice'] ) );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$provided_key = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( (string) $_GET['key'] ) ) : '';

	if ( $order_id <= 0 ) {
		wp_die( esc_html__( 'Invalid order reference.', 'neolife-ayurveda' ), esc_html__( 'Payment Bill', 'neolife-ayurveda' ), [ 'response' => 400 ] );
	}

	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		wp_die( esc_html__( 'Order not found.', 'neolife-ayurveda' ), esc_html__( 'Payment Bill', 'neolife-ayurveda' ), [ 'response' => 404 ] );
	}

	if ( ! neolife_current_visitor_can_view_invoice( $order, $provided_key ) ) {
		wp_die( esc_html__( 'You do not have permission to view this payment bill.', 'neolife-ayurveda' ), esc_html__( 'Access Denied', 'neolife-ayurveda' ), [ 'response' => 403 ] );
	}

	nocache_headers();
	header( 'X-Robots-Tag: noindex, nofollow', true );
	header( 'Content-Type: text/html; charset=utf-8' );

	// Collect ONLY verified, non-empty, non-placeholder company/statutory details.
	$legal_raw = function_exists( 'neolife_get_legal_settings' ) ? neolife_get_legal_settings() : [];
	$clean     = static function ( string $key ) use ( $legal_raw ): string {
		return isset( $legal_raw[ $key ] ) ? neolife_invoice_clean_value( (string) $legal_raw[ $key ] ) : '';
	};

	$brand_name     = $clean( 'brand_name' ) ?: 'NeoLives Mart';
	$legal_name     = $clean( 'legal_business_name' ) ?: 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED';
	$website_url    = $clean( 'website_url' ) ?: home_url( '/' );
	$cin            = $clean( 'cin_number' );
	$gstin          = $clean( 'gstin_number' );
	$pan            = $clean( 'pan_number' );
	$tan            = $clean( 'tan_number' );
	$udyam          = $clean( 'udyam_number' );
	$licence        = $clean( 'drug_licence_info' );
	$reg_address    = $clean( 'registered_office_address' );
	$biz_address    = $clean( 'principal_business_address' );
	$support_email  = $clean( 'support_email' );
	$support_phone  = $clean( 'support_phone' );

	$logo_url       = trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/neolives-logo.jpg';
	$order_number   = $order->get_order_number();
	$created_date   = $order->get_date_created();
	$date_display   = $created_date ? $created_date->date_i18n( 'd M Y, h:i A' ) : '';
	$paid_date      = $order->get_date_paid();
	$status_slug    = $order->get_status();
	$status_label   = wc_get_order_status_name( $status_slug );
	$payment_title  = $order->get_payment_method_title() ?: __( 'Standard Checkout', 'neolife-ayurveda' );
	$txn_id         = $order->get_transaction_id();
	$tracking_info  = function_exists( 'neolife_get_order_tracking_info' )
		? neolife_get_order_tracking_info( $order )
		: [ 'tracking_id' => '', 'courier' => '', 'tracking_url' => '', 'shiprocket_order_id' => '' ];
	$doc_title      = '' !== $gstin ? __( 'Tax Invoice / Payment Bill', 'neolife-ayurveda' ) : __( 'Order Bill / Receipt', 'neolife-ayurveda' );

	$billing_addr   = $order->get_formatted_billing_address();
	$shipping_addr  = $order->get_formatted_shipping_address();
	$billing_email  = $order->get_billing_email();
	$billing_phone  = $order->get_billing_phone();

	$subtotal       = (float) $order->get_subtotal();
	$discount       = (float) $order->get_discount_total();
	$shipping_total = (float) $order->get_shipping_total();
	$tax_total      = (float) $order->get_total_tax();
	$grand_total    = (float) $order->get_total();
	$fees           = $order->get_fees();
	$coupons        = $order->get_coupon_codes();
	$is_inr         = 'INR' === $order->get_currency();
	$total_qty      = 0;

	$is_paid        = null !== $paid_date || in_array( $status_slug, [ 'processing', 'completed' ], true );
	$is_cancelled   = in_array( $status_slug, [ 'cancelled', 'refunded', 'failed' ], true );
	$banner_class   = $is_cancelled ? 'status-warn' : ( $is_paid ? 'status-paid' : 'status-pending' );
	?>
<!doctype html>
<html lang="<?php echo esc_attr( str_replace( '_', '-', get_locale() ) ); ?>">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title><?php echo esc_html( sprintf( '%s #%s — %s', $doc_title, $order_number, $brand_name ) ); ?></title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Cormorant+Garamond:wght@600;700&family=Noto+Sans+Kannada:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
	<style>
		:root {
			--nl-deep: #073B2B;
			--nl-deep-dark: #05291E;
			--nl-forest: #0C5138;
			--nl-emerald: #0F6A48;
			--nl-gold: #C6A45B;
			--nl-gold-light: #E2C785;
			--nl-ivory: #F8F6EF;
			--nl-stripe: #FAF8F0;
			--nl-border: #DFD9C9;
			--nl-muted: #556157;
			--nl-text: #202720;
		}
		* { box-sizing: border-box; }
		body {
			margin: 0;
			padding: 24px 16px 40px;
			background: #EFECE3;
			color: var(--nl-text);
			font-family: 'Plus Jakarta Sans', 'Noto Sans Kannada', system-ui, -apple-system, sans-serif;
			font-size: 13px;
			line-height: 1.5;
			-webkit-font-smoothing: antialiased;
		}
		.toolbar {
			max-width: 820px;
			margin: 0 auto 14px;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
		}
		.toolbar-note {
			font-size: 12px;
			color: var(--nl-muted);
		}
		.toolbar-actions {
			display: flex;
			gap: 8px;
		}
		.btn {
			appearance: none;
			border: 1px solid var(--nl-border);
			background: #FFFFFF;
			color: var(--nl-deep);
			font-family: inherit;
			font-size: 12px;
			font-weight: 600;
			padding: 9px 16px;
			cursor: pointer;
			text-decoration: none;
			display: inline-flex;
			align-items: center;
			gap: 6px;
		}
		.btn-primary {
			background: var(--nl-forest);
			border-color: var(--nl-forest);
			color: #FFFFFF;
		}
		.btn-primary:hover { background: var(--nl-deep); }
		.sheet {
			max-width: 820px;
			margin: 0 auto;
			background: #FFFFFF;
			border: 1px solid var(--nl-border);
			box-shadow: 0 22px 55px rgba(7, 59, 43, 0.14);
			overflow: hidden;
		}
		.gold-bar-top {
			height: 6px;
			background: linear-gradient(90deg, #9E7C35 0%, #DFC27C 50%, #9E7C35 100%);
		}
		.letterhead {
			position: relative;
			background: linear-gradient(135deg, #05291E 0%, #073B2B 55%, #0F6A48 100%);
			color: #FFFFFF;
			padding: 26px 32px;
			overflow: hidden;
		}
		.letterhead::before,
		.letterhead::after {
			content: '';
			position: absolute;
			border-radius: 999px;
			border: 1px solid rgba(198, 164, 91, 0.2);
			pointer-events: none;
		}
		.letterhead::before { width: 230px; height: 230px; right: -70px; top: -80px; }
		.letterhead::after { width: 150px; height: 150px; right: -30px; top: -40px; }
		.lh-grid {
			position: relative;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 20px;
		}
		.brand {
			display: flex;
			align-items: center;
			gap: 16px;
		}
		.logo-ring {
			width: 74px;
			height: 74px;
			border-radius: 999px;
			padding: 2.5px;
			background: linear-gradient(135deg, #E2C785, #C6A45B, #8E6E2B);
			flex-shrink: 0;
			box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
		}
		.logo-ring img {
			width: 100%;
			height: 100%;
			border-radius: 999px;
			object-fit: cover;
			display: block;
			background: #FFFFFF;
		}
		.eyebrow {
			margin: 0;
			font-size: 10px;
			letter-spacing: 0.24em;
			text-transform: uppercase;
			color: var(--nl-gold-light);
			font-weight: 600;
		}
		.wordmark {
			margin: 2px 0 0;
			font-family: 'Algerian', 'Cinzel', Georgia, serif;
			font-size: 24px;
			letter-spacing: 0.06em;
			line-height: 1.15;
			color: #FFFFFF;
		}
		.legal-name {
			margin: 3px 0 0;
			font-size: 12px;
			font-weight: 600;
			color: #DCECE3;
		}
		.legal-meta {
			margin: 2px 0 0;
			font-size: 11px;
			color: #BED9CA;
		}
		.doc-box {
			text-align: right;
		}
		.doc-label {
			display: inline-block;
			padding: 4px 10px;
			border: 1px solid rgba(226, 199, 133, 0.55);
			background: rgba(198, 164, 91, 0.18);
			font-size: 10px;
			letter-spacing: 0.2em;
			text-transform: uppercase;
			font-weight: 700;
			color: #F4E2B2;
		}
		.doc-no {
			margin-top: 8px;
			font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
			font-size: 18px;
			font-weight: 700;
			letter-spacing: 0.03em;
		}
		.doc-date {
			margin-top: 3px;
			font-size: 11px;
			color: #DCECE3;
		}
		.hairline-gold {
			height: 2px;
			background: linear-gradient(90deg, #073B2B 0%, #C6A45B 50%, #073B2B 100%);
		}
		.body {
			padding: 24px 32px 28px;
		}
		.statutory-strip {
			display: flex;
			flex-wrap: wrap;
			gap: 8px 18px;
			padding: 9px 14px;
			margin-bottom: 16px;
			border: 1px solid var(--nl-border);
			background: var(--nl-ivory);
			font-size: 11px;
			color: var(--nl-muted);
		}
		.statutory-strip strong { color: var(--nl-deep); }
		.status-bar {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			padding: 10px 14px;
			border: 1px solid;
			margin-bottom: 18px;
			font-size: 12px;
			font-weight: 600;
		}
		.status-paid { background: #EAF4EE; border-color: #B4D7C2; color: #0C5138; }
		.status-pending { background: #FBF6E9; border-color: #E5D2A2; color: #5C3D0E; }
		.status-warn { background: #FDF2F2; border-color: #F0C4C4; color: #842029; }
		.meta-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 16px;
			margin-bottom: 20px;
		}
		.meta-card {
			border: 1px solid var(--nl-border);
			background: rgba(248, 246, 239, 0.55);
			padding: 14px 16px;
		}
		.meta-title {
			margin: 0 0 8px;
			padding-bottom: 6px;
			border-bottom: 1px solid var(--nl-border);
			font-size: 10px;
			text-transform: uppercase;
			letter-spacing: 0.18em;
			color: var(--nl-forest);
			font-weight: 700;
		}
		.addr {
			font-size: 12px;
			color: var(--nl-text);
			line-height: 1.55;
		}
		.kv {
			display: flex;
			justify-content: space-between;
			gap: 10px;
			font-size: 12px;
			padding: 2.5px 0;
		}
		.kv span:first-child { color: var(--nl-muted); }
		.kv span:last-child { font-weight: 600; color: var(--nl-deep); text-align: right; }
		.mono { font-family: ui-monospace, SFMono-Regular, Menlo, monospace; }
		table.items {
			width: 100%;
			border-collapse: collapse;
			border: 1px solid var(--nl-border);
			margin-bottom: 18px;
		}
		table.items thead th {
			background: var(--nl-deep);
			color: #FFFFFF;
			font-size: 10px;
			letter-spacing: 0.15em;
			text-transform: uppercase;
			font-weight: 700;
			padding: 10px 12px;
			text-align: left;
		}
		table.items th.num,
		table.items td.num {
			text-align: right;
			font-variant-numeric: tabular-nums;
			white-space: nowrap;
		}
		table.items th.ctr,
		table.items td.ctr {
			text-align: center;
			font-variant-numeric: tabular-nums;
		}
		table.items tbody td {
			padding: 11px 12px;
			border-bottom: 1px solid var(--nl-border);
			vertical-align: top;
			font-size: 12px;
		}
		table.items tbody tr:nth-child(even) { background: var(--nl-stripe); }
		table.items tbody tr:last-child td { border-bottom: 0; }
		.item-name { font-weight: 700; color: var(--nl-deep); font-size: 13px; }
		.item-meta { font-size: 11px; color: var(--nl-muted); margin-top: 2px; }
		.totals-grid {
			display: grid;
			grid-template-columns: 1.25fr 1fr;
			gap: 16px;
			align-items: stretch;
			margin-bottom: 22px;
		}
		.words-box {
			border: 1px solid var(--nl-border);
			background: rgba(248, 246, 239, 0.5);
			padding: 14px 16px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}
		.words-label {
			font-size: 10px;
			text-transform: uppercase;
			letter-spacing: 0.18em;
			font-weight: 700;
			color: var(--nl-forest);
		}
		.words-text {
			margin: 5px 0 0;
			font-family: 'Cormorant Garamond', Georgia, serif;
			font-size: 18px;
			font-weight: 700;
			color: var(--nl-deep);
			line-height: 1.3;
		}
		.words-foot {
			margin: 12px 0 0;
			padding-top: 8px;
			border-top: 1px solid var(--nl-border);
			font-size: 11px;
			color: var(--nl-muted);
		}
		.totals-box {
			border: 1px solid var(--nl-border);
			display: flex;
			flex-direction: column;
			justify-content: space-between;
		}
		.totals-rows { padding: 12px 16px; }
		.t-row {
			display: flex;
			justify-content: space-between;
			gap: 12px;
			padding: 3.5px 0;
			font-size: 12px;
			font-variant-numeric: tabular-nums;
		}
		.t-row span:first-child { color: var(--nl-muted); }
		.t-row.discount span { color: var(--nl-forest); font-weight: 600; }
		.grand-row {
			display: flex;
			justify-content: space-between;
			align-items: center;
			gap: 12px;
			padding: 12px 16px;
			background: linear-gradient(90deg, #073B2B 0%, #0C5138 100%);
			border-top: 2px solid var(--nl-gold);
			color: #FFFFFF;
		}
		.grand-row .lbl {
			font-size: 11px;
			text-transform: uppercase;
			letter-spacing: 0.16em;
			color: var(--nl-gold-light);
			font-weight: 700;
		}
		.grand-row .val {
			font-family: 'Cormorant Garamond', Georgia, serif;
			font-size: 24px;
			font-weight: 700;
			font-variant-numeric: tabular-nums;
		}
		.bill-footer {
			padding-top: 14px;
			border-top: 1px solid var(--nl-border);
			display: flex;
			flex-wrap: wrap;
			justify-content: space-between;
			align-items: flex-end;
			gap: 14px;
			font-size: 11px;
			color: var(--nl-muted);
		}
		.bill-footer strong { color: var(--nl-deep); }
		.sig-block { text-align: right; }
		.sig-title {
			font-size: 10px;
			text-transform: uppercase;
			letter-spacing: 0.16em;
			color: #9A7934;
			font-weight: 700;
		}
		.gold-bar-bottom {
			height: 4px;
			background: linear-gradient(90deg, #073B2B 0%, #C6A45B 50%, #073B2B 100%);
		}
		@media (max-width: 640px) {
			.letterhead, .body { padding-left: 18px; padding-right: 18px; }
			.doc-box { text-align: left; }
			.meta-grid, .totals-grid { grid-template-columns: 1fr; }
			.sig-block { text-align: left; }
		}
		@media print {
			@page { size: A4 portrait; margin: 8mm; }
			body {
				background: #FFFFFF !important;
				padding: 0 !important;
				-webkit-print-color-adjust: exact !important;
				print-color-adjust: exact !important;
			}
			.toolbar { display: none !important; }
			.sheet {
				max-width: 100% !important;
				box-shadow: none !important;
				border: 1px solid #D7D1C2 !important;
			}
			.letterhead, .grand-row, table.items thead th, .gold-bar-top, .gold-bar-bottom, .hairline-gold {
				-webkit-print-color-adjust: exact !important;
				print-color-adjust: exact !important;
			}
		}
	</style>
</head>
<body>
	<div class="toolbar">
		<span class="toolbar-note"><?php echo esc_html( sprintf( __( '%s — Order #%s', 'neolife-ayurveda' ), $brand_name, $order_number ) ); ?></span>
		<div class="toolbar-actions">
			<button type="button" class="btn" onclick="window.close(); if (!window.closed) { history.back(); }">
				<?php esc_html_e( 'Close / Back', 'neolife-ayurveda' ); ?>
			</button>
			<button type="button" class="btn btn-primary" onclick="window.print();">
				<?php esc_html_e( 'Print / Save PDF', 'neolife-ayurveda' ); ?>
			</button>
		</div>
	</div>

	<article class="sheet">
		<div class="gold-bar-top"></div>

		<header class="letterhead">
			<div class="lh-grid">
				<div class="brand">
					<div class="logo-ring">
						<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php echo esc_attr( $legal_name ); ?>">
					</div>
					<div>
						<p class="eyebrow"><?php esc_html_e( 'Authentic Ayurveda', 'neolife-ayurveda' ); ?></p>
						<h1 class="wordmark"><?php echo esc_html( strtoupper( $brand_name ) ); ?></h1>
						<p class="legal-name"><?php echo esc_html( $legal_name ); ?></p>
						<p class="legal-meta">
							<?php
							$sub_parts = [ wp_parse_url( $website_url, PHP_URL_HOST ) ?: $website_url ];
							if ( '' !== $support_phone ) {
								$sub_parts[] = $support_phone;
							}
							if ( '' !== $support_email ) {
								$sub_parts[] = $support_email;
							}
							echo esc_html( implode( ' · ', $sub_parts ) );
							?>
						</p>
					</div>
				</div>

				<div class="doc-box">
					<span class="doc-label"><?php echo esc_html( $doc_title ); ?></span>
					<div class="doc-no">#<?php echo esc_html( $order_number ); ?></div>
					<?php if ( '' !== $date_display ) : ?>
						<div class="doc-date"><?php echo esc_html( sprintf( __( 'Date: %s', 'neolife-ayurveda' ), $date_display ) ); ?></div>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<div class="hairline-gold"></div>

		<main class="body">
			<?php if ( '' !== $gstin || '' !== $cin || '' !== $pan || '' !== $tan || '' !== $udyam || '' !== $licence || '' !== $reg_address || '' !== $biz_address ) : ?>
				<div class="statutory-strip">
					<?php if ( '' !== $gstin ) : ?>
						<span><strong><?php esc_html_e( 'GSTIN:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $gstin ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $cin ) : ?>
						<span><strong><?php esc_html_e( 'CIN:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $cin ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $pan ) : ?>
						<span><strong><?php esc_html_e( 'PAN:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $pan ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $tan ) : ?>
						<span><strong><?php esc_html_e( 'TAN:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $tan ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $udyam ) : ?>
						<span><strong><?php esc_html_e( 'Udyam:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $udyam ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $licence ) : ?>
						<span><strong><?php esc_html_e( 'Licence:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $licence ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $reg_address ) : ?>
						<span><strong><?php esc_html_e( 'Registered Office:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $reg_address ); ?></span>
					<?php elseif ( '' !== $biz_address ) : ?>
						<span><strong><?php esc_html_e( 'Dispatch Address:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $biz_address ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<div class="status-bar <?php echo esc_attr( $banner_class ); ?>">
				<span><?php echo esc_html( sprintf( __( 'Order Status: %s', 'neolife-ayurveda' ), $status_label ) ); ?></span>
				<span>
					<?php
					if ( null !== $paid_date ) {
						echo esc_html( sprintf( __( 'Paid on %s', 'neolife-ayurveda' ), $paid_date->date_i18n( 'd M Y' ) ) );
					} else {
						echo esc_html( sprintf( __( 'Payment: %s', 'neolife-ayurveda' ), $payment_title ) );
					}
					?>
				</span>
			</div>

			<section class="meta-grid">
				<div class="meta-card">
					<h2 class="meta-title"><?php esc_html_e( 'Billed To / Customer', 'neolife-ayurveda' ); ?></h2>
					<div class="addr">
						<?php echo $billing_addr ? wp_kses_post( $billing_addr ) : esc_html( $order->get_formatted_billing_full_name() ?: '—' ); ?>
						<?php if ( '' !== $billing_phone ) : ?>
							<div style="margin-top:6px;"><strong><?php esc_html_e( 'Phone:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $billing_phone ); ?></div>
						<?php endif; ?>
						<?php if ( '' !== $billing_email ) : ?>
							<div><strong><?php esc_html_e( 'Email:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $billing_email ); ?></div>
						<?php endif; ?>
					</div>
				</div>

				<div class="meta-card">
					<h2 class="meta-title"><?php esc_html_e( 'Payment & Delivery Details', 'neolife-ayurveda' ); ?></h2>
					<div class="kv"><span><?php esc_html_e( 'Order Number', 'neolife-ayurveda' ); ?></span><span class="mono">#<?php echo esc_html( $order_number ); ?></span></div>
					<div class="kv"><span><?php esc_html_e( 'Payment Method', 'neolife-ayurveda' ); ?></span><span><?php echo esc_html( $payment_title ); ?></span></div>
					<?php if ( '' !== $txn_id ) : ?>
						<div class="kv"><span><?php esc_html_e( 'Transaction ID', 'neolife-ayurveda' ); ?></span><span class="mono"><?php echo esc_html( $txn_id ); ?></span></div>
					<?php endif; ?>
					<?php if ( '' !== $tracking_info['tracking_id'] ) : ?>
						<div class="kv"><span><?php esc_html_e( 'Tracking ID / AWB', 'neolife-ayurveda' ); ?></span><span class="mono"><?php echo esc_html( $tracking_info['tracking_id'] ); ?></span></div>
					<?php endif; ?>
					<?php if ( '' !== $tracking_info['courier'] ) : ?>
						<div class="kv"><span><?php esc_html_e( 'Courier Partner', 'neolife-ayurveda' ); ?></span><span><?php echo esc_html( $tracking_info['courier'] ); ?></span></div>
					<?php endif; ?>
					<div class="kv"><span><?php esc_html_e( 'Currency', 'neolife-ayurveda' ); ?></span><span><?php echo esc_html( $order->get_currency() ); ?></span></div>
					<?php if ( '' !== $shipping_addr && $shipping_addr !== $billing_addr ) : ?>
						<div style="margin-top:8px;padding-top:6px;border-top:1px solid var(--nl-border);font-size:11px;color:var(--nl-muted);">
							<strong style="color:var(--nl-deep);"><?php esc_html_e( 'Ship To:', 'neolife-ayurveda' ); ?></strong><br>
							<?php echo wp_kses_post( $shipping_addr ); ?>
						</div>
					<?php endif; ?>
				</div>
			</section>

			<table class="items">
				<thead>
					<tr>
						<th class="ctr" style="width:42px;">#</th>
						<th><?php esc_html_e( 'Formulation / Item Description', 'neolife-ayurveda' ); ?></th>
						<th class="ctr" style="width:64px;"><?php esc_html_e( 'Qty', 'neolife-ayurveda' ); ?></th>
						<th class="num" style="width:105px;"><?php esc_html_e( 'Unit Rate', 'neolife-ayurveda' ); ?></th>
						<th class="num" style="width:115px;"><?php esc_html_e( 'Amount', 'neolife-ayurveda' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php
					$idx = 0;
					foreach ( $order->get_items() as $item ) :
						if ( ! $item instanceof WC_Order_Item_Product ) {
							continue;
						}
						++$idx;
						$qty        = max( 1, (int) $item->get_quantity() );
						$total_qty += $qty;
						$line_sub   = (float) $item->get_subtotal();
						$unit_rate  = $line_sub / $qty;
						$product    = $item->get_product();
						$sku        = $product instanceof WC_Product ? $product->get_sku() : '';
						$batch      = (string) $item->get_meta( 'Batch', true );
						if ( '' === $batch ) {
							$batch = (string) $item->get_meta( '_batch_code', true );
						}
						$meta_bits = [];
						if ( '' !== $sku ) {
							$meta_bits[] = 'SKU: ' . $sku;
						}
						if ( '' !== $batch ) {
							$meta_bits[] = 'Batch: ' . $batch;
						}
						?>
						<tr>
							<td class="ctr"><?php echo esc_html( (string) $idx ); ?></td>
							<td>
								<div class="item-name"><?php echo esc_html( $item->get_name() ); ?></div>
								<?php if ( ! empty( $meta_bits ) ) : ?>
									<div class="item-meta mono"><?php echo esc_html( implode( ' · ', $meta_bits ) ); ?></div>
								<?php endif; ?>
							</td>
							<td class="ctr"><strong><?php echo esc_html( (string) $qty ); ?></strong></td>
							<td class="num"><?php echo esc_html( neolife_invoice_format_money( $unit_rate, $order ) ); ?></td>
							<td class="num"><strong><?php echo esc_html( neolife_invoice_format_money( $line_sub, $order ) ); ?></strong></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<section class="totals-grid">
				<div class="words-box">
					<div>
						<div class="words-label"><?php esc_html_e( 'Amount in Words', 'neolife-ayurveda' ); ?></div>
						<p class="words-text">
							<?php
							if ( $is_inr ) {
								echo esc_html( neolife_invoice_amount_in_words( $grand_total ) );
							} else {
								echo esc_html( neolife_invoice_format_money( $grand_total, $order ) . ' (' . $order->get_currency() . ')' );
							}
							?>
						</p>
					</div>
					<p class="words-foot">
						<?php echo esc_html( sprintf( __( 'Total Units: %d', 'neolife-ayurveda' ), $total_qty ) ); ?>
						<?php if ( $order->get_customer_note() ) : ?>
							<br><strong><?php esc_html_e( 'Customer Note:', 'neolife-ayurveda' ); ?></strong> <?php echo esc_html( $order->get_customer_note() ); ?>
						<?php endif; ?>
					</p>
				</div>

				<div class="totals-box">
					<div class="totals-rows">
						<div class="t-row">
							<span><?php esc_html_e( 'Subtotal', 'neolife-ayurveda' ); ?></span>
							<span><?php echo esc_html( neolife_invoice_format_money( $subtotal, $order ) ); ?></span>
						</div>
						<?php if ( $discount > 0 ) : ?>
							<div class="t-row discount">
								<span>
									<?php
									echo esc_html(
										! empty( $coupons )
											? sprintf( __( 'Discount (%s)', 'neolife-ayurveda' ), strtoupper( implode( ', ', $coupons ) ) )
											: __( 'Discount', 'neolife-ayurveda' )
									);
									?>
								</span>
								<span>−<?php echo esc_html( neolife_invoice_format_money( $discount, $order ) ); ?></span>
							</div>
						<?php endif; ?>
						<?php foreach ( $fees as $fee ) : ?>
							<div class="t-row">
								<span><?php echo esc_html( $fee->get_name() ); ?></span>
								<span><?php echo esc_html( neolife_invoice_format_money( (float) $fee->get_total(), $order ) ); ?></span>
							</div>
						<?php endforeach; ?>
						<div class="t-row">
							<span><?php esc_html_e( 'Shipping', 'neolife-ayurveda' ); ?></span>
							<span><?php echo $shipping_total <= 0 ? esc_html__( 'Free', 'neolife-ayurveda' ) : esc_html( neolife_invoice_format_money( $shipping_total, $order ) ); ?></span>
						</div>
						<?php if ( $tax_total > 0 ) : ?>
							<div class="t-row">
								<span><?php esc_html_e( 'Taxes', 'neolife-ayurveda' ); ?></span>
								<span><?php echo esc_html( neolife_invoice_format_money( $tax_total, $order ) ); ?></span>
							</div>
						<?php endif; ?>
					</div>
					<div class="grand-row">
						<span class="lbl"><?php esc_html_e( 'Grand Total', 'neolife-ayurveda' ); ?></span>
						<span class="val"><?php echo esc_html( neolife_invoice_format_money( $grand_total, $order ) ); ?></span>
					</div>
				</div>
			</section>

			<footer class="bill-footer">
				<div style="max-width:440px;">
					<strong><?php echo esc_html( sprintf( __( 'Thank you for shopping with %s', 'neolife-ayurveda' ), $brand_name ) ); ?></strong><br>
					<?php esc_html_e( 'This is a computer-generated payment bill / order receipt and does not require a physical signature.', 'neolife-ayurveda' ); ?>
				</div>
				<div class="sig-block">
					<div class="sig-title"><?php echo esc_html( sprintf( __( 'For %s', 'neolife-ayurveda' ), $legal_name ) ); ?></div>
					<div style="color:var(--nl-deep);font-weight:600;margin-top:2px;"><?php esc_html_e( 'Authorized Electronic Receipt', 'neolife-ayurveda' ); ?></div>
				</div>
			</footer>
		</main>

		<div class="gold-bar-bottom"></div>
	</article>
</body>
</html>
	<?php
	exit;
}
add_action( 'template_redirect', 'neolife_maybe_render_branded_invoice', 5 );

/**
 * Branded emerald-gold letterhead header card on WooCommerce Thank You page.
 */
function neolife_thankyou_branded_header( int $order_id ): void {
	if ( ! class_exists( 'WooCommerce' ) || $order_id <= 0 ) {
		return;
	}
	$order = wc_get_order( $order_id );
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	$logo_url    = trailingslashit( NEOLIFE_THEME_URI ) . 'assets/images/neolives-logo.jpg';
	$invoice_url = neolife_get_invoice_url( $order );
	?>
	<section class="nl-thankyou-banner" aria-label="<?php esc_attr_e( 'Neolives order receipt header', 'neolife-ayurveda' ); ?>">
		<div class="nl-thankyou-banner__brand">
			<span class="nl-thankyou-banner__logo">
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php esc_attr_e( 'Neolives Wellness Center Private Limited logo', 'neolife-ayurveda' ); ?>" width="56" height="56">
			</span>
			<div>
				<p class="nl-thankyou-banner__eyebrow"><?php esc_html_e( 'Authentic Ayurveda', 'neolife-ayurveda' ); ?></p>
				<h2 class="nl-thankyou-banner__title"><?php esc_html_e( 'NEOLIVES MART', 'neolife-ayurveda' ); ?></h2>
				<p class="nl-thankyou-banner__entity"><?php esc_html_e( 'Neolives Wellness Center Private Limited · Order Receipt', 'neolife-ayurveda' ); ?></p>
			</div>
		</div>
		<a href="<?php echo esc_url( $invoice_url ); ?>" target="_blank" rel="noopener noreferrer" class="nl-btn nl-btn--gold nl-btn--sm nl-thankyou-banner__cta">
			<?php esc_html_e( 'View / Print Payment Bill', 'neolife-ayurveda' ); ?>
		</a>
	</section>
	<?php
}
add_action( 'woocommerce_before_thankyou', 'neolife_thankyou_branded_header', 5 );

/**
 * Add "Print Bill" button to My Account → Orders table actions.
 *
 * @param array<string, array{url: string, name: string}> $actions Order row actions.
 * @param WC_Order                                        $order   Order object.
 * @return array<string, array{url: string, name: string}>
 */
function neolife_my_orders_invoice_action( array $actions, $order ): array {
	if ( $order instanceof WC_Order ) {
		$actions['nl_invoice'] = [
			'url'  => neolife_get_invoice_url( $order ),
			'name' => __( 'Print Bill', 'neolife-ayurveda' ),
		];
	}
	return $actions;
}
add_filter( 'woocommerce_my_account_my_orders_actions', 'neolife_my_orders_invoice_action', 20, 2 );

/**
 * Add "View / Print Payment Bill" CTA beneath Order Details tables.
 */
function neolife_order_details_invoice_button( $order ): void {
	if ( ! $order instanceof WC_Order ) {
		return;
	}
	?>
	<div class="nl-invoice-cta-wrap">
		<a href="<?php echo esc_url( neolife_get_invoice_url( $order ) ); ?>" target="_blank" rel="noopener noreferrer" class="nl-btn nl-btn--primary">
			<?php esc_html_e( 'View / Print Payment Bill', 'neolife-ayurveda' ); ?>
		</a>
	</div>
	<?php
}
add_action( 'woocommerce_order_details_after_order_table', 'neolife_order_details_invoice_button', 15 );

/**
 * Add quick "Print Neolives Payment Bill" button inside WP Admin order view.
 */
function neolife_admin_order_invoice_link( $order ): void {
	if ( ! $order instanceof WC_Order || ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	?>
	<p class="form-field form-field-wide" style="margin-top:12px;">
		<a href="<?php echo esc_url( neolife_get_invoice_url( $order ) ); ?>" target="_blank" rel="noopener noreferrer" class="button button-primary">
			<?php esc_html_e( 'Print Neolives Payment Bill', 'neolife-ayurveda' ); ?>
		</a>
	</p>
	<?php
}
add_action( 'woocommerce_admin_order_data_after_order_details', 'neolife_admin_order_invoice_link', 25 );
