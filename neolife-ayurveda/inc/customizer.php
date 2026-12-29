<?php
/**
 * WordPress Customizer — NeoLives Mart Enterprise Theme Control Center
 *
 * All controls are sanitized, escaped, and strictly respect user capabilities.
 * Zero fabricated registration numbers, licences, emails, phones, or prices.
 *
 * @package NeoLife_Ayurveda
 * @version 2.0.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize checkbox value.
 */
function neolife_sanitize_checkbox( mixed $checked ): bool {
	return ( isset( $checked ) && true === (bool) $checked );
}

/**
 * Register NeoLives Mart Control Center panel & sections.
 */
function neolife_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_panel(
		'neolife_control_center',
		[
			'title'       => __( 'NeoLives Mart Theme Control Center', 'neolife-ayurveda' ),
			'description' => __( 'Configure enterprise branding, header mega menu, English/Kannada hero, homepage sections, shop layout, social links, and WooCommerce slots.', 'neolife-ayurveda' ),
			'priority'    => 25,
		]
	);

	// 1. Branding & Enterprise Palette.
	$wp_customize->add_section(
		'nl_branding',
		[
			'title' => __( 'Branding & Colours', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$colors = [
		'nl_deep_color'    => [ __( 'Deep Forest (Primary Dark)', 'neolife-ayurveda' ), '#073B2B' ],
		'nl_primary_color' => [ __( 'Premium Green (Actions)', 'neolife-ayurveda' ), '#0C5138' ],
		'nl_herbal_color'  => [ __( 'Botanical Green (Accents)', 'neolife-ayurveda' ), '#477B55' ],
		'nl_gold_color'    => [ __( 'Antique Gold (Highlights)', 'neolife-ayurveda' ), '#C6A45B' ],
		'nl_ivory_color'   => [ __( 'Warm Ivory Background', 'neolife-ayurveda' ), '#F8F6EF' ],
	];

	foreach ( $colors as $setting_id => [ $label, $default ] ) {
		$wp_customize->add_setting(
			$setting_id,
			[
				'default'           => $default,
				'sanitize_callback' => 'sanitize_hex_color',
			]
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$setting_id,
				[
					'label'   => $label,
					'section' => 'nl_branding',
				]
			)
		);
	}

	$wp_customize->add_setting(
		'nl_border_radius',
		[
			'default'           => 6,
			'sanitize_callback' => 'absint',
		]
	);
	$wp_customize->add_control(
		'nl_border_radius',
		[
			'label'       => __( 'Card & Button Border Radius (px)', 'neolife-ayurveda' ),
			'section'     => 'nl_branding',
			'type'        => 'number',
			'input_attrs' => [ 'min' => 0, 'max' => 20, 'step' => 2 ],
		]
	);

	$wp_customize->add_setting(
		'nl_heading_font',
		[
			'default'           => 'algerian',
			'sanitize_callback' => static fn ( $v ): string => in_array( $v, [ 'algerian', 'arial' ], true ) ? $v : 'algerian',
		]
	);
	$wp_customize->add_control(
		'nl_heading_font',
		[
			'label'       => __( 'Header Brand Font', 'neolife-ayurveda' ),
			'description' => __( 'Applies exclusively to the site header brand title (uses Algerian with Cinzel fallback). All other text and headings across the site use Arial.', 'neolife-ayurveda' ),
			'section'     => 'nl_branding',
			'type'        => 'select',
			'choices'     => [
				'algerian' => __( 'Algerian / Cinzel (Header Only)', 'neolife-ayurveda' ),
				'arial'    => __( 'Arial (Match Body)', 'neolife-ayurveda' ),
			],
		]
	);

	// 2. Announcement Bar, Header & Mega Menu.
	$wp_customize->add_section(
		'nl_header',
		[
			'title' => __( 'Header, Announcement & Mega Menu', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_header_layout',
		[
			'default'           => 'standard',
			'sanitize_callback' => static fn ( $v ): string => in_array( $v, [ 'standard', 'centered' ], true ) ? $v : 'standard',
		]
	);
	$wp_customize->add_control(
		'nl_header_layout',
		[
			'label'   => __( 'Header Layout Style', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'select',
			'choices' => [
				'standard' => __( 'Standard Enterprise', 'neolife-ayurveda' ),
				'centered' => __( 'Spacious Editorial', 'neolife-ayurveda' ),
			],
		]
	);

	$wp_customize->add_setting(
		'nl_announcement_enabled',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_announcement_enabled',
		[
			'label'   => __( 'Show Dismissible Announcement Bar', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_announcement_text',
		[
			'default'           => __( 'Complimentary standard shipping across India on orders above ₹999 · Secure UPI, Cards & COD', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_announcement_text',
		[
			'label'   => __( 'Announcement Text', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_megamenu_enabled',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_megamenu_enabled',
		[
			'label'   => __( 'Enable Dynamic WooCommerce Mega Menu', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_megamenu_promo_title',
		[
			'default'           => __( 'Explore Authentic Formulations', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_megamenu_promo_title',
		[
			'label'   => __( 'Mega Menu Promo Heading', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_megamenu_promo_text',
		[
			'default'           => __( 'Browse our full WooCommerce catalog of classical oils, herbal infusions, and daily wellness essentials.', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		]
	);
	$wp_customize->add_control(
		'nl_megamenu_promo_text',
		[
			'label'   => __( 'Mega Menu Promo Description', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'textarea',
		]
	);

	$wp_customize->add_setting(
		'nl_megamenu_promo_cta',
		[
			'default'           => __( 'Shop Full Catalog', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_megamenu_promo_cta',
		[
			'label'   => __( 'Mega Menu Promo Button Text', 'neolife-ayurveda' ),
			'section' => 'nl_header',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_megamenu_promo_url',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		'nl_megamenu_promo_url',
		[
			'label'       => __( 'Mega Menu Promo Link (Optional)', 'neolife-ayurveda' ),
			'description' => __( 'Leave blank to link to the main WooCommerce Shop page.', 'neolife-ayurveda' ),
			'section'     => 'nl_header',
			'type'        => 'url',
		]
	);

	// 3. Homepage Hero & Brand Story.
	$wp_customize->add_section(
		'nl_homepage',
		[
			'title' => __( 'Homepage Hero & Brand Details', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_default_hero_lang',
		[
			'default'           => 'en',
			'sanitize_callback' => static fn ( $v ): string => in_array( $v, [ 'en', 'kn' ], true ) ? $v : 'en',
		]
	);
	$wp_customize->add_control(
		'nl_default_hero_lang',
		[
			'label'       => __( 'Default Hero Language', 'neolife-ayurveda' ),
			'description' => __( 'Automatically overridden when WPML or Polylang is active.', 'neolife-ayurveda' ),
			'section'     => 'nl_homepage',
			'type'        => 'select',
			'choices'     => [
				'en' => __( 'English', 'neolife-ayurveda' ),
				'kn' => __( 'ಕನ್ನಡ (Kannada)', 'neolife-ayurveda' ),
			],
		]
	);

	$wp_customize->add_setting(
		'nl_hero_heading',
		[
			'default'           => __( 'Ancient Wisdom. Modern Wellness.', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_hero_heading',
		[
			'label'   => __( 'Hero Heading (English)', 'neolife-ayurveda' ),
			'section' => 'nl_homepage',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_hero_subheading',
		[
			'default'           => __( 'Authentic Ayurvedic formulations, slow-infused botanical oils, and daily herbal rituals delivered across India.', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		]
	);
	$wp_customize->add_control(
		'nl_hero_subheading',
		[
			'label'   => __( 'Hero Subheading (English)', 'neolife-ayurveda' ),
			'section' => 'nl_homepage',
			'type'    => 'textarea',
		]
	);

	$wp_customize->add_setting(
		'nl_hero_heading_kn',
		[
			'default'           => 'ಆಯುರ್ವೇದದ ಜ್ಞಾನ. ಆರೋಗ್ಯಕರ ಜೀವನ.',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_hero_heading_kn',
		[
			'label'   => __( 'Hero Heading (Kannada)', 'neolife-ayurveda' ),
			'section' => 'nl_homepage',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_hero_subheading_kn',
		[
			'default'           => 'ಅಧಿಕೃತ ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು, ಶಾಸ್ತ್ರೀಯ ತೈಲಗಳು ಮತ್ತು ದೈನಂದಿನ ಗಿಡಮೂಲಿಕೆ ಪಾನೀಯಗಳು ಸುರಕ್ಷಿತವಾಗಿ ನಿಮ್ಮ ಮನೆ ಬಾಗಿಲಿಗೆ.',
			'sanitize_callback' => 'sanitize_textarea_field',
		]
	);
	$wp_customize->add_control(
		'nl_hero_subheading_kn',
		[
			'label'   => __( 'Hero Subheading (Kannada)', 'neolife-ayurveda' ),
			'section' => 'nl_homepage',
			'type'    => 'textarea',
		]
	);

	$wp_customize->add_setting(
		'nl_hero_image',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'nl_hero_image',
			[
				'label'   => __( 'Hero Lifestyle Banner Image', 'neolife-ayurveda' ),
				'section' => 'nl_homepage',
			]
		)
	);

	$wp_customize->add_setting(
		'nl_featured_collection_image',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'nl_featured_collection_image',
			[
				'label'   => __( 'Featured Collection Editorial Banner Image', 'neolife-ayurveda' ),
				'section' => 'nl_homepage',
			]
		)
	);

	$wp_customize->add_setting(
		'nl_story_image',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'nl_story_image',
			[
				'label'   => __( 'Brand Story / Center Image', 'neolife-ayurveda' ),
				'section' => 'nl_homepage',
			]
		)
	);

	$wp_customize->add_setting(
		'nl_wellness_needs_slugs',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_wellness_needs_slugs',
		[
			'label'       => __( 'Wellness Needs Category Slugs', 'neolife-ayurveda' ),
			'description' => __( 'Comma-separated WooCommerce product category slugs (e.g., daily-rituals,herbal-teas,body-oils). Leave blank to display available store categories.', 'neolife-ayurveda' ),
			'section'     => 'nl_homepage',
			'type'        => 'text',
		]
	);

	// Optional verified Manufacturer & Licence details (blank by default — never invented).
	$wp_customize->add_setting(
		'nl_manufacturer_info',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_manufacturer_info',
		[
			'label'   => __( 'Manufacturer / Marketer Name (Optional)', 'neolife-ayurveda' ),
			'section' => 'nl_homepage',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_license_info',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_license_info',
		[
			'label'       => __( 'Verified Licence / Registration Number (Optional)', 'neolife-ayurveda' ),
			'description' => __( 'Enter verified registration numbers only. Leave blank to keep hidden.', 'neolife-ayurveda' ),
			'section'     => 'nl_homepage',
			'type'        => 'text',
		]
	);

	// 4. Homepage Section Visibility Toggles.
	$wp_customize->add_section(
		'nl_hp_sections',
		[
			'title' => __( 'Homepage Section Visibility', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$section_toggles = [
		'nl_show_bestsellers'  => __( 'Show Bestsellers Carousel', 'neolife-ayurveda' ),
		'nl_show_wellness'     => __( 'Show Shop by Wellness Needs', 'neolife-ayurveda' ),
		'nl_show_collection'   => __( 'Show Featured Collection Banner', 'neolife-ayurveda' ),
		'nl_show_new_arrivals' => __( 'Show New Arrivals', 'neolife-ayurveda' ),
		'nl_show_brand_story'  => __( 'Show Brand Story', 'neolife-ayurveda' ),
		'nl_show_why_choose'   => __( 'Show Why Choose NeoLives Mart', 'neolife-ayurveda' ),
		'nl_show_offers'       => __( 'Show Special Offers', 'neolife-ayurveda' ),
		'nl_show_reviews'      => __( 'Show Customer Reviews', 'neolife-ayurveda' ),
		'nl_show_journal'      => __( 'Show Wellness Journal', 'neolife-ayurveda' ),
		'nl_show_newsletter'   => __( 'Show Newsletter Band', 'neolife-ayurveda' ),
	];

	foreach ( $section_toggles as $toggle_id => $label ) {
		$wp_customize->add_setting(
			$toggle_id,
			[
				'default'           => true,
				'sanitize_callback' => 'neolife_sanitize_checkbox',
			]
		);
		$wp_customize->add_control(
			$toggle_id,
			[
				'label'   => $label,
				'section' => 'nl_hp_sections',
				'type'    => 'checkbox',
			]
		);
	}

	// 4b. Google Reviews Links (Non-secret only; API key lives in Settings → NeoLives Google Reviews).
	$wp_customize->add_section(
		'nl_google_reviews',
		[
			'title'       => __( 'Google Reviews', 'neolife-ayurveda' ),
			'description' => __( 'Configure your public Google Place ID and Write-a-Review link. For security, enter your Google Places API key under Settings → NeoLives Google Reviews.', 'neolife-ayurveda' ),
			'panel'       => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_google_place_id',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_google_place_id',
		[
			'label'   => __( 'Google Place ID (Optional)', 'neolife-ayurveda' ),
			'section' => 'nl_google_reviews',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_google_review_url',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		'nl_google_review_url',
		[
			'label'       => __( 'Google Write-a-Review URL (Optional)', 'neolife-ayurveda' ),
			'description' => __( 'Leave blank to auto-build from your Place ID.', 'neolife-ayurveda' ),
			'section'     => 'nl_google_reviews',
			'type'        => 'url',
		]
	);

	// 4b. Brand & Theme Protection (Proprietary Ownership).
	$wp_customize->add_section(
		'nl_brand_protection',
		[
			'title'       => __( 'Brand & Theme Protection', 'neolife-ayurveda' ),
			'description' => __( 'Configure proprietary ownership safeguards, selective product-image protection, and optional authorized domain checking.', 'neolife-ayurveda' ),
			'panel'       => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_authorized_domain',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_authorized_domain',
		[
			'label'       => __( 'Authorized Production Domain(s)', 'neolife-ayurveda' ),
			'description' => __( 'Optional comma-separated domains (e.g. neolivesmart.store). Leave blank on staging/local builds.', 'neolife-ayurveda' ),
			'section'     => 'nl_brand_protection',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_protect_media',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_protect_media',
		[
			'label'       => __( 'Protect Product Images from Right-Click / Drag', 'neolife-ayurveda' ),
			'description' => __( 'Only affects product and gallery images; forms, inputs, and order IDs remain copyable.', 'neolife-ayurveda' ),
			'section'     => 'nl_brand_protection',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_show_media_watermark',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_show_media_watermark',
		[
			'label'   => __( 'Show Subtle NeoLives Watermark on Product Media', 'neolife-ayurveda' ),
			'section' => 'nl_brand_protection',
			'type'    => 'checkbox',
		]
	);

	// 4c. Verified Ayurvedic Certifications & Payment Badges (Zero fabricated numbers).
	$wp_customize->add_section(
		'nl_certifications',
		[
			'title'       => __( 'Certifications & Payment Icons', 'neolife-ayurveda' ),
			'description' => __( 'Enter only verified licence or certificate numbers. Leave blank to show honest quality-standard badges without claiming unverified approvals.', 'neolife-ayurveda' ),
			'panel'       => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_show_trust_strip',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_show_trust_strip',
		[
			'label'   => __( 'Show Certification & Payment Badges in Footer & Checkout', 'neolife-ayurveda' ),
			'section' => 'nl_certifications',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_show_cod_badge',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_show_cod_badge',
		[
			'label'   => __( 'Show Cash on Delivery (COD) Badge', 'neolife-ayurveda' ),
			'section' => 'nl_certifications',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_razorpay_unavailable',
		[
			'default'           => false,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_razorpay_unavailable',
		[
			'label'       => __( 'Mark Razorpay as Temporarily Unavailable', 'neolife-ayurveda' ),
			'description' => __( 'Hides Razorpay from selectable checkout methods and shows a polite notice above payment options until you uncheck this box.', 'neolife-ayurveda' ),
			'section'     => 'nl_certifications',
			'type'        => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_razorpay_unavailable_note',
		[
			'default'           => __( 'Razorpay online checkout is currently unavailable while merchant verification is in progress. Please choose Cash on Delivery (COD) or another available payment method below.', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_razorpay_unavailable_note',
		[
			'label'   => __( 'Razorpay Unavailable Notice Message', 'neolife-ayurveda' ),
			'section' => 'nl_certifications',
			'type'    => 'text',
		]
	);

	$cert_fields = [
		'nl_cert_ayush'   => __( 'AYUSH Licence Number (Optional)', 'neolife-ayurveda' ),
		'nl_cert_gmp'     => __( 'GMP Certificate Number (Optional)', 'neolife-ayurveda' ),
		'nl_cert_fssai'   => __( 'FSSAI Licence Number (Optional)', 'neolife-ayurveda' ),
		'nl_cert_iso'     => __( 'ISO Certification Number (Optional)', 'neolife-ayurveda' ),
		'nl_cert_organic' => __( 'Organic / NPOP Certificate Number (Optional)', 'neolife-ayurveda' ),
		'nl_cert_lab'     => __( 'Lab-Tested / Batch QA Reference (Optional)', 'neolife-ayurveda' ),
	];

	foreach ( $cert_fields as $cert_id => $cert_label ) {
		$wp_customize->add_setting(
			$cert_id,
			[
				'default'           => '',
				'sanitize_callback' => 'sanitize_text_field',
			]
		);
		$wp_customize->add_control(
			$cert_id,
			[
				'label'   => $cert_label,
				'section' => 'nl_certifications',
				'type'    => 'text',
			]
		);
	}

	// 4d. Account & Login Guard ([woocommerce_my_account]).
	$wp_customize->add_section(
		'nl_login_guard',
		[
			'title'       => __( 'Account & Login Guard', 'neolife-ayurveda' ),
			'description' => __( 'Choose which WooCommerce pages require login. Logged-out visitors are routed directly to your My Account ([woocommerce_my_account]) WordPress page and returned after signing in. You can also lock any individual page inside WordPress → Pages → Edit.', 'neolife-ayurveda' ),
			'panel'       => 'neolife_control_center',
		]
	);

	$login_toggles = [
		'nl_require_login_checkout' => __( 'Require Login for Checkout Page', 'neolife-ayurveda' ),
		'nl_require_login_wishlist' => __( 'Require Login for Wishlist Page', 'neolife-ayurveda' ),
		'nl_require_login_tracking' => __( 'Require Login for Order Tracking Page', 'neolife-ayurveda' ),
	];

	foreach ( $login_toggles as $toggle_id => $toggle_label ) {
		$wp_customize->add_setting(
			$toggle_id,
			[
				'default'           => false,
				'sanitize_callback' => 'neolife_sanitize_checkbox',
			]
		);
		$wp_customize->add_control(
			$toggle_id,
			[
				'label'   => $toggle_label,
				'section' => 'nl_login_guard',
				'type'    => 'checkbox',
			]
		);
	}

	// 5. WooCommerce & Shop Settings.
	$wp_customize->add_section(
		'nl_woocommerce',
		[
			'title' => __( 'WooCommerce & Shop Layout', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_shop_columns',
		[
			'default'           => 3,
			'sanitize_callback' => static fn ( $v ): int => in_array( (int) $v, [ 2, 3, 4 ], true ) ? (int) $v : 3,
		]
	);
	$wp_customize->add_control(
		'nl_shop_columns',
		[
			'label'   => __( 'Shop Archive Columns (Desktop)', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'select',
			'choices' => [
				2 => __( '2 Columns', 'neolife-ayurveda' ),
				3 => __( '3 Columns', 'neolife-ayurveda' ),
				4 => __( '4 Columns', 'neolife-ayurveda' ),
			],
		]
	);

	$wp_customize->add_setting(
		'nl_shop_sidebar_position',
		[
			'default'           => 'left',
			'sanitize_callback' => static fn ( $v ): string => in_array( $v, [ 'left', 'right', 'none' ], true ) ? $v : 'left',
		]
	);
	$wp_customize->add_control(
		'nl_shop_sidebar_position',
		[
			'label'   => __( 'Shop Sidebar Position', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'select',
			'choices' => [
				'left'  => __( 'Left Sidebar', 'neolife-ayurveda' ),
				'right' => __( 'Right Sidebar', 'neolife-ayurveda' ),
				'none'  => __( 'Full Width (No Sidebar)', 'neolife-ayurveda' ),
			],
		]
	);

	$wp_customize->add_setting(
		'nl_card_hover_image',
		[
			'default'           => true,
			'sanitize_callback' => 'neolife_sanitize_checkbox',
		]
	);
	$wp_customize->add_control(
		'nl_card_hover_image',
		[
			'label'   => __( 'Swap to Secondary Gallery Image on Card Hover', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'checkbox',
		]
	);

	$wp_customize->add_setting(
		'nl_wc_featured_shortcode',
		[
			'default'           => '[products limit="6" columns="3" visibility="featured"]',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_wc_featured_shortcode',
		[
			'label'   => __( 'Featured Products Shortcode', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_wc_bestseller_shortcode',
		[
			'default'           => '[best_selling_products limit="8" columns="4"]',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_wc_bestseller_shortcode',
		[
			'label'   => __( 'Bestsellers Shortcode (Fallback)', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_wc_new_arrivals_shortcode',
		[
			'default'           => '[recent_products limit="4" columns="4"]',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_wc_new_arrivals_shortcode',
		[
			'label'   => __( 'New Arrivals Shortcode', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_newsletter_shortcode',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_newsletter_shortcode',
		[
			'label'       => __( 'Newsletter / Form Shortcode (Optional)', 'neolife-ayurveda' ),
			'description' => __( 'MailPoet, Fluent Forms, FluentCRM, or Contact Form 7 shortcode.', 'neolife-ayurveda' ),
			'section'     => 'nl_woocommerce',
			'type'        => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_social_login_shortcode',
		[
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
		]
	);
	$wp_customize->add_control(
		'nl_social_login_shortcode',
		[
			'label'   => __( 'Social Login Shortcode (Optional)', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'text',
		]
	);

	$wp_customize->add_setting(
		'nl_wishlist_page_url',
		[
			'default'           => '',
			'sanitize_callback' => 'esc_url_raw',
		]
	);
	$wp_customize->add_control(
		'nl_wishlist_page_url',
		[
			'label'   => __( 'Wishlist Page URL (Optional)', 'neolife-ayurveda' ),
			'section' => 'nl_woocommerce',
			'type'    => 'url',
		]
	);

	// 6. Footer & Social Links.
	$wp_customize->add_section(
		'nl_footer_section',
		[
			'title' => __( 'Footer & Social Links', 'neolife-ayurveda' ),
			'panel' => 'neolife_control_center',
		]
	);

	$wp_customize->add_setting(
		'nl_footer_about_text',
		[
			'default'           => __( 'Ancient Wisdom. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).', 'neolife-ayurveda' ),
			'sanitize_callback' => 'sanitize_textarea_field',
		]
	);
	$wp_customize->add_control(
		'nl_footer_about_text',
		[
			'label'   => __( 'Footer Brand Description', 'neolife-ayurveda' ),
			'section' => 'nl_footer_section',
			'type'    => 'textarea',
		]
	);

	$socials = [
		'nl_social_instagram' => __( 'Instagram URL', 'neolife-ayurveda' ),
		'nl_social_facebook'  => __( 'Facebook URL', 'neolife-ayurveda' ),
		'nl_social_youtube'   => __( 'YouTube URL', 'neolife-ayurveda' ),
		'nl_social_linkedin'  => __( 'LinkedIn URL', 'neolife-ayurveda' ),
	];

	foreach ( $socials as $social_id => $social_label ) {
		$wp_customize->add_setting(
			$social_id,
			[
				'default'           => '',
				'sanitize_callback' => 'esc_url_raw',
			]
		);
		$wp_customize->add_control(
			$social_id,
			[
				'label'   => $social_label,
				'section' => 'nl_footer_section',
				'type'    => 'url',
			]
		);
	}
}
add_action( 'customize_register', 'neolife_customize_register' );
