<?php
/**
 * Enterprise Multi-Column Footer Template (footer.php)
 *
 * Columns: Brand & Verified Details · About · Customer Service · Legal ·
 * Ayurvedic Information · Grievance.
 * All policy links resolve dynamically to pages managed under
 * Appearance → Legal & Policies. Zero fabricated GSTIN, CIN, licence,
 * address, phone, or email values are printed unless verified in Admin.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nl_legal_url = static function ( string $slug ): string {
	return function_exists( 'neolife_get_legal_page_url' )
		? neolife_get_legal_page_url( $slug )
		: home_url( '/' . trim( $slug, '/' ) . '/' );
};

$nl_legal_settings = function_exists( 'neolife_get_legal_settings' ) ? neolife_get_legal_settings() : [];
$nl_about_text     = (string) get_theme_mod(
	'nl_footer_about_text',
	__( 'Ancient Wisdom. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).', 'neolife-ayurveda' )
);
$nl_manufacturer   = trim( (string) get_theme_mod( 'nl_manufacturer_info', '' ) );
$nl_license        = trim( (string) get_theme_mod( 'nl_license_info', '' ) );
$nl_gstin          = trim( (string) ( $nl_legal_settings['gstin_number'] ?? '' ) );
$nl_cin            = trim( (string) ( $nl_legal_settings['cin_number'] ?? '' ) );
$nl_udyam          = trim( (string) ( $nl_legal_settings['udyam_number'] ?? '' ) );
$nl_pan            = trim( (string) ( $nl_legal_settings['pan_number'] ?? '' ) );
$nl_support_email  = trim( (string) ( $nl_legal_settings['support_email'] ?? '' ) );
$nl_support_phone  = trim( (string) ( $nl_legal_settings['support_phone'] ?? '' ) );
$nl_drug_lic       = trim( (string) ( $nl_legal_settings['drug_licence_info'] ?? '' ) );

$nl_socials = [
	'instagram' => [
		'url'   => trim( (string) get_theme_mod( 'nl_social_instagram', '' ) ),
		'label' => __( 'Instagram', 'neolife-ayurveda' ),
		'svg'   => '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>',
	],
	'facebook'  => [
		'url'   => trim( (string) get_theme_mod( 'nl_social_facebook', '' ) ),
		'label' => __( 'Facebook', 'neolife-ayurveda' ),
		'svg'   => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>',
	],
	'youtube'   => [
		'url'   => trim( (string) get_theme_mod( 'nl_social_youtube', '' ) ),
		'label' => __( 'YouTube', 'neolife-ayurveda' ),
		'svg'   => '<path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>',
	],
	'linkedin'  => [
		'url'   => trim( (string) get_theme_mod( 'nl_social_linkedin', '' ) ),
		'label' => __( 'LinkedIn', 'neolife-ayurveda' ),
		'svg'   => '<path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"></path><rect x="2" y="9" width="4" height="12"></rect><circle cx="4" cy="4" r="2"></circle>',
	],
];

$nl_has_socials = false;
foreach ( $nl_socials as $nl_s ) {
	if ( '' !== $nl_s['url'] ) {
		$nl_has_socials = true;
		break;
	}
}

if ( ! function_exists( 'elementor_theme_do_location' ) || ! elementor_theme_do_location( 'footer' ) ) :
	?>
	<footer id="colophon" class="nl-footer" role="contentinfo">
		<div class="nl-container">
			<div class="nl-footer__grid nl-footer__grid--legal">
				<!-- Brand Column -->
				<div>
					<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
						<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php else : ?>
						<div class="nl-footer-brand">
							<img
								src="<?php echo esc_url( trailingslashit( get_template_directory_uri() ) . 'assets/images/neolives-logo.jpg' ); ?>"
								alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
								class="nl-footer-logo-badge"
								width="58"
								height="58"
								loading="lazy"
							>
							<h4 class="nl-footer__title" style="margin:0;font-size:1.05rem;color:#FFFFFF;"><?php bloginfo( 'name' ); ?></h4>
						</div>
						<p><?php echo esc_html( $nl_about_text ); ?></p>
						<p class="nl-footer__payments">
							<?php esc_html_e( 'UPI · Cards · Net Banking · COD (where enabled)', 'neolife-ayurveda' ); ?>
						</p>
						<?php if ( $nl_has_socials ) : ?>
							<div class="nl-footer__social" aria-label="<?php esc_attr_e( 'Social links', 'neolife-ayurveda' ); ?>">
								<?php foreach ( $nl_socials as $nl_social ) : ?>
									<?php if ( '' !== $nl_social['url'] ) : ?>
										<a href="<?php echo esc_url( $nl_social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $nl_social['label'] ); ?>">
											<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
												<?php
												// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static trusted SVG icon path data.
												echo $nl_social['svg'];
												?>
											</svg>
										</a>
									<?php endif; ?>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
						<?php if ( '' !== $nl_manufacturer || '' !== $nl_license || '' !== $nl_gstin || '' !== $nl_cin || '' !== $nl_udyam || '' !== $nl_pan || '' !== $nl_drug_lic || '' !== $nl_support_email || '' !== $nl_support_phone ) : ?>
							<div class="nl-footer__compliance">
								<?php if ( '' !== $nl_cin ) : ?>
									<div><?php echo esc_html( 'CIN: ' . $nl_cin ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_gstin ) : ?>
									<div><?php echo esc_html( 'GSTIN: ' . $nl_gstin ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_udyam ) : ?>
									<div><?php echo esc_html( 'Udyam: ' . $nl_udyam ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_pan ) : ?>
									<div><?php echo esc_html( 'PAN: ' . $nl_pan ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_support_phone ) : ?>
									<div><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^+0-9]/', '', $nl_support_phone ) ); ?>" style="color:inherit;"><?php echo esc_html( 'Tel: ' . $nl_support_phone ); ?></a></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_support_email ) : ?>
									<div><a href="<?php echo esc_url( 'mailto:' . $nl_support_email ); ?>" style="color:inherit;"><?php echo esc_html( $nl_support_email ); ?></a></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_manufacturer ) : ?>
									<div><?php echo esc_html( $nl_manufacturer ); ?></div>
								<?php endif; ?>
								<?php if ( '' !== $nl_license ) : ?>
									<div><?php echo esc_html( $nl_license ); ?></div>
								<?php elseif ( '' !== $nl_drug_lic ) : ?>
									<div><?php echo esc_html( $nl_drug_lic ); ?></div>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					<?php endif; ?>
					<?php
					if ( function_exists( 'neolife_render_language_switcher' ) ) {
						neolife_render_language_switcher();
					}
					?>
				</div>

				<!-- ABOUT -->
				<div>
					<h4 class="nl-footer__title"><?php esc_html_e( 'About', 'neolife-ayurveda' ); ?></h4>
					<ul class="nl-footer__menu">
						<li><a href="<?php echo esc_url( $nl_legal_url( 'about-us' ) ); ?>"><?php esc_html_e( 'About Us', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'our-brand' ) ); ?>"><?php esc_html_e( 'Our Brand', 'neolife-ayurveda' ); ?></a></li>
					</ul>
				</div>

				<!-- CUSTOMER SERVICE -->
				<div>
					<h4 class="nl-footer__title"><?php esc_html_e( 'Customer Service', 'neolife-ayurveda' ); ?></h4>
					<ul class="nl-footer__menu">
						<li><a href="<?php echo esc_url( $nl_legal_url( 'faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'shipping-delivery-policy' ) ); ?>"><?php esc_html_e( 'Shipping & Delivery', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'return-refund-policy' ) ); ?>"><?php esc_html_e( 'Returns & Refunds', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'order-cancellation-policy' ) ); ?>"><?php esc_html_e( 'Order Cancellation', 'neolife-ayurveda' ); ?></a></li>
					</ul>
				</div>

				<!-- LEGAL -->
				<div>
					<h4 class="nl-footer__title"><?php esc_html_e( 'Legal', 'neolife-ayurveda' ); ?></h4>
					<ul class="nl-footer__menu">
						<li><a href="<?php echo esc_url( $nl_legal_url( 'privacy-policy' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'terms-and-conditions' ) ); ?>"><?php esc_html_e( 'Terms & Conditions', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'terms-of-sale' ) ); ?>"><?php esc_html_e( 'Terms of Sale', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'cookie-policy' ) ); ?>"><?php esc_html_e( 'Cookie Policy', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'website-disclaimer' ) ); ?>"><?php esc_html_e( 'Disclaimer', 'neolife-ayurveda' ); ?></a></li>
					</ul>
				</div>

				<!-- AYURVEDIC INFORMATION -->
				<div>
					<h4 class="nl-footer__title"><?php esc_html_e( 'Ayurvedic Information', 'neolife-ayurveda' ); ?></h4>
					<ul class="nl-footer__menu">
						<li><a href="<?php echo esc_url( $nl_legal_url( 'product-usage-safety' ) ); ?>"><?php esc_html_e( 'Product Safety', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'ayurvedic-product-disclaimer' ) ); ?>"><?php esc_html_e( 'Product Disclaimer', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'prescription-policy' ) ); ?>"><?php esc_html_e( 'Prescription Policy', 'neolife-ayurveda' ); ?></a></li>
					</ul>
				</div>

				<!-- GRIEVANCE -->
				<div>
					<h4 class="nl-footer__title"><?php esc_html_e( 'Grievance', 'neolife-ayurveda' ); ?></h4>
					<ul class="nl-footer__menu">
						<li><a href="<?php echo esc_url( $nl_legal_url( 'grievance-redressal-policy' ) ); ?>"><?php esc_html_e( 'Grievance Redressal', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'customer-support-policy' ) ); ?>"><?php esc_html_e( 'Customer Support', 'neolife-ayurveda' ); ?></a></li>
						<li><a href="<?php echo esc_url( $nl_legal_url( 'legal-and-policies' ) ); ?>" style="color:var(--nl-gold);font-weight:600;"><?php esc_html_e( 'All Legal & Policies', 'neolife-ayurveda' ); ?></a></li>
					</ul>
				</div>
			</div>
		</div>

		<?php
		if ( function_exists( 'neolife_render_trust_strip' ) ) {
			neolife_render_trust_strip( 'footer' );
		}
		?>

		<div class="nl-footer__bottom">
			<div class="nl-container nl-footer__bottom-inner">
				<span>
					<?php
					printf(
						/* translators: %s: current year */
						esc_html__( '© %s Neolives Wellness Center Private Limited. All rights reserved.', 'neolife-ayurveda' ),
						esc_html( gmdate( 'Y' ) )
					);
					?>
				</span>
				<span><?php esc_html_e( 'neolivesmart.store · Ancient Wisdom. Modern Wellness.', 'neolife-ayurveda' ); ?></span>
				<?php
				if ( function_exists( 'neolife_render_theme_signature_badge' ) ) {
					// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Helper escapes all attributes and text.
					echo neolife_render_theme_signature_badge();
				}
				?>
			</div>
		</div>
	</footer>
<?php endif; ?>

<button type="button" class="nl-back-to-top" data-nl-back-to-top aria-label="<?php esc_attr_e( 'Return to top', 'neolife-ayurveda' ); ?>" hidden>
	<svg class="nl-back-to-top__ring" width="46" height="46" viewBox="0 0 46 46" aria-hidden="true">
		<circle class="nl-back-to-top__track" cx="23" cy="23" r="20" fill="none" stroke-width="2"></circle>
		<circle class="nl-back-to-top__progress" data-nl-top-ring cx="23" cy="23" r="20" fill="none" stroke-width="2"></circle>
	</svg>
	<svg class="nl-back-to-top__arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
		<polyline points="18 15 12 9 6 15"></polyline>
	</svg>
</button>

<?php wp_footer(); ?>
</body>
</html>
