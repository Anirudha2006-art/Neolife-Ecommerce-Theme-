<?php
/**
 * Verified Ayurvedic Certification Badges & Secure Payment Icons
 *
 * Strictly zero fabricated licence numbers. Government / third-party
 * certifications (AYUSH, GMP, FSSAI, ISO, Organic, Lab-Tested) render
 * as verified numbered badges ONLY when real verified numbers are entered
 * under Appearance → Customize → Certifications & Payment Icons (or Legal Settings).
 * Otherwise, clean factual quality-standard badges are shown.
 *
 * @package NeoLife_Ayurveda
 * @version 2.14.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Retrieve admin-verified certification entries (empty entries are skipped).
 *
 * @return array<int, array{id: string, label: string, number: string}>
 */
function neolife_get_verified_certifications(): array {
	$legal_settings = function_exists( 'neolife_get_legal_settings' ) ? neolife_get_legal_settings() : [];
	$drug_lic       = trim( (string) ( $legal_settings['drug_licence_info'] ?? '' ) );

	$candidates = [
		[
			'id'     => 'ayush',
			'label'  => __( 'AYUSH Licensed', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_ayush', '' ) ),
			'alt'    => $drug_lic,
		],
		[
			'id'     => 'gmp',
			'label'  => __( 'GMP Certified', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_gmp', '' ) ),
			'alt'    => '',
		],
		[
			'id'     => 'fssai',
			'label'  => __( 'FSSAI Licensed', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_fssai', '' ) ),
			'alt'    => '',
		],
		[
			'id'     => 'iso',
			'label'  => __( 'ISO Certified', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_iso', '' ) ),
			'alt'    => '',
		],
		[
			'id'     => 'organic',
			'label'  => __( 'Organic Certified', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_organic', '' ) ),
			'alt'    => '',
		],
		[
			'id'     => 'lab',
			'label'  => __( 'Lab-Tested QA', 'neolife-ayurveda' ),
			'number' => trim( (string) get_theme_mod( 'nl_cert_lab', '' ) ),
			'alt'    => '',
		],
	];

	$verified = [];
	foreach ( $candidates as $item ) {
		$val = '' !== $item['number'] ? $item['number'] : $item['alt'];
		// Guard against unfilled [PLACEHOLDER] tokens.
		if ( '' !== $val && false === strpos( $val, '[' ) ) {
			$verified[] = [
				'id'     => $item['id'],
				'label'  => $item['label'],
				'number' => $val,
			];
		}
	}

	return $verified;
}

/**
 * Render crisp inline SVG payment method marks (UPI, Visa, Mastercard, RuPay, Net Banking, COD, SSL).
 */
function neolife_render_payment_icons( string $variant = 'footer' ): string {
	$is_dark  = ( 'footer' === $variant );
	$show_cod = (bool) get_theme_mod( 'nl_show_cod_badge', true );
	$wrap_cls = 'nl-pay-icons nl-pay-icons--' . ( $is_dark ? 'dark' : 'light' );

	$html  = '<div class="' . esc_attr( $wrap_cls ) . '" role="list" aria-label="' . esc_attr__( 'Accepted payment methods', 'neolife-ayurveda' ) . '">';

	// UPI
	$html .= '<span class="nl-pay-badge nl-pay-badge--card" role="listitem" title="UPI (GPay, PhonePe, Paytm, BHIM)">';
	$html .= '<svg width="12" height="12" viewBox="0 0 16 16" aria-hidden="true"><path d="M2 13L7.5 2L9.5 6.5L5.5 13H2Z" fill="#097939"/><path d="M6.5 13L11 3.5L13.5 8L10 13H6.5Z" fill="#ED752E"/></svg>';
	$html .= '<span>UPI</span></span>';

	// Visa
	$html .= '<span class="nl-pay-badge nl-pay-badge--card" role="listitem" title="Visa Cards">';
	$html .= '<svg width="30" height="11" viewBox="0 0 40 14" aria-hidden="true"><text x="1" y="12" font-family="Arial,Helvetica,sans-serif" font-weight="900" font-style="italic" font-size="13.5" letter-spacing="0.5" fill="#1434CB">VISA</text></svg>';
	$html .= '</span>';

	// Mastercard
	$html .= '<span class="nl-pay-badge nl-pay-badge--card" role="listitem" title="Mastercard">';
	$html .= '<svg width="22" height="14" viewBox="0 0 24 15" aria-hidden="true"><circle cx="8.5" cy="7.5" r="6" fill="#EB001B"/><circle cx="15.5" cy="7.5" r="6" fill="#F79E1B" fill-opacity="0.92"/></svg>';
	$html .= '<span class="nl-pay-badge__label-sm">Mastercard</span></span>';

	// RuPay
	$html .= '<span class="nl-pay-badge nl-pay-badge--card" role="listitem" title="RuPay Debit & Credit Cards">';
	$html .= '<svg width="11" height="11" viewBox="0 0 14 14" aria-hidden="true"><polygon points="1,12 5.5,2 8.2,2 3.7,12" fill="#E87722"/><polygon points="5.2,12 9.7,2 12.4,2 7.9,12" fill="#00843D"/></svg>';
	$html .= '<span style="color:#09326B;font-weight:800;font-style:italic;">RuPay</span></span>';

	// Net Banking
	$html .= '<span class="nl-pay-badge nl-pay-badge--chip" role="listitem" title="' . esc_attr__( 'Net Banking', 'neolife-ayurveda' ) . '">';
	$html .= '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="22" x2="21" y2="22"/><line x1="6" y1="18" x2="6" y2="11"/><line x1="10" y1="18" x2="10" y2="11"/><line x1="14" y1="18" x2="14" y2="11"/><line x1="18" y1="18" x2="18" y2="11"/><polygon points="12 2 20 7 4 7"/></svg>';
	$html .= '<span>' . esc_html__( 'Net Banking', 'neolife-ayurveda' ) . '</span></span>';

	// COD (optional toggle)
	if ( $show_cod ) {
		$html .= '<span class="nl-pay-badge nl-pay-badge--chip" role="listitem" title="' . esc_attr__( 'Cash on Delivery (eligible PIN codes)', 'neolife-ayurveda' ) . '">';
		$html .= '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg>';
		$html .= '<span>' . esc_html__( 'COD', 'neolife-ayurveda' ) . '</span></span>';
	}

	// SSL
	$html .= '<span class="nl-pay-badge nl-pay-badge--ssl" role="listitem" title="' . esc_attr__( '256-Bit SSL Encrypted Checkout', 'neolife-ayurveda' ) . '">';
	$html .= '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';
	$html .= '<span>' . esc_html__( '256-Bit SSL', 'neolife-ayurveda' ) . '</span></span>';

	$html .= '</div>';

	return $html;
}

/**
 * Render Ayurvedic Certification / Quality Standards badges.
 */
function neolife_render_certification_badges( string $variant = 'footer' ): string {
	$verified     = neolife_get_verified_certifications();
	$has_verified = ! empty( $verified );
	$is_dark      = ( 'footer' === $variant );
	$cls          = 'nl-cert-list nl-cert-list--' . ( $is_dark ? 'dark' : 'light' );

	$check_svg = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>';
	$leaf_svg  = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10Z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>';

	$html = '<div class="' . esc_attr( $cls ) . '" role="list">';
	if ( $has_verified ) {
		foreach ( $verified as $cert ) {
			$html .= '<div class="nl-cert-badge nl-cert-badge--verified" role="listitem">';
			$html .= '<span class="nl-cert-badge__icon">' . $check_svg . '</span>';
			$html .= '<span class="nl-cert-badge__text"><strong>' . esc_html( $cert['label'] ) . '</strong><small>' . esc_html( $cert['number'] ) . '</small></span>';
			$html .= '</div>';
		}
	} else {
		$defaults = [
			[ __( 'Authentic Ayurveda', 'neolife-ayurveda' ), __( 'Neolives & Neolife Only', 'neolife-ayurveda' ), $leaf_svg ],
			[ __( 'Batch-Tracked Quality', 'neolife-ayurveda' ), __( 'Direct From Source', 'neolife-ayurveda' ), $check_svg ],
			[ __( 'GMP-Aligned Care', 'neolife-ayurveda' ), __( 'Standardised Packing', 'neolife-ayurveda' ), $check_svg ],
			[ __( 'Transparent Records', 'neolife-ayurveda' ), __( 'Branded Payment Bills', 'neolife-ayurveda' ), $check_svg ],
		];
		foreach ( $defaults as [ $title, $sub, $svg ] ) {
			$html .= '<div class="nl-cert-badge" role="listitem">';
			$html .= '<span class="nl-cert-badge__icon">' . $svg . '</span>';
			$html .= '<span class="nl-cert-badge__text"><strong>' . esc_html( $title ) . '</strong><small>' . esc_html( $sub ) . '</small></span>';
			$html .= '</div>';
		}
	}
	$html .= '</div>';

	return $html;
}

/**
 * Render combined Trust & Secure Payments strip for Footer or Checkout.
 */
function neolife_render_trust_strip( string $variant = 'footer' ): void {
	if ( ! (bool) get_theme_mod( 'nl_show_trust_strip', true ) ) {
		return;
	}
	$has_verified = ! empty( neolife_get_verified_certifications() );
	$cert_heading = $has_verified
		? __( 'Verified Ayurvedic Certifications', 'neolife-ayurveda' )
		: __( 'Ayurvedic Quality & Authenticity Standards', 'neolife-ayurveda' );

	$shield_ico = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>';
	$lock_ico   = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>';

	if ( 'checkout' === $variant ) {
		echo '<div class="nl-trust-strip nl-trust-strip--checkout">';
		echo '<div class="nl-trust-strip__group">';
		echo '<div class="nl-trust-strip__label">' . $shield_ico . '<span>' . esc_html( $cert_heading ) . '</span></div>';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all dynamic output.
		echo neolife_render_certification_badges( 'checkout' );
		echo '</div>';
		echo '<div class="nl-trust-strip__group">';
		echo '<div class="nl-trust-strip__label">' . $lock_ico . '<span>' . esc_html__( 'Secure Payment Methods', 'neolife-ayurveda' ) . '</span></div>';
		// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all dynamic output.
		echo neolife_render_payment_icons( 'checkout' );
		echo '</div>';
		echo '</div>';
		return;
	}

	echo '<div class="nl-footer__trust"><div class="nl-container nl-footer__trust-inner">';
	echo '<div class="nl-trust-strip__group">';
	echo '<div class="nl-trust-strip__label">' . $shield_ico . '<span>' . esc_html( $cert_heading ) . '</span></div>';
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all dynamic output.
	echo neolife_render_certification_badges( 'footer' );
	echo '</div>';
	echo '<div class="nl-trust-strip__group nl-trust-strip__group--right">';
	echo '<div class="nl-trust-strip__label">' . $lock_ico . '<span>' . esc_html__( 'Secure Payments', 'neolife-ayurveda' ) . '</span></div>';
	// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all dynamic output.
	echo neolife_render_payment_icons( 'footer' );
	if ( neolife_is_razorpay_unavailable() ) {
		echo '<p class="nl-rzp-micro-note nl-rzp-micro-note--dark">' . esc_html__( 'Razorpay temporarily unavailable · COD & standard options active', 'neolife-ayurveda' ) . '</p>';
	}
	echo '</div>';
	echo '</div></div>';
}

/**
 * Whether Razorpay is marked temporarily unavailable in Customizer (default false so connected Razorpay shows automatically).
 */
function neolife_is_razorpay_unavailable(): bool {
	return (bool) get_theme_mod( 'nl_razorpay_unavailable', false );
}

/**
 * Render clear, styled Razorpay temporarily unavailable banner on WooCommerce Checkout.
 */
function neolife_wc_razorpay_unavailable_notice(): void {
	if ( ! neolife_is_razorpay_unavailable() ) {
		return;
	}
	$default_msg = __( 'Razorpay online checkout is currently unavailable while merchant verification is in progress. Please choose Cash on Delivery (COD) or another available payment method below.', 'neolife-ayurveda' );
	$message     = trim( (string) get_theme_mod( 'nl_razorpay_unavailable_note', $default_msg ) );
	if ( '' === $message ) {
		$message = $default_msg;
	}
	$warn_ico = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
	echo '<div class="nl-rzp-notice" role="status">';
	echo '<span class="nl-rzp-notice__icon">' . $warn_ico . '</span>';
	echo '<div class="nl-rzp-notice__body">';
	echo '<strong>' . esc_html__( 'Razorpay — Not Available For Now:', 'neolife-ayurveda' ) . '</strong> ';
	echo '<span>' . esc_html( $message ) . '</span>';
	echo '</div>';
	echo '</div>';
}
add_action( 'woocommerce_review_order_before_payment', 'neolife_wc_razorpay_unavailable_notice', 5 );

/**
 * Prevent selecting Razorpay when marked temporarily unavailable in Customizer.
 *
 * @param array<string, object> $available_gateways Available WooCommerce payment gateways.
 * @return array<string, object>
 */
function neolife_wc_maybe_disable_razorpay( array $available_gateways ): array {
	if ( is_admin() || ! neolife_is_razorpay_unavailable() ) {
		return $available_gateways;
	}
	foreach ( array_keys( $available_gateways ) as $gateway_id ) {
		if ( false !== stripos( (string) $gateway_id, 'razorpay' ) ) {
			unset( $available_gateways[ $gateway_id ] );
		}
	}
	return $available_gateways;
}
add_filter( 'woocommerce_available_payment_gateways', 'neolife_wc_maybe_disable_razorpay', 20 );

/**
 * Output trust strip on WooCommerce Checkout & Cart pages (using standard hooks).
 */
function neolife_wc_render_checkout_trust(): void {
	neolife_render_trust_strip( 'checkout' );
}
add_action( 'woocommerce_review_order_after_submit', 'neolife_wc_render_checkout_trust', 15 );
add_action( 'woocommerce_after_cart_totals', 'neolife_wc_render_checkout_trust', 15 );

