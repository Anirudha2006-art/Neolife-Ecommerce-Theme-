<?php
/**
 * Legal & Policies Content Registry (Indian eCommerce Framework)
 *
 * Defines the Legal & Policies landing page plus all 22 individual WordPress
 * pages across 5 groups. All content is drafted as a structured starting point
 * requiring administrator verification and qualified Indian legal review prior
 * to publication.
 *
 * Zero fabricated registration numbers, GSTINs, CINs, licences, emails, phone
 * numbers, addresses, or statutory commitments are included. Missing company
 * details use clearly marked [PLACEHOLDER] tokens managed via WordPress Admin
 * (Appearance → Legal & Policies).
 *
 * @package NeoLife_Ayurveda
 * @version 1.2.0
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Policy category groups in display order.
 *
 * @return array<string, array{title: string, description: string}>
 */
function neolife_get_legal_groups(): array {
	return [
		'company' => [
			'title'       => __( 'Company Information', 'neolife-ayurveda' ),
			'description' => __( 'Learn about Neolives Wellness Center Private Limited, the NeoLives Mart brand, how to reach us, and answers to common questions.', 'neolife-ayurveda' ),
		],
		'shopping' => [
			'title'       => __( 'Shopping Policies', 'neolife-ayurveda' ),
			'description' => __( 'Clear terms covering shipping, delivery, order cancellation, payments, returns, refunds, and exchanges.', 'neolife-ayurveda' ),
		],
		'legal' => [
			'title'       => __( 'Legal Policies', 'neolife-ayurveda' ),
			'description' => __( 'Privacy, website terms, terms of sale, cookies, disclaimers, and intellectual property notices.', 'neolife-ayurveda' ),
		],
		'ayurvedic' => [
			'title'       => __( 'Ayurvedic Product Information', 'neolife-ayurveda' ),
			'description' => __( 'Product disclaimers, usage and safety guidance, prescription applicability, and quality standards.', 'neolife-ayurveda' ),
		],
		'support' => [
			'title'       => __( 'Customer Support', 'neolife-ayurveda' ),
			'description' => __( 'Grievance redressal mechanism, support channels, escalation steps, and applicable warranty notices.', 'neolife-ayurveda' ),
		],
	];
}

/**
 * Full registry of the Legal & Policies hub + 22 individual WordPress pages.
 *
 * `alt_slugs` lets the installer reuse existing equivalent pages (such as
 * `about`, `contact`, `shipping-policy`, or `returns-refunds`) without
 * creating redundant duplicates.
 *
 * @return array<string, array{
 *     title: string,
 *     group: string,
 *     excerpt: string,
 *     template: string,
 *     review_flag: bool,
 *     alt_slugs?: array<int, string>,
 *     content: string
 * }>
 */
function neolife_get_legal_pages_registry(): array {
	return [
		// Landing Hub.
		'legal-and-policies' => [
			'title'       => __( 'Legal & Policies', 'neolife-ayurveda' ),
			'group'       => 'hub',
			'excerpt'     => __( 'Central directory for all NeoLives Mart company information, shopping terms, legal notices, Ayurvedic safety guidance, and customer support policies.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal-centre.php',
			'review_flag' => false,
			'alt_slugs'   => [ 'legal', 'policies' ],
			'content'     => '<p>Welcome to the Legal &amp; Policies Centre for NeoLives Mart ([WEBSITE_URL]), operated by [LEGAL_BUSINESS_NAME]. Use the search box and grouped directories on this page to review our store policies, product disclaimers, and customer grievance procedures.</p>',
		],

		// 1. Company Information (4 pages).
		'about-us' => [
			'title'       => __( 'About Us', 'neolife-ayurveda' ),
			'group'       => 'company',
			'excerpt'     => __( 'Overview of Neolives Wellness Center Private Limited and the NeoLives Mart online Ayurvedic storefront.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'alt_slugs'   => [ 'about' ],
			'content'     => <<<'HTML'
<h2>1. Who We Are</h2>
<p><strong>NeoLives Mart</strong> (<a href="[WEBSITE_URL]">[WEBSITE_URL]</a>) is the customer-facing online retail brand of <strong>[LEGAL_BUSINESS_NAME]</strong>, operating in India with pricing listed in Indian Rupees (INR / ₹).</p>

<h2>2. Corporate &amp; Statutory Details</h2>
<p>Verified from official Ministry of Corporate Affairs (MCA), GST, Income Tax, and Ministry of MSME certificates:</p>
<ul>
	<li><strong>Legal Entity Name:</strong> [LEGAL_BUSINESS_NAME]</li>
	<li><strong>Customer-Facing Brand:</strong> [BRAND_NAME]</li>
	<li><strong>Date of Incorporation:</strong> [INCORPORATION_DATE] (Private Limited Company, Limited by Shares)</li>
	<li><strong>Authorized Share Capital:</strong> ₹10,00,000 (1,00,000 Equity Shares of ₹10 each)</li>
	<li><strong>Corporate Identification Number (CIN):</strong> [CIN_NUMBER]</li>
	<li><strong>GSTIN:</strong> [GSTIN_NUMBER] (Regular · Effective [GST_REGISTRATION_DATE] · Udupi Division, Centre)</li>
	<li><strong>Company PAN:</strong> [PAN_NUMBER]</li>
	<li><strong>Company TAN:</strong> [TAN_NUMBER]</li>
	<li><strong>Udyam Registration Number (MSME):</strong> [UDYAM_NUMBER] (Micro Enterprise · Manufacturing)</li>
	<li><strong>NIC Codes:</strong> [NIC_CODES]</li>
	<li><strong>Board of Directors:</strong> [DIRECTORS_LIST]</li>
	<li><strong>Registered Office Address:</strong> [REGISTERED_OFFICE_ADDRESS]</li>
	<li><strong>Principal Place of Business (GST REG-06):</strong> [PRINCIPAL_BUSINESS_ADDRESS]</li>
</ul>

<h2>3. Our Focus</h2>
<p>NeoLives Mart offers Ayurvedic wellness products, botanical preparations, and related lifestyle goods through a WooCommerce-powered storefront designed for transparent browsing, secure checkout, and clear product information. Specific product licensing, manufacturer, and regulatory details should be displayed on individual product pages where required by applicable Indian law.</p>

<h2>4. Customer Communication</h2>
<p>For questions about our company, product catalog, or policies, please reach us via our <a href="[CONTACT_PAGE_URL]">Contact Us</a> page or email [SUPPORT_EMAIL].</p>
HTML,
		],

		'contact-us' => [
			'title'       => __( 'Contact Us', 'neolife-ayurveda' ),
			'group'       => 'company',
			'excerpt'     => __( 'Official contact channels, business hours, and mailing details for NeoLives Mart.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'alt_slugs'   => [ 'contact' ],
			'content'     => <<<'HTML'
<h2>1. Customer Support Contact Details</h2>
<p>Please verify and update the following contact details in <em>Appearance → Legal &amp; Policies</em> before publishing:</p>
<ul>
	<li><strong>Legal Entity:</strong> [LEGAL_BUSINESS_NAME]</li>
	<li><strong>Brand:</strong> [BRAND_NAME]</li>
	<li><strong>Website:</strong> [WEBSITE_URL]</li>
	<li><strong>Customer Support Email:</strong> [SUPPORT_EMAIL]</li>
	<li><strong>Customer Support Telephone:</strong> [SUPPORT_PHONE]</li>
	<li><strong>Support Operating Hours:</strong> [SUPPORT_HOURS]</li>
</ul>

<h2>2. Postal Addresses</h2>
<ul>
	<li><strong>Registered Office Address:</strong> [REGISTERED_OFFICE_ADDRESS]</li>
	<li><strong>Dispatch / Customer Service Address:</strong> [PRINCIPAL_BUSINESS_ADDRESS]</li>
</ul>

<h2>3. Order &amp; Policy Inquiries</h2>
<p>When writing regarding an existing order, please include your WooCommerce Order ID and the email address used at checkout so our support team can assist efficiently. Please do not share sensitive payment credentials (such as full card numbers, CVVs, UPI PINs, or OTPs) over email or phone.</p>

<h2>4. Formal Grievances</h2>
<p>For formal complaints or unresolved issues under the Consumer Protection (E-Commerce) Rules, 2020, please refer to our <a href="[GRIEVANCE_PAGE_URL]">Grievance Redressal Policy</a> for Grievance Officer contact details.</p>

<h2>5. Contact Form</h2>
<p><em>[Administrator Note: Paste your Contact Form 7, Fluent Forms, or WPForms shortcode here if you wish to display a live submission form on this page.]</em></p>
HTML,
		],

		'our-brand' => [
			'title'       => __( 'Our Brand', 'neolife-ayurveda' ),
			'group'       => 'company',
			'excerpt'     => __( 'Our positioning, visual identity, product philosophy, and brand standards for NeoLives Mart.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Traditional Healing. Modern Wellness.</h2>
<p><strong>NeoLives Mart</strong> extends the wellness mission of <strong>[LEGAL_BUSINESS_NAME]</strong> into a calm, accessible online shopping destination for customers across India.</p>

<h2>2. Responsible Representation</h2>
<p>We strive to present products accurately, with legible labels, clear pricing in INR (₹), honest usage directions, and transparent order policies. We avoid unsupported medical claims, guaranteed-result statements, or unverified certification badges.</p>

<h2>3. Brand Assets &amp; Identity</h2>
<p>Our forest green, warm ivory, and muted gold visual identity, together with the NeoLives tree emblem, represent clarity, trust, and continuity. Unauthorized use of NeoLives Mart brand marks is restricted under our Intellectual Property Policy.</p>

<h2>4. Verified Regulatory Disclosures</h2>
<p>Where products are governed by the Drugs and Cosmetics Act, 1940, Legal Metrology (Packaged Commodities) Rules, or food-safety regulations, accurate manufacturer, marketer, and licence disclosures must appear on the respective product listing and physical package label: [DRUG_LICENCE_OR_AYUSH_INFO].</p>
HTML,
		],

		'faq' => [
			'title'       => __( 'Frequently Asked Questions', 'neolife-ayurveda' ),
			'group'       => 'company',
			'excerpt'     => __( 'Helpful answers about ordering, payments, shipping, returns, Ayurvedic usage, and account support.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'alt_slugs'   => [ 'frequently-asked-questions' ],
			'content'     => <<<'HTML'
<h2>1. How do I place an order on NeoLives Mart?</h2>
<p>Browse products in our online catalog, select any available variants or quantities, add items to your cart, and proceed to checkout. Orders are confirmed only after successful checkout completion and order acknowledgement as described in our Terms of Sale.</p>

<h2>2. Which currency and payment methods are accepted?</h2>
<p>All product prices are displayed in Indian Rupees (INR / ₹). Available payment methods (such as UPI, cards, net banking, wallets, or Cash on Delivery if enabled) are shown dynamically at checkout based on active WooCommerce payment gateways.</p>

<h2>3. Do you deliver to my PIN code?</h2>
<p>Serviceability depends on active WooCommerce shipping zones and configured courier partners (including Shiprocket, where enabled). Availability is checked during checkout or on the product page where PIN code checks are enabled.</p>

<h2>4. How can I track my order?</h2>
<p>After dispatch, tracking links or AWB details provided by the configured shipping partner are shared through your order updates and your WooCommerce My Account dashboard.</p>

<h2>5. Can I cancel, return, or exchange an order?</h2>
<p>Cancellation, return, refund, and exchange eligibility depend on dispatch status, product category, hygiene/safety restrictions, and applicable consumer law. Please review our dedicated Shopping Policies for full details.</p>

<h2>6. Are Ayurvedic products on this site a substitute for medical advice?</h2>
<p>No. Product descriptions are provided for informational purposes only and are not intended to replace consultation with a qualified physician or registered Ayurvedic practitioner.</p>

<h2>7. How do I contact support or raise a formal complaint?</h2>
<p>Reach customer support at [SUPPORT_EMAIL] or [SUPPORT_PHONE] during [SUPPORT_HOURS]. For formal escalations, please review the Grievance Redressal Policy.</p>
HTML,
		],

		// 2. Legal Policies (6 pages).
		'privacy-policy' => [
			'title'       => __( 'Privacy Policy', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'How NeoLives Mart collects, uses, stores, protects, and shares personal data in India.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'alt_slugs'   => [ 'privacy' ],
			'content'     => <<<'HTML'
<h2>1. Introduction &amp; Applicable Framework</h2>
<p>This Privacy Policy explains how <strong>[LEGAL_BUSINESS_NAME]</strong> (“we”, “us”, “our”), operating <strong>[BRAND_NAME]</strong> at <a href="[WEBSITE_URL]">[WEBSITE_URL]</a>, handles personal data collected through our WordPress and WooCommerce website. This draft is structured with reference to the Information Technology Act, 2000 (and applicable rules) and the Digital Personal Data Protection Act, 2023 (subject to applicable rules and commencement notifications). It must be reviewed by qualified Indian legal counsel prior to publication.</p>

<h2>2. Personal Information We Collect</h2>
<p>Depending on how you interact with our store and which plugins are enabled, WooCommerce and WordPress may collect:</p>
<ul>
	<li><strong>Account Information:</strong> Name, username, email address, password (stored in hashed form by WordPress), and optional profile details.</li>
	<li><strong>Order &amp; Billing Information:</strong> Billing name, address, phone number, email, order items, transaction references, order status, and GST/invoice details if provided.</li>
	<li><strong>Shipping Information:</strong> Recipient name, delivery address, PIN code, city, state, phone number, and delivery instructions.</li>
	<li><strong>Customer Support &amp; Communications:</strong> Messages submitted via contact forms, emails, product reviews, comments, or grievance filings.</li>
	<li><strong>Technical &amp; Usage Data:</strong> IP address, browser type, device details, referring pages, session cookies, and diagnostic logs generated by WordPress, WooCommerce, caching, or security plugins.</li>
</ul>

<h2>3. Payment Processing &amp; Sensitive Financial Data</h2>
<p>Payments made through active third-party payment gateways (such as Razorpay, PayU, or other configured WooCommerce gateways) are processed directly by those gateways under their own privacy policies and security standards. <strong>NeoLives Mart does not intentionally collect or store your full debit/credit card numbers, CVV, UPI PIN, or net-banking passwords on our website servers</strong> unless a separate verified compliance arrangement explicitly states otherwise. WooCommerce typically receives only transaction status, payment method label, and reference IDs needed for order fulfillment and refunds.</p>

<h2>4. How We Use Personal Information</h2>
<ul>
	<li>To create and maintain your customer account and authenticate logins.</li>
	<li>To process, confirm, invoice, pack, dispatch, track, cancel, or refund orders.</li>
	<li>To send transactional order notifications and respond to customer support or grievance inquiries.</li>
	<li>To detect fraud, enforce security, prevent abuse, and maintain website stability.</li>
	<li>To satisfy statutory bookkeeping, taxation, consumer protection, or regulatory obligations.</li>
	<li>To send optional marketing communications only where permitted by law and with appropriate consent or opt-out controls.</li>
</ul>

<h2>5. Cookies &amp; Analytics</h2>
<p>Our website uses essential cookies required for WooCommerce cart management, login sessions, checkout functionality, and language preferences. Any optional analytics, advertising, or preference cookies depend on the active plugins configured by the store administrator. Please review our <a href="[COOKIE_PAGE_URL]">Cookie Policy</a> for details.</p>

<h2>6. Third-Party Integrations &amp; Data Sharing</h2>
<p>We share personal information only as reasonably necessary with service providers operating on our behalf, such as:</p>
<ul>
	<li><strong>Payment Gateways:</strong> Active WooCommerce payment processors (e.g., Razorpay, PayU) to authorize payments and issue refunds.</li>
	<li><strong>Shipping &amp; Logistics Partners:</strong> Courier aggregators and carriers (e.g., Shiprocket and assigned couriers, when enabled) to check PIN serviceability, generate AWBs, deliver parcels, and provide tracking updates.</li>
	<li><strong>Email, SMS &amp; SMTP Providers:</strong> Configured transactional messaging services for order updates and password resets.</li>
	<li><strong>Hosting, Security &amp; Caching Infrastructure:</strong> Web hosting, firewall/security plugins, CDN, and backup services used to keep the store available and secure.</li>
	<li><strong>Legal &amp; Regulatory Authorities:</strong> Where disclosure is required by applicable Indian law, court order, or lawful government request.</li>
</ul>
<p><em>[Administrator Note: List any specific installed analytics, CRM, email marketing, OTP, social login, or prescription plugins here accurately.]</em></p>

<h2>7. Data Retention</h2>
<p>Personal data is retained only as long as necessary to fulfill the purposes outlined in this policy, operate customer accounts, process warranty/return inquiries, and satisfy applicable tax, accounting, legal, or dispute-resolution retention periods: [DATA_RETENTION_PERIOD_SUMMARY].</p>

<h2>8. Data Security</h2>
<p>We implement reasonable technical and organizational measures appropriate to our website platform (such as HTTPS/TLS encryption, WordPress access controls, regular updates, and configured security plugins) to help protect personal data against unauthorized access, alteration, or loss. However, no internet transmission or storage method can be guaranteed completely secure.</p>

<h2>9. Your Rights &amp; Choices</h2>
<p>Subject to applicable Indian law (including provisions of the Digital Personal Data Protection Act, 2023 as brought into force), you may request access to, correction of, updating of, or erasure of your personal data, or withdraw consent for optional processing, by contacting us. Certain order, invoice, or statutory records may need to be retained where legally required.</p>

<h2>10. Children’s Privacy</h2>
<p>Our online store is intended for adults capable of forming legally binding contracts under Indian law. We do not knowingly collect personal data from children without appropriate verifiable parental/guardian consent as required under applicable law.</p>

<h2>11. Changes to This Policy</h2>
<p>We may update this Privacy Policy to reflect changes in our store plugins, business practices, or applicable legal requirements. The revised date will appear at the top of this page.</p>

<h2>12. Privacy Requests &amp; Grievance Officer</h2>
<p>To submit a privacy request or raise a data-protection complaint, please contact:</p>
<ul>
	<li><strong>Privacy / Support Contact:</strong> [SUPPORT_EMAIL]</li>
	<li><strong>Grievance Officer:</strong> [GRIEVANCE_OFFICER_NAME], [GRIEVANCE_OFFICER_DESIGNATION]</li>
	<li><strong>Official Address:</strong> [GRIEVANCE_OFFICER_ADDRESS]</li>
	<li><strong>Grievance Email &amp; Phone:</strong> [GRIEVANCE_OFFICER_EMAIL] | [GRIEVANCE_OFFICER_PHONE]</li>
</ul>
HTML,
		],

		'terms-and-conditions' => [
			'title'       => __( 'Terms & Conditions', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'General terms governing access to and use of the NeoLives Mart website and customer accounts.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'alt_slugs'   => [ 'terms' ],
			'content'     => <<<'HTML'
<h2>1. Acceptance of Terms</h2>
<p>These Terms &amp; Conditions govern your access to and use of <a href="[WEBSITE_URL]">[WEBSITE_URL]</a>, operated by <strong>[LEGAL_BUSINESS_NAME]</strong> under the brand <strong>[BRAND_NAME]</strong>. By accessing this website or placing an order, you agree to these Terms and related store policies. Nothing in these Terms waives, limits, or excludes any mandatory rights you hold as a consumer under Indian law, including the Consumer Protection Act, 2019.</p>

<h2>2. Eligibility &amp; Website Usage</h2>
<p>You may browse this website lawfully for personal or authorized commercial purchasing. Placing orders requires legal capacity to enter into a binding contract under the Indian Contract Act, 1872.</p>

<h2>3. Account Registration &amp; Responsibilities</h2>
<p>When creating a customer account on WooCommerce, you agree to provide accurate, current information, maintain the confidentiality of your login credentials, and notify us promptly of any unauthorized access. You remain responsible for activity occurring under your account except where caused by our failure to maintain reasonable security safeguards.</p>

<h2>4. Product Information &amp; Pricing</h2>
<p>We strive to display accurate product descriptions, ingredients, pack sizes, MRP/sale prices in INR (₹), applicable GST details, images, and stock availability. Product images are illustrative and actual packaging labels should always be verified upon receipt. If an obvious pricing or listing error occurs, we reserve the right to contact you before dispatch to confirm correction or cancel the order with a full refund of amounts paid.</p>

<h2>5. Availability &amp; Order Acceptance</h2>
<p>Listing products on the website constitutes an invitation to treat. Order confirmation emails acknowledge receipt of your order request; binding acceptance occurs as described in our Terms of Sale (typically upon dispatch confirmation or order processing acceptance). We may decline or cancel orders due to stock unavailability, unserviceable PIN codes, payment failure, suspected fraud, or regulatory restrictions, issuing any applicable refund promptly.</p>

<h2>6. Payment Terms</h2>
<p>Orders must be paid via the payment methods displayed at checkout (or Cash on Delivery where enabled). Transactions are processed by configured third-party payment gateways subject to their terms and banking authentication procedures.</p>

<h2>7. Shipping, Cancellation, Returns &amp; Refunds</h2>
<p>Delivery coverage, charges, cancellations, returns, exchanges, and refunds are governed by our dedicated Shopping Policies, linked from the Legal &amp; Policies Centre and checkout/order pages.</p>

<h2>8. Intellectual Property</h2>
<p>All website text, branding, NeoLives Mart logos, layout assets, product photography owned by us, and graphic elements are protected under applicable intellectual property laws. Refer to our Intellectual Property Policy for usage restrictions.</p>

<h2>9. Prohibited Activities</h2>
<p>You agree not to: (a) violate applicable laws or regulations; (b) submit false, fraudulent, or misleading orders or reviews; (c) attempt to probe, scrape, disrupt, or bypass website security or rate limits; (d) upload malware or abusive content; or (e) copy or exploit site content for unauthorized commercial purposes.</p>

<h2>10. Limitation of Liability</h2>
<p>To the extent permitted by applicable Indian law—and <strong>without limiting any mandatory statutory consumer rights, product-liability obligations, or liability arising from fraud, gross negligence, or willful misconduct</strong>—[LEGAL_BUSINESS_NAME] shall not be liable for indirect or unforeseeable consequential losses arising solely from temporary website downtime, third-party network interruptions, or unauthorized misuse of the site by users.</p>

<h2>11. Dispute Resolution &amp; Grievances</h2>
<p>If you have a concern regarding an order, product, or policy, please first contact customer support at [SUPPORT_EMAIL] or submit a formal complaint under our Grievance Redressal Policy. Nothing in this clause restricts your statutory right to approach a competent Consumer Disputes Redressal Commission under the Consumer Protection Act, 2019.</p>

<h2>12. Governing Law &amp; Jurisdiction</h2>
<p>These Terms are governed by the laws of India. Subject to mandatory consumer-forum jurisdiction rules under Indian law, courts located at <strong>[GOVERNING_JURISDICTION_CITY_STATE]</strong> shall have jurisdiction over disputes arising out of these Terms.</p>

<h2>13. Amendments</h2>
<p>We may revise these Terms periodically. Changes apply prospectively to new visits and orders placed after the updated revision date.</p>
HTML,
		],

		'terms-of-sale' => [
			'title'       => __( 'Terms of Sale', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'Specific commercial terms applicable to every purchase placed through WooCommerce on NeoLives Mart.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'content'     => <<<'HTML'
<h2>1. Scope</h2>
<p>These Terms of Sale apply specifically to products purchased from <strong>[LEGAL_BUSINESS_NAME]</strong> (“Seller”) via <strong>[BRAND_NAME]</strong> (<a href="[WEBSITE_URL]">[WEBSITE_URL]</a>). They operate alongside our Terms &amp; Conditions and Shopping Policies.</p>

<h2>2. Pricing, Taxes &amp; Invoices</h2>
<ul>
	<li>All prices are displayed in Indian Rupees (INR / ₹).</li>
	<li>Applicability of GST (inclusive or exclusive) and any shipping or COD charges are displayed clearly at checkout prior to payment confirmation.</li>
	<li>Tax invoices are issued in accordance with applicable Indian GST rules. Seller GSTIN: <strong>[GSTIN_NUMBER]</strong> · Seller PAN: <strong>[PAN_NUMBER]</strong> · CIN: <strong>[CIN_NUMBER]</strong>.</li>
</ul>

<h2>3. Order Placement &amp; Contract Formation</h2>
<p>Submitting an order at checkout generates an order number and acknowledgement email. A binding sale contract for an item is formed when we accept and process the order for dispatch (or send an explicit acceptance confirmation), subject to stock verification, payment clearance, and applicable prescription verification where required.</p>

<h2>4. Promotions &amp; Coupons</h2>
<p>Discounts, sale pricing, and coupon codes apply strictly within their stated validity periods, minimum cart requirements, and usage limits shown inside WooCommerce. Unless expressly allowed, coupons cannot be redeemed for cash or retroactively applied after checkout.</p>

<h2>5. Risk of Loss &amp; Delivery</h2>
<p>Risk of physical loss or damage during transit passes upon confirmed delivery to the shipping address provided at checkout, subject to our Shipping &amp; Delivery Policy and Return &amp; Refund Policy for transit-damaged, defective, or missing shipments.</p>

<h2>6. Prescriptions &amp; Restricted Products</h2>
<p>Where an Ayurvedic or regulated formulation requires verification of a valid prescription or practitioner authorization under applicable law, dispatch remains conditional upon successful verification through the store’s designated process.</p>

<h2>7. Consumer Rights Preserved</h2>
<p>Nothing in these Terms of Sale diminishes mandatory buyer protections regarding defective goods, deficiency in service, unfair trade practices, or product safety under the Consumer Protection Act, 2019.</p>
HTML,
		],

		'website-disclaimer' => [
			'title'       => __( 'Website Disclaimer', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'General informational disclaimer regarding website content, external links, and availability.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'alt_slugs'   => [ 'disclaimer' ],
			'content'     => <<<'HTML'
<h2>1. General Information Only</h2>
<p>The content published on <a href="[WEBSITE_URL]">[WEBSITE_URL]</a> by <strong>[LEGAL_BUSINESS_NAME]</strong> is provided for general informational and retail shopping purposes. While we make reasonable efforts to keep website details accurate and current, information such as packaging artwork, seasonal availability, or auxiliary blog articles may change periodically.</p>

<h2>2. Not Medical Advice</h2>
<p>No article, product summary, FAQ, or website feature constitutes medical advice, clinical diagnosis, or personalized treatment. Please also read our dedicated <a href="[AYURVEDIC_DISCLAIMER_URL]">Ayurvedic Product Disclaimer</a>.</p>

<h2>3. External Links &amp; Third-Party Services</h2>
<p>Our website may link to third-party services (such as payment gateway portals, courier tracking pages, or social platforms). We do not control the availability, content, or privacy practices of external websites.</p>

<h2>4. Technical Availability</h2>
<p>We work to maintain uninterrupted access to our WooCommerce store, though occasional scheduled maintenance, plugin updates, or hosting/network outages may temporarily limit availability.</p>

<h2>5. Statutory Protections</h2>
<p>This disclaimer applies subject to applicable Indian law and does not disclaim statutory warranties or responsibilities owed under the Consumer Protection Act, 2019 or product-specific laws.</p>
HTML,
		],

		'cookie-policy' => [
			'title'       => __( 'Cookie Policy', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'How essential, preference, and optional cookies operate on NeoLives Mart.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. What Are Cookies?</h2>
<p>Cookies and similar local-storage technologies are small text files placed on your browser when you visit a website. They help shopping carts persist across pages, keep customer logins secure, and remember selected display preferences.</p>

<h2>2. Categories of Cookies Used</h2>
<ul>
	<li><strong>Strictly Necessary / Storefront Cookies:</strong> Used by WordPress and WooCommerce to manage login sessions, shopping cart items (`woocommerce_cart_hash`, `woocommerce_items_in_cart`, `wp_woocommerce_session_*`), checkout security, and CSRF protection. Disabling these may prevent shopping or checkout from functioning properly.</li>
	<li><strong>Preference Cookies / Local Storage:</strong> Used to remember user interface selections such as the English / ಕನ್ನಡ hero display language toggle (`nl_store_lang`) or multilingual plugin choices (if WPML/Polylang are active).</li>
	<li><strong>Analytics &amp; Marketing Cookies (If Enabled):</strong> Only placed if the store administrator enables analytics, conversion tracking, or marketing plugins. <em>[Administrator Note: Document exact active analytics/pixel plugins and consent banner details here.]</em></li>
</ul>

<h2>3. Third-Party Payment &amp; Security Cookies</h2>
<p>Embedded payment checkout windows (such as Razorpay or PayU), security firewalls, or CAPTCHA tools may set their own cookies to authenticate payments and block automated abuse.</p>

<h2>4. Managing Cookies</h2>
<p>You can manage, block, or delete cookies through your browser settings at any time. Blocking strictly necessary WooCommerce cookies may prevent adding products to your cart or completing checkout.</p>

<h2>5. Contact</h2>
<p>If you have questions about cookies or data preferences on this website, email [SUPPORT_EMAIL].</p>
HTML,
		],

		'intellectual-property-policy' => [
			'title'       => __( 'Intellectual Property Policy', 'neolife-ayurveda' ),
			'group'       => 'legal',
			'excerpt'     => __( 'Ownership rules and reporting procedures for NeoLives Mart trademarks, branding, and content.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Ownership of Content</h2>
<p>Unless explicitly credited to a third party, website text, design layout, graphics, custom icons, photographs, and brand names including <strong>NeoLives Mart</strong> and the NeoLives emblem are owned by or licensed to <strong>[LEGAL_BUSINESS_NAME]</strong> and are protected under Indian copyright, trademark, and related intellectual property laws.</p>

<h2>2. Third-Party Marks</h2>
<p>Names and logos of third-party product brands, manufacturers, payment networks, or courier services appearing on the website remain the property of their respective owners and are used strictly for identification and compatibility purposes.</p>

<h2>3. Permitted &amp; Restricted Uses</h2>
<p>You may view, bookmark, and print individual pages solely for personal, non-commercial shopping and record-keeping. Reproduction, framing, scraping, automated catalog republishing, trademark imitation, or commercial redistribution without prior written permission is prohibited.</p>

<h2>4. Trademark Representation</h2>
<p>Trademark filings, prosecution, and related IP matters for <strong>[LEGAL_BUSINESS_NAME]</strong> are authorized under Power of Attorney (dated 10/10/2026, Udupi) through Navaneetha D, Advocate, DE-NOVA LAW ASSOCIATES, Bangalore (Attorney Agent No. 28307).</p>

<h2>5. Reporting Intellectual Property Concerns</h2>
<p>If you believe content hosted on <a href="[WEBSITE_URL]">[WEBSITE_URL]</a> infringes your copyright, trademark, or other intellectual property rights, please submit a written notice including proof of ownership, exact URL(s), and contact details to [SUPPORT_EMAIL] or our Grievance Officer listed in the Grievance Redressal Policy.</p>
HTML,
		],

		// 3. Shopping Policies (5 pages).
		'shipping-delivery-policy' => [
			'title'       => __( 'Shipping & Delivery Policy', 'neolife-ayurveda' ),
			'group'       => 'shopping',
			'excerpt'     => __( 'Delivery coverage, shipping charges, PIN code serviceability, tracking, and transit exception handling.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'alt_slugs'   => [ 'shipping-policy', 'shipping-and-delivery' ],
			'content'     => <<<'HTML'
<h2>1. Delivery Coverage Across India</h2>
<p><strong>NeoLives Mart</strong> ships orders across serviceable PIN codes in India through active WooCommerce shipping zones and configured logistics partners (including Shiprocket, when enabled by the store administrator). International shipping is currently: [INTERNATIONAL_SHIPPING_STATUS].</p>

<h2>2. PIN Code Serviceability &amp; Shipping Methods</h2>
<p>Exact courier availability and selectable shipping options (such as Standard or Express shipping) are calculated dynamically at checkout based on your delivery PIN code, package weight, active courier rules, and payment mode.</p>

<h2>3. Order Processing &amp; Dispatch</h2>
<p>Confirmed orders are processed on business days (excluding Sundays and applicable public holidays) according to our actual operational schedule: [ORDER_DISPATCH_WINDOW]. Orders requiring additional verification (such as prescription validation where applicable) are dispatched only after verification is completed.</p>

<h2>4. Estimated Delivery Periods</h2>
<p>Estimated delivery timeframes vary by destination PIN code, courier network conditions, and weather/regional disruptions. <strong>Do not rely on estimates not displayed in your live checkout or courier tracking link.</strong> Administrator default estimate note: [ESTIMATED_DELIVERY_WINDOW].</p>

<h2>5. Shipping Charges &amp; Free Shipping Thresholds</h2>
<p>Shipping charges—and any complimentary shipping threshold—are governed strictly by the active WooCommerce shipping configuration and displayed clearly before order placement. Current configured threshold note (verify against WooCommerce settings): [FREE_SHIPPING_THRESHOLD_NOTE].</p>

<h2>6. Cash on Delivery (COD)</h2>
<p>Cash on Delivery availability, eligible PIN codes, maximum order limits, and any handling fees (if applicable) are displayed automatically at checkout based on live WooCommerce and shipping-partner settings.</p>

<h2>7. Order Tracking</h2>
<p>Once handed over to the courier, tracking/AWB details generated by the shipping partner are shared through order notification emails and the WooCommerce My Account / Order Tracking page.</p>

<h2>8. Delivery Attempts &amp; Failed Deliveries</h2>
<p>Courier partners typically make standard delivery attempts according to their carrier rules. If a parcel cannot be delivered due to an incorrect address, unreachable phone number, repeated absence, or refusal at delivery, it may be returned to origin (RTO). Re-dispatch or refund handling for RTO shipments will follow our actual return/cancellation rules: [RTO_HANDLING_POLICY].</p>

<h2>9. Damaged, Tampered, or Missing Shipments</h2>
<p>If an outer parcel appears visibly tampered with, leaking, or damaged on arrival, please note the condition on the delivery acknowledgement if possible, capture clear photographs/video of the package and inner label/items, and contact [SUPPORT_EMAIL] promptly so we can review and assist under our Return &amp; Refund Policy.</p>
HTML,
		],

		'return-refund-policy' => [
			'title'       => __( 'Return & Refund Policy', 'neolife-ayurveda' ),
			'group'       => 'shopping',
			'excerpt'     => __( 'Eligibility criteria, damaged or expired item claims, non-returnable items, and refund processing details.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'alt_slugs'   => [ 'returns-refunds', 'refund-policy' ],
			'content'     => <<<'HTML'
<h2>1. Consumer-Fair Return Principles</h2>
<p>This policy outlines how <strong>[LEGAL_BUSINESS_NAME]</strong> handles return, replacement, and refund requests for orders placed on <strong>[BRAND_NAME]</strong>. Nothing in this policy excludes statutory rights under the Consumer Protection Act, 2019 for defective, spurious, damaged, expired, misdescribed, or incorrectly delivered goods.</p>

<h2>2. Return Request Window</h2>
<p>Eligible return or issue reports should be raised with our support team within the administrator-verified timeframe: [RETURN_REQUEST_WINDOW]. Reporting earlier helps us coordinate smoothly with courier partners and inspect batch records.</p>

<h2>3. Valid Reasons for Return, Replacement, or Refund</h2>
<p>We review requests covering:</p>
<ul>
	<li><strong>Damaged or Leaking Products:</strong> Items arriving broken, leaking, or structurally damaged in transit.</li>
	<li><strong>Incorrect Products:</strong> Items differing from the product, variant, or strength ordered.</li>
	<li><strong>Missing Items:</strong> Short quantities compared against the packing slip and order invoice.</li>
	<li><strong>Expired or Near-Expiry Issues:</strong> Products delivered past expiry or inconsistent with stated shelf-life standards.</li>
	<li><strong>Eligible Unopened Returns:</strong> Unopened, unused items with intact seals, where permitted by category and business policy: [UNOPENED_RETURN_POLICY].</li>
</ul>

<h2>4. Non-Returnable Items (Where Legally Permissible)</h2>
<p>Because many Ayurvedic, personal-care, and ingestible wellness items involve hygiene, safety, and storage integrity, <strong>opened, unsealed, partially consumed, or customer-damaged items</strong> are generally not eligible for change-of-mind returns—<em>except</em> where the item is found to be defective, expired, incorrectly supplied, or damaged on arrival. Products are never blanket-classified as non-returnable in contradiction of applicable Indian consumer law.</p>

<h2>5. How to Submit a Return Claim</h2>
<p>Contact [SUPPORT_EMAIL] or [SUPPORT_PHONE] with your Order ID, reason for return, and clear photographs (including outer packaging, batch/expiry label, and the affected product) where relevant.</p>

<h2>6. Inspection, Refund Approval &amp; Processing</h2>
<p>Once a return claim or returned parcel is received and verified, we will communicate approval or any additional clarification needed. Approved refunds are processed back to the original payment method (or bank details supplied by the customer for COD orders, subject to verification). Actual banking settlement depends on the payment gateway and issuing bank. Administrator-verified processing timeframe: [REFUND_PROCESSING_WINDOW].</p>

<h2>7. Cancellation Before Dispatch</h2>
<p>Requests to cancel before dispatch follow our Order Cancellation Policy. If a prepaid order is cancelled before shipment, an eligible refund will be initiated via the original payment method.</p>

<h2>8. Escalation</h2>
<p>If you disagree with a return or refund decision, you may escalate the matter directly under our <a href="[GRIEVANCE_PAGE_URL]">Grievance Redressal Policy</a>.</p>
HTML,
		],

		'order-cancellation-policy' => [
			'title'       => __( 'Order Cancellation Policy', 'neolife-ayurveda' ),
			'group'       => 'shopping',
			'excerpt'     => __( 'How and when orders can be cancelled by customers or by the store, plus refund handling.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Customer Cancellation Requests</h2>
<p>You may request cancellation of an order prior to dispatch by contacting [SUPPORT_EMAIL] or [SUPPORT_PHONE] (or using the self-service cancel option in WooCommerce My Account, if enabled for the current order status). Please provide your Order ID promptly.</p>

<h2>2. Orders Already Dispatched</h2>
<p>Once an order has been packed and handed over to the courier partner with an active shipment/AWB, it generally cannot be intercepted as a standard cancellation. In such cases, any eligible return must be handled under our Return &amp; Refund Policy after delivery or courier return-to-origin.</p>

<h2>3. Cancellation by NeoLives Mart</h2>
<p>We may cancel an order in whole or part when necessary due to: (a) stock unavailability or batch quality hold; (b) unserviceable delivery PIN code; (c) failed payment verification or suspected fraudulent activity; (d) obvious pricing/listing errors; or (e) missing required prescription/verification where applicable. In all such cases, any prepaid amount received for cancelled items is refunded promptly.</p>

<h2>4. Refunds on Cancelled Orders</h2>
<p>Refunds for eligible cancelled prepaid orders are initiated through the original payment gateway back to the source account. Expected refund settlement window: [REFUND_PROCESSING_WINDOW].</p>
HTML,
		],

		'payment-policy' => [
			'title'       => __( 'Payment Policy', 'neolife-ayurveda' ),
			'group'       => 'shopping',
			'excerpt'     => __( 'Supported payment modes, INR pricing, gateway security, failed transactions, and COD rules.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Accepted Currency &amp; Gateways</h2>
<p>All transactions on <a href="[WEBSITE_URL]">[WEBSITE_URL]</a> are billed in Indian Rupees (INR / ₹). Only payment methods actively enabled in WooCommerce checkout (such as UPI, debit/credit cards, net banking, supported wallets, or Cash on Delivery) are available for ordering.</p>

<h2>2. Secure Gateway Processing</h2>
<p>Online payments are routed directly through configured third-party payment gateways (such as official Razorpay or PayU WooCommerce integrations, where active). Payment authentication (3D Secure, OTP, or UPI PIN) takes place with the gateway/bank. NeoLives Mart does not store raw card numbers, CVVs, or UPI PINs.</p>

<h2>3. Failed, Pending, or Duplicate Debits</h2>
<p>If an amount is debited from your bank/UPI account but the order remains pending or failed in WooCommerce, please wait for automatic gateway reconciliation before reordering. Share the payment reference ID with [SUPPORT_EMAIL] if reconciliation does not complete; verified duplicate or failed-order debits are reversed through the gateway in line with bank settlement timelines.</p>

<h2>4. Cash on Delivery (COD)</h2>
<p>If enabled for your order value and PIN code, COD payment must be tendered upon delivery in INR. Any applicable COD fee is clearly shown before placing the order.</p>

<h2>5. Invoices</h2>
<p>Order confirmations and applicable GST invoices (once configured) are provided electronically via email or within your WooCommerce My Account area.</p>
HTML,
		],

		'exchange-policy' => [
			'title'       => __( 'Exchange Policy', 'neolife-ayurveda' ),
			'group'       => 'shopping',
			'excerpt'     => __( 'When exchanges or replacements are offered for damaged, incorrect, or eligible unopened products.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. When Exchanges or Replacements Apply</h2>
<p>Subject to stock availability, exchanges or replacements may be approved when an item arrives damaged, defective, expired, or different from the ordered product/variant, or for eligible unopened items within [RETURN_REQUEST_WINDOW].</p>

<h2>2. Hygiene &amp; Safety Conditions</h2>
<p>To safeguard product integrity and customer health, opened or unsealed consumable, herbal, or personal-care products cannot be exchanged for preference reasons. Mandatory rights for defective, mislabelled, or wrong shipments always remain unaffected.</p>

<h2>3. Replacement Availability</h2>
<p>If the requested replacement item or batch is temporarily out of stock, we will offer either a refund of the paid amount or an alternate arrangement mutually agreed with you.</p>

<h2>4. Requesting an Exchange</h2>
<p>Email [SUPPORT_EMAIL] with your Order ID, details of the issue, and clear product/label photos where applicable so our support team can guide the next steps.</p>
HTML,
		],

		// 4. Ayurvedic Product Policies (4 pages).
		'ayurvedic-product-disclaimer' => [
			'title'       => __( 'Ayurvedic Product Disclaimer', 'neolife-ayurveda' ),
			'group'       => 'ayurvedic',
			'excerpt'     => __( 'Important medical, labeling, allergy, and regulatory disclaimer for Ayurvedic products listed on NeoLives Mart.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'content'     => <<<'HTML'
<h2>1. Not a Substitute for Professional Medical Advice</h2>
<p>Product descriptions, traditional references, wellness guides, FAQs, and customer reviews displayed on <strong>NeoLives Mart</strong> are strictly for general informational purposes. <strong>They are not medical advice, clinical diagnosis, or a substitute for guidance from a qualified physician or registered Ayurvedic practitioner.</strong></p>

<h2>2. No Unsupported Disease-Cure or Guaranteed-Result Claims</h2>
<p>Unless explicitly approved by the competent regulatory authority for a specific licensed formulation, products listed on this website are <strong>not represented as guaranteed cures or universal treatments for diseases or serious medical conditions</strong>. Individual responses to Ayurvedic or herbal formulations may vary based on constitution, diet, lifestyle, and underlying health factors.</p>

<h2>3. Follow Product Labels &amp; Approved Directions</h2>
<p>Always read the physical product packaging, batch label, manufacturing/expiry date, ingredient list, dosage directions, and storage warnings supplied by the manufacturer before use. If packaging details differ from website text, follow the physical label and contact [SUPPORT_EMAIL] for clarification before consuming or applying the product.</p>

<h2>4. Allergies, Sensitivities &amp; Special Populations</h2>
<p>Check listed ingredients carefully for potential allergens or sensitivities. Pregnant or nursing individuals, children, older adults, people with chronic medical conditions, or anyone taking prescription medications should consult an appropriately qualified healthcare professional before starting any Ayurvedic or herbal product.</p>

<h2>5. Different Regulatory Statuses</h2>
<p>Not every product sold on NeoLives Mart carries the same regulatory classification. Items may include classical Ayurvedic formulations, proprietary Ayurvedic medicines, herbal food/dietary supplements, cosmetics, or wellness accessories governed by distinct provisions under the Drugs and Cosmetics Act, 1940 (and Ayurvedic, Siddha &amp; Unani rules), FSSAI rules, or Legal Metrology rules as applicable.</p>

<h2>6. Prescription &amp; Practitioner Restrictions</h2>
<p>Where a specific product legally requires practitioner supervision or a valid prescription, product-specific restrictions and prescription verification requirements apply strictly prior to dispatch.</p>

<h2>7. Manufacturer &amp; Regulatory Information</h2>
<p>Accurate manufacturer, marketer, and applicable licence information must be checked directly on each product page and bottle/box label: [DRUG_LICENCE_OR_AYUSH_INFO].</p>
HTML,
		],

		'product-usage-safety' => [
			'title'       => __( 'Product Usage & Safety Information', 'neolife-ayurveda' ),
			'group'       => 'ayurvedic',
			'excerpt'     => __( 'General safe-handling, storage, patch-testing, and adverse-event reporting guidance.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. General Safety Precautions</h2>
<ul>
	<li>Keep all Ayurvedic, herbal, and topical formulations strictly out of reach of children.</li>
	<li>Do not exceed the recommended usage or dosage stated on the product label unless advised by a qualified practitioner.</li>
	<li>Do not use any product whose tamper seal is broken on arrival or whose expiry date has passed.</li>
</ul>

<h2>2. Storage &amp; Handling</h2>
<p>Store products in a cool, dry place away from direct sunlight and moisture, tightly capped after each use, unless the physical label specifies refrigeration or special handling.</p>

<h2>3. External / Topical Preparations</h2>
<p>For oils, creams, pastes, or botanical skincare items, consider performing a small patch test on intact skin prior to regular use, and avoid contact with eyes or open wounds unless explicitly directed for such use.</p>

<h2>4. Interactions &amp; Adverse Reactions</h2>
<p>If you experience any unexpected reaction, discomfort, rash, or symptom after using a product, discontinue use immediately and seek prompt advice from a qualified healthcare professional. You may also notify our support team at [SUPPORT_EMAIL] with the product name and batch number for quality tracking.</p>
HTML,
		],

		'prescription-policy' => [
			'title'       => __( 'Prescription Policy', 'neolife-ayurveda' ),
			'group'       => 'ayurvedic',
			'excerpt'     => __( 'Rules governing prescription-required products, where applicable under Indian law.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'content'     => <<<'HTML'
<h2>1. Applicability</h2>
<p>This policy applies <strong>only where a specific product offered on NeoLives Mart legally requires a valid prescription or practitioner recommendation</strong> under the Drugs and Cosmetics Act, 1940, applicable Ayurvedic/Siddha/Unani rules, or product-specific restrictions. General over-the-counter wellness products, teas, and cosmetics not subject to prescription mandates may be ordered normally.</p>

<h2>2. Verification Through Dedicated Plugins or Processes</h2>
<p>Prescription upload, storage, and verification—where enabled for applicable products—are handled through dedicated WooCommerce-compatible verification tools or authorized review processes rather than theme templates. Current applicability status: [PRESCRIPTION_POLICY_STATUS].</p>

<h2>3. Requirements for a Valid Prescription</h2>
<p>Where required, a submitted prescription should be legible, current, and issued by a qualified registered medical or Ayurvedic practitioner, showing patient name, date, practitioner credentials, and product/dosage directions.</p>

<h2>4. Order Hold or Cancellation</h2>
<p>If a required prescription is missing, illegible, expired, or does not match the ordered item, the order will be placed on hold or cancelled with a refund of prepaid amounts for the affected items.</p>

<h2>5. Privacy of Health Documents</h2>
<p>Any prescription or supporting health record submitted for order verification is treated confidentially and accessed solely by authorized personnel for compliance and fulfillment purposes, in line with our Privacy Policy.</p>
HTML,
		],

		'product-quality-authenticity' => [
			'title'       => __( 'Product Quality & Authenticity Policy', 'neolife-ayurveda' ),
			'group'       => 'ayurvedic',
			'excerpt'     => __( 'Our commitment to accurate sourcing disclosures, proper packaging, and batch/expiry transparency.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Sourcing &amp; Authenticity</h2>
<p><strong>NeoLives Mart</strong> aims to offer genuine products accompanied by accurate manufacturer/marketer labeling, batch numbers, and expiry dates as printed by the licensed manufacturer. We do not invent or display unverified certifications or approvals.</p>

<h2>2. Protective Packaging</h2>
<p>Sensitive oils, herbal preparations, and glass containers are packed with protective cushioning prior to dispatch to reduce the risk of transit breakage or leakage.</p>

<h2>3. Batch &amp; Expiry Verification</h2>
<p>Customers are encouraged to inspect batch numbers, manufacturing dates, and expiry dates upon delivery. If you ever receive a product with an illegible label, broken safety seal, or unexpected physical appearance, please do not use it—contact [SUPPORT_EMAIL] with photos so we can investigate promptly.</p>

<h2>4. Quality &amp; Regulatory Records</h2>
<p>Applicable manufacturer licence or company quality disclosures (verified by the administrator before publishing): [DRUG_LICENCE_OR_AYUSH_INFO].</p>
HTML,
		],

		// 5. Customer Support (3 pages).
		'grievance-redressal-policy' => [
			'title'       => __( 'Grievance Redressal Policy', 'neolife-ayurveda' ),
			'group'       => 'support',
			'excerpt'     => __( 'Dedicated grievance officer details, complaint filing steps, acknowledgement, and statutory escalation procedures.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => true,
			'content'     => <<<'HTML'
<h2>1. Statutory Framework</h2>
<p>In accordance with the Consumer Protection (E-Commerce) Rules, 2020 and applicable provisions of the Information Technology Act, 2000 (and Digital Personal Data Protection Act, 2023 as brought into force), <strong>[LEGAL_BUSINESS_NAME]</strong> maintains a formal grievance redressal mechanism for customers of <strong>[BRAND_NAME]</strong>.</p>

<h2>2. Grievance Officer Details (Administrator-Editable)</h2>
<p><em>[Administrator Note: Do NOT publish this page until verified Grievance Officer details are entered under Appearance → Legal &amp; Policies.]</em></p>
<ul>
	<li><strong>Grievance Officer Name:</strong> [GRIEVANCE_OFFICER_NAME]</li>
	<li><strong>Designation:</strong> [GRIEVANCE_OFFICER_DESIGNATION]</li>
	<li><strong>Official Postal Address:</strong> [GRIEVANCE_OFFICER_ADDRESS]</li>
	<li><strong>Official Email Address:</strong> [GRIEVANCE_OFFICER_EMAIL]</li>
	<li><strong>Contact Telephone Number:</strong> [GRIEVANCE_OFFICER_PHONE]</li>
	<li><strong>Operating Hours:</strong> [SUPPORT_HOURS]</li>
</ul>

<h2>3. How to Submit a Complaint</h2>
<p>Please submit your complaint in writing via email or registered post to the Grievance Officer above, including: (a) your full name and contact details; (b) WooCommerce Order ID (if applicable); (c) a clear summary of the issue; and (d) any supporting photographs, invoices, or prior support ticket numbers.</p>

<h2>4. Acknowledgement &amp; Ticket Tracking</h2>
<p>Upon receipt of a formal grievance, our team assigns a reference/ticket identifier and issues an acknowledgement within applicable statutory timelines (under the Consumer Protection (E-Commerce) Rules, 2020, acknowledgement is generally required within 48 hours of receipt—verify exact internal SLA here: [GRIEVANCE_ACK_WINDOW]).</p>

<h2>5. Investigation &amp; Resolution Timelines</h2>
<p>Complaints are investigated objectively alongside order logs, payment records, courier tracking, and supplier/batch details as relevant, and resolved within the applicable statutory period (under the Consumer Protection (E-Commerce) Rules, 2020, redressal is generally required within one month from receipt—verify internal SLA here: [GRIEVANCE_RESOLUTION_WINDOW]).</p>

<h2>6. Further Escalation</h2>
<p>If your complaint remains unresolved after completion of our internal grievance process, you retain full rights to approach the National Consumer Helpline (NCH) or the appropriate Consumer Disputes Redressal Commission under the Consumer Protection Act, 2019, or the competent statutory authority for data-protection or regulatory complaints.</p>
HTML,
		],

		'customer-support-policy' => [
			'title'       => __( 'Customer Support Policy', 'neolife-ayurveda' ),
			'group'       => 'support',
			'excerpt'     => __( 'How to reach NeoLives Mart customer care, expected response practices, and respectful conduct standards.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Support Channels</h2>
<p>Our customer support team assists shoppers with order placement, delivery tracking, cancellation inquiries, return claims, and account questions:</p>
<ul>
	<li><strong>Email:</strong> [SUPPORT_EMAIL]</li>
	<li><strong>Telephone:</strong> [SUPPORT_PHONE]</li>
	<li><strong>Hours:</strong> [SUPPORT_HOURS]</li>
	<li><strong>Support Address:</strong> [PRINCIPAL_BUSINESS_ADDRESS]</li>
</ul>

<h2>2. Scope of Support</h2>
<p>Customer care staff can help with WooCommerce store navigation, order statuses, payment reconciliation inquiries, and shipping updates. Support staff are <strong>not</strong> authorized to diagnose medical conditions or prescribe treatments; please consult a qualified healthcare professional for medical advice.</p>

<h2>3. Response &amp; Escalation</h2>
<p>Support requests are addressed in queue order during operating hours. If your inquiry is not resolved satisfactorily through standard support, you may escalate it formally using the <a href="[GRIEVANCE_PAGE_URL]">Grievance Redressal Policy</a>.</p>

<h2>4. Safe Communication</h2>
<p>For your security, NeoLives Mart support staff will never ask for your account password, OTP, UPI PIN, full card number, or CVV. Please report suspicious messages claiming to represent NeoLives Mart immediately to [SUPPORT_EMAIL].</p>
HTML,
		],

		'warranty-policy' => [
			'title'       => __( 'Warranty Policy', 'neolife-ayurveda' ),
			'group'       => 'support',
			'excerpt'     => __( 'Applicable warranty notice for durable wellness accessories and shelf-life clarification for consumables.', 'neolife-ayurveda' ),
			'template'    => 'page-templates/page-legal.php',
			'review_flag' => false,
			'content'     => <<<'HTML'
<h2>1. Consumable Ayurvedic &amp; Wellness Products</h2>
<p>Consumable Ayurvedic preparations, herbal powders, capsules, oils, infusions, and personal-care products are governed by their stated <strong>shelf life / expiry date</strong>, seal integrity, and our Return &amp; Refund Policy rather than a conventional hardware warranty.</p>

<h2>2. Durable Accessories &amp; Equipment (Where Applicable)</h2>
<p>If NeoLives Mart offers any non-consumable wellness tools, diffusers, or electrical devices in the future, any applicable manufacturer warranty period, exclusions, and claim instructions will be stated clearly on the respective product listing and included warranty card: [WARRANTY_POLICY_STATUS].</p>

<h2>3. Statutory Rights</h2>
<p>Regardless of warranty applicability, customers retain applicable statutory rights under the Consumer Protection Act, 2019 in respect of defective or unsafe goods.</p>
HTML,
		],
	];
}

/**
 * Default administrator-editable business/legal placeholder settings.
 * Missing verified facts remain empty strings — never fabricated!
 *
 * @return array<string, string>
 */
function neolife_get_legal_settings_defaults(): array {
	return [
		'legal_business_name'       => 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED',
		'brand_name'                => 'NeoLives Mart',
		'website_url'               => 'https://neolivesmart.store',
		'cin_number'                => 'U21003KA2026PTC227457',
		'gstin_number'              => '29AAMCN0647B1ZI',
		'pan_number'                => 'AAMCN0647B',
		'tan_number'                => 'BLRN28099B',
		'udyam_number'              => 'UDYAM-KR-26-0065761',
		'incorporation_date'        => '08/09/2026',
		'gst_registration_date'     => '08/10/2026',
		'directors_list'            => 'Muraleedhara Neelavara Gopalakrishna, Leelavathi',
		'nic_codes'                 => '21003 (Ayurvedic/Unani Pharmaceutical Prep), 10795 (Grinding & Processing of Spices), 10791 (Tea Processing & Blending)',
		'drug_licence_info'         => '',
		'registered_office_address' => 'B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
		'principal_business_address'=> 'B. No. 4-1-38 (1), Saptapadhi, Behind Lions Bhavana, Nayarkere 3rd Cross Road, Near Infinitevl Technologies, Brahmagiri, Amablpady, Udupi - 576101, Karnataka, India',
		'support_email'             => 'neolivesprivatelimited@gmail.com',
		'support_phone'             => '+91 7353969969',
		'support_hours'             => '',
		'grievance_officer_name'    => '',
		'grievance_officer_title'   => '',
		'grievance_officer_address' => 'B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
		'grievance_officer_email'   => 'neolivesprivatelimited@gmail.com',
		'grievance_officer_phone'   => '+91 7353969969',
		'grievance_ack_window'      => '',
		'grievance_res_window'      => '',
		'dispatch_window'           => '',
		'delivery_window'           => '',
		'free_shipping_note'        => '',
		'international_shipping'    => '',
		'rto_policy'                => '',
		'return_window'             => '',
		'unopened_return_policy'    => '',
		'refund_window'             => '',
		'data_retention_summary'    => '',
		'governing_jurisdiction'    => 'Udupi, Karnataka',
		'prescription_status'       => '',
		'warranty_status'           => '',
		'review_status'             => 'draft', // 'draft' or 'verified'.
		'last_updated_override'     => '',
	];
}

/**
 * Retrieve saved legal settings merged with defaults.
 * Auto-fills empty saved fields from verified corporate certificate defaults
 * so existing installations immediately receive verified CIN/GSTIN/PAN/TAN/Udyam
 * while still allowing admins to override any value.
 *
 * @return array<string, string>
 */
function neolife_get_legal_settings(): array {
	$defaults = neolife_get_legal_settings_defaults();
	$saved    = get_option( 'neolife_legal_settings', [] );
	if ( ! is_array( $saved ) ) {
		$saved = [];
	}
	$merged = $defaults;
	foreach ( $saved as $key => $val ) {
		$clean = trim( (string) $val );
		if ( '' !== $clean && array_key_exists( $key, $defaults ) ) {
			$merged[ $key ] = $clean;
		}
	}
	if ( in_array( $merged['legal_business_name'], [ 'NeoLife Wellness Private Limited', 'Neolives Wellness Private Limited' ], true ) ) {
		$merged['legal_business_name'] = 'NEOLIVES WELLNESS CENTER PRIVATE LIMITED';
	}
	return $merged;
}
