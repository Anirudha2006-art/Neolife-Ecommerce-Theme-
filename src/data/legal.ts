export type LegalGroupKey = 'company' | 'shopping' | 'legal' | 'ayurvedic' | 'support';

export interface LegalGroup {
  key: LegalGroupKey;
  title: string;
  description: string;
}

export interface LegalSection {
  heading: string;
  paragraphs?: string[];
  bullets?: string[];
}

export interface LegalPageEntry {
  slug: string;
  title: string;
  group: LegalGroupKey;
  excerpt: string;
  reviewFlag: boolean;
  sections: LegalSection[];
}

export const LEGAL_GROUPS: LegalGroup[] = [
  {
    key: 'company',
    title: 'Company Information',
    description:
      'Learn about Neolives Wellness Center Private Limited, the NeoLives Mart brand, how to reach us, and answers to common questions.',
  },
  {
    key: 'shopping',
    title: 'Shopping Policies',
    description:
      'Clear terms covering shipping, delivery, order cancellation, payments, returns, refunds, and exchanges.',
  },
  {
    key: 'legal',
    title: 'Legal Policies',
    description:
      'Privacy, website terms, terms of sale, cookies, disclaimers, and intellectual property notices.',
  },
  {
    key: 'ayurvedic',
    title: 'Ayurvedic Product Information',
    description:
      'Product disclaimers, usage and safety guidance, prescription applicability, and quality standards.',
  },
  {
    key: 'support',
    title: 'Customer Support',
    description:
      'Grievance redressal mechanism, support channels, escalation steps, and applicable warranty notices.',
  },
];

export const LEGAL_PAGES: LegalPageEntry[] = [
  // 1. Company Information (4)
  {
    slug: 'about-us',
    title: 'About Us',
    group: 'company',
    excerpt: 'Overview of Neolives Wellness Center Private Limited and the NeoLives Mart online Ayurvedic storefront.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Who We Are',
        paragraphs: [
          'NeoLives Mart (https://neolivesmart.store) is the customer-facing online retail brand of Neolives Wellness Center Private Limited, operating in India with pricing listed in Indian Rupees (INR / ₹).',
        ],
      },
      {
        heading: '2. Corporate & Statutory Details',
        paragraphs: ['Verified from official Ministry of Corporate Affairs (MCA), GST, Income Tax, and Ministry of MSME certificates:'],
        bullets: [
          'Legal Entity Name: NEOLIVES WELLNESS CENTER PRIVATE LIMITED',
          'Customer-Facing Brand: NeoLives Mart',
          'Date of Incorporation: 08/09/2026 (Private Limited Company, Limited by Shares)',
          'Authorized Share Capital: ₹10,00,000 (1,00,000 Equity Shares of ₹10 each)',
          'Corporate Identification Number (CIN): U21003KA2026PTC227457',
          'GSTIN: 29AAMCN0647B1ZI (Regular · Effective 08/10/2026 · Udupi Division, Centre)',
          'Company PAN: AAMCN0647B',
          'Company TAN: BLRN28099B',
          'Udyam Registration Number (MSME): UDYAM-KR-26-0065761 (Micro Enterprise · Manufacturing)',
          'NIC Codes: 21003 (Ayurvedic/Unani Pharmaceutical Prep), 10795 (Grinding & Processing of Spices), 10791 (Tea Processing & Blending)',
          'Board of Directors: Muraleedhara Neelavara Gopalakrishna, Leelavathi',
          'Registered Office Address: B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
          'Principal Place of Business (GST REG-06): B. No. 4-1-38 (1), Saptapadhi, Behind Lions Bhavana, Nayarkere 3rd Cross Road, Near Infinitevl Technologies, Brahmagiri, Amablpady, Udupi - 576101, Karnataka, India',
        ],
      },
      {
        heading: '3. Our Focus',
        paragraphs: [
          'NeoLives Mart offers Ayurvedic wellness products, botanical preparations, and related lifestyle goods through a WooCommerce-powered storefront designed for transparent browsing, secure checkout, and clear product information. Specific product licensing, manufacturer, and regulatory details should be displayed on individual product pages where required by applicable Indian law.',
        ],
      },
      {
        heading: '4. Customer Communication',
        paragraphs: [
          'For questions about our company, product catalog, or policies, please reach us via our Contact Us page or email neolivesprivatelimited@gmail.com.',
        ],
      },
    ],
  },
  {
    slug: 'contact-us',
    title: 'Contact Us',
    group: 'company',
    excerpt: 'Official contact channels, business hours, and mailing details for NeoLives Mart.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Customer Support Contact Details',
        paragraphs: ['Please verify and update the following contact details in Appearance → Legal & Policies before publishing:'],
        bullets: [
          'Legal Entity: Neolives Wellness Center Private Limited',
          'Brand: NeoLives Mart',
          'Website: https://neolivesmart.store',
          'Customer Support Email: neolivesprivatelimited@gmail.com',
          'Customer Support Telephone: +91 7353969969',
          'Support Operating Hours: [SUPPORT_HOURS]',
        ],
      },
      {
        heading: '2. Postal Addresses',
        bullets: [
          'Registered Office Address: B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
          'Dispatch / Customer Service Address: B. No. 4-1-38 (1), Saptapadhi, Behind Lions Bhavana, Nayarkere 3rd Cross Road, Near Infinitevl Technologies, Brahmagiri, Amablpady, Udupi - 576101, Karnataka, India',
        ],
      },
      {
        heading: '3. Order & Policy Inquiries',
        paragraphs: [
          'When writing regarding an existing order, please include your WooCommerce Order ID and the email address used at checkout. Never share sensitive payment credentials (full card numbers, CVVs, UPI PINs, or OTPs) over email or phone.',
        ],
      },
      {
        heading: '4. Formal Grievances',
        paragraphs: [
          'For formal complaints or unresolved issues under the Consumer Protection (E-Commerce) Rules, 2020, please refer to our Grievance Redressal Policy for Grievance Officer contact details.',
        ],
      },
    ],
  },
  {
    slug: 'our-brand',
    title: 'Our Brand',
    group: 'company',
    excerpt: 'Our positioning, visual identity, product philosophy, and brand standards for NeoLives Mart.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Traditional Healing. Modern Wellness.',
        paragraphs: [
          'NeoLives Mart extends the wellness mission of Neolives Wellness Center Private Limited into a calm, accessible online shopping destination for customers across India.',
        ],
      },
      {
        heading: '2. Responsible Representation',
        paragraphs: [
          'We strive to present products accurately, with legible labels, clear pricing in INR (₹), honest usage directions, and transparent order policies. We avoid unsupported medical claims, guaranteed-result statements, or unverified certification badges.',
        ],
      },
      {
        heading: '3. Brand Assets & Identity',
        paragraphs: [
          'Our forest green, warm ivory, and muted gold visual identity, together with the NeoLives tree emblem, represent clarity, trust, and continuity. Unauthorized use of NeoLives Mart brand marks is restricted under our Intellectual Property Policy.',
        ],
      },
      {
        heading: '4. Verified Regulatory Disclosures',
        paragraphs: [
          'Where products are governed by the Drugs and Cosmetics Act, 1940, Legal Metrology (Packaged Commodities) Rules, or food-safety regulations, accurate manufacturer, marketer, and licence disclosures must appear on the respective product listing and physical package label: [DRUG_LICENCE_OR_AYUSH_INFO].',
        ],
      },
    ],
  },
  {
    slug: 'faq',
    title: 'Frequently Asked Questions',
    group: 'company',
    excerpt: 'Helpful answers about ordering, payments, shipping, returns, Ayurvedic usage, and account support.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. How do I place an order on NeoLives Mart?',
        paragraphs: [
          'Browse products in our online catalog, select any available variants or quantities, add items to your cart, and proceed to checkout. Orders are confirmed only after successful checkout completion and order acknowledgement as described in our Terms of Sale.',
        ],
      },
      {
        heading: '2. Which currency and payment methods are accepted?',
        paragraphs: [
          'All product prices are displayed in Indian Rupees (INR / ₹). Available payment methods (such as UPI, cards, net banking, wallets, or Cash on Delivery if enabled) are shown dynamically at checkout based on active WooCommerce payment gateways.',
        ],
      },
      {
        heading: '3. Do you deliver to my PIN code?',
        paragraphs: [
          'Serviceability depends on active WooCommerce shipping zones and configured courier partners (including Shiprocket, where enabled). Availability is checked during checkout or on the product page where PIN code checks are enabled.',
        ],
      },
      {
        heading: '4. How can I track my order?',
        paragraphs: [
          'After dispatch, tracking links or AWB details provided by the configured shipping partner are shared through your order updates and your WooCommerce My Account dashboard.',
        ],
      },
      {
        heading: '5. Are Ayurvedic products on this site a substitute for medical advice?',
        paragraphs: [
          'No. Product descriptions are provided for informational purposes only and are not intended to replace consultation with a qualified physician or registered Ayurvedic practitioner.',
        ],
      },
    ],
  },

  // 2. Legal Policies (6)
  {
    slug: 'privacy-policy',
    title: 'Privacy Policy',
    group: 'legal',
    excerpt: 'How NeoLives Mart collects, uses, stores, protects, and shares personal data in India.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Introduction & Applicable Framework',
        paragraphs: [
          'This Privacy Policy explains how Neolives Wellness Center Private Limited, operating NeoLives Mart at https://neolivesmart.store, handles personal data collected through our WordPress and WooCommerce website. This draft references the Information Technology Act, 2000 and the Digital Personal Data Protection Act, 2023 (subject to applicable rules and commencement notifications). It must be reviewed by qualified Indian legal counsel prior to publication.',
        ],
      },
      {
        heading: '2. Personal Information We Collect',
        bullets: [
          'Account Information: Name, username, email address, hashed password, and optional profile details.',
          'Order & Billing Information: Billing name, address, phone number, email, order items, transaction references, and GST details if provided.',
          'Shipping Information: Recipient name, delivery address, PIN code, city, state, phone number, and delivery instructions.',
          'Customer Support & Communications: Messages submitted via forms, emails, product reviews, or grievance filings.',
          'Technical & Usage Data: IP address, browser type, device details, session cookies, and diagnostic logs generated by WordPress, WooCommerce, caching, or security plugins.',
        ],
      },
      {
        heading: '3. Payment Processing & Sensitive Financial Data',
        paragraphs: [
          'Payments made through active third-party payment gateways (such as Razorpay, PayU, or other configured WooCommerce gateways) are processed directly by those gateways. NeoLives Mart does not intentionally collect or store full debit/credit card numbers, CVV, UPI PIN, or net-banking passwords on website servers.',
        ],
      },
      {
        heading: '4. Third-Party Integrations & Data Sharing',
        bullets: [
          'Payment Gateways (e.g., Razorpay, PayU) to authorize payments and issue refunds.',
          'Shipping & Logistics Partners (e.g., Shiprocket and assigned couriers) for PIN serviceability, AWB generation, delivery, and tracking.',
          'Email, SMS & SMTP Providers for transactional order updates and account resets.',
          'Hosting, Security, Firewall & Backup Providers to keep the website available and secure.',
          'Legal & Regulatory Authorities where required by applicable Indian law.',
        ],
      },
      {
        heading: '5. Data Retention & Security',
        paragraphs: [
          'Personal data is retained only as long as necessary to fulfill order processing, customer support, and statutory accounting/tax retention requirements: [DATA_RETENTION_PERIOD_SUMMARY].',
          'We implement reasonable technical and organizational measures (HTTPS/TLS encryption, access controls, regular updates, and security plugins), though no internet transmission can be guaranteed completely secure.',
        ],
      },
      {
        heading: '6. Your Rights & Grievance Officer',
        paragraphs: [
          'Subject to applicable Indian law, you may request access, correction, updating, or erasure of your personal data by contacting our privacy team or Grievance Officer.',
        ],
        bullets: [
          'Privacy / Support Email: neolivesprivatelimited@gmail.com',
          'Grievance Officer: [GRIEVANCE_OFFICER_NAME], [GRIEVANCE_OFFICER_DESIGNATION]',
          'Official Address: B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
          'Grievance Email & Phone: neolivesprivatelimited@gmail.com | +91 7353969969',
        ],
      },
    ],
  },
  {
    slug: 'terms-and-conditions',
    title: 'Terms & Conditions',
    group: 'legal',
    excerpt: 'General terms governing access to and use of the NeoLives Mart website and customer accounts.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Acceptance of Terms',
        paragraphs: [
          'These Terms & Conditions govern access to and use of https://neolivesmart.store, operated by Neolives Wellness Center Private Limited under the brand NeoLives Mart. Nothing in these Terms waives, limits, or excludes mandatory consumer rights under Indian law, including the Consumer Protection Act, 2019.',
        ],
      },
      {
        heading: '2. Website Usage & Account Registration',
        paragraphs: [
          'Placing orders requires legal capacity to contract under the Indian Contract Act, 1872. Account holders must provide accurate information and safeguard login credentials.',
        ],
      },
      {
        heading: '3. Product Information, Pricing & Order Acceptance',
        paragraphs: [
          'Prices are displayed in INR (₹). Product images are illustrative; verify physical packaging labels on receipt. Order confirmations acknowledge receipt of an order request; binding acceptance occurs upon processing/dispatch confirmation as stated in our Terms of Sale.',
        ],
      },
      {
        heading: '4. Limitation of Liability',
        paragraphs: [
          'To the extent permitted by applicable Indian law—and without limiting mandatory statutory consumer protections, product-liability obligations, or liability for fraud or gross negligence—Neolives Wellness Center Private Limited is not liable for indirect losses arising solely from temporary website downtime or unauthorized misuse.',
        ],
      },
      {
        heading: '5. Governing Law & Dispute Resolution',
        paragraphs: [
          'These Terms are governed by the laws of India. Subject to mandatory consumer-forum jurisdiction rules, courts located at Udupi, Karnataka shall have jurisdiction over disputes.',
        ],
      },
    ],
  },
  {
    slug: 'terms-of-sale',
    title: 'Terms of Sale',
    group: 'legal',
    excerpt: 'Specific commercial terms applicable to every purchase placed through WooCommerce on NeoLives Mart.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Pricing, Taxes & Invoices',
        bullets: [
          'All prices are displayed in Indian Rupees (INR / ₹).',
          'Applicable GST and any shipping or COD charges are shown clearly at checkout before payment.',
          'Seller GSTIN: 29AAMCN0647B1ZI · Seller PAN: AAMCN0647B · CIN: U21003KA2026PTC227457.',
        ],
      },
      {
        heading: '2. Contract Formation & Promotions',
        paragraphs: [
          'A binding sale contract forms when an order is accepted for dispatch, subject to stock verification, payment clearance, and applicable prescription verification. Coupon codes apply strictly within their stated validity rules in WooCommerce.',
        ],
      },
      {
        heading: '3. Risk of Loss & Consumer Rights',
        paragraphs: [
          'Risk of physical loss passes upon confirmed delivery to the checkout shipping address, subject to our Return & Refund Policy for transit-damaged, defective, or missing shipments. Statutory rights under the Consumer Protection Act, 2019 remain preserved.',
        ],
      },
    ],
  },
  {
    slug: 'website-disclaimer',
    title: 'Website Disclaimer',
    group: 'legal',
    excerpt: 'General informational disclaimer regarding website content, external links, and availability.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. General Information Only',
        paragraphs: [
          'Content published on https://neolivesmart.store is provided for general informational and retail shopping purposes. No website article, product description, or FAQ constitutes medical advice or clinical diagnosis.',
        ],
      },
      {
        heading: '2. External Links & Technical Availability',
        paragraphs: [
          'External websites linked from payment gateways, courier portals, or social channels operate under their own terms and privacy policies. Temporary maintenance or hosting outages may occasionally affect site access.',
        ],
      },
    ],
  },
  {
    slug: 'cookie-policy',
    title: 'Cookie Policy',
    group: 'legal',
    excerpt: 'How essential, preference, and optional cookies operate on NeoLives Mart.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Categories of Cookies Used',
        bullets: [
          'Strictly Necessary Storefront Cookies: Used by WordPress and WooCommerce for cart items, logins, checkout security, and CSRF protection.',
          'Preference Storage: Remembers selections such as the English / ಕನ್ನಡ hero language switcher (nl_store_lang).',
          'Analytics & Marketing Cookies (If Enabled): Only placed if configured by the store administrator. [ADMINISTRATOR_ANALYTICS_NOTE]',
        ],
      },
      {
        heading: '2. Managing Cookies',
        paragraphs: [
          'You may block or clear cookies via browser settings at any time; disabling strictly necessary cookies may interrupt cart or checkout features.',
        ],
      },
    ],
  },
  {
    slug: 'intellectual-property-policy',
    title: 'Intellectual Property Policy',
    group: 'legal',
    excerpt: 'Ownership rules and reporting procedures for NeoLives Mart trademarks, branding, and content.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Ownership & Permitted Use',
        paragraphs: [
          'Website text, design elements, graphics, and brand marks including NeoLives Mart and the NeoLives emblem are owned by or licensed to Neolives Wellness Center Private Limited. Content may be viewed and printed strictly for personal, non-commercial shopping.',
        ],
      },
      {
        heading: '2. Trademark Representation',
        paragraphs: [
          'Trademark filings, prosecution, and related IP matters for NEOLIVES WELLNESS CENTER PRIVATE LIMITED are authorized under Power of Attorney (dated 10/10/2026, Udupi) through Navaneetha D, Advocate, DE-NOVA LAW ASSOCIATES, Bangalore (Attorney Agent No. 28307).',
        ],
      },
      {
        heading: '3. Reporting Infringement',
        paragraphs: [
          'Written IP concerns with proof of ownership and relevant URLs may be submitted to neolivesprivatelimited@gmail.com or our Grievance Officer.',
        ],
      },
    ],
  },

  // 3. Shopping Policies (5)
  {
    slug: 'shipping-delivery-policy',
    title: 'Shipping & Delivery Policy',
    group: 'shopping',
    excerpt: 'Delivery coverage, shipping charges, PIN code serviceability, tracking, and transit exception handling.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Delivery Coverage & PIN Code Serviceability',
        paragraphs: [
          'NeoLives Mart delivers across serviceable Indian PIN codes through active WooCommerce shipping zones and configured courier partners (including Shiprocket, where enabled). International shipping status: [INTERNATIONAL_SHIPPING_STATUS].',
        ],
      },
      {
        heading: '2. Processing, Dispatch & Estimated Delivery',
        bullets: [
          'Order Dispatch Window: [ORDER_DISPATCH_WINDOW]',
          'Estimated Delivery Period: [ESTIMATED_DELIVERY_WINDOW]',
          'Free Shipping Threshold (verify against live WooCommerce settings): [FREE_SHIPPING_THRESHOLD_NOTE]',
        ],
      },
      {
        heading: '3. Tracking, COD & Failed Deliveries',
        paragraphs: [
          'AWB tracking links are shared once dispatched. COD availability depends on live checkout and courier settings. Undelivered RTO parcels follow our verified policy: [RTO_HANDLING_POLICY].',
        ],
      },
      {
        heading: '4. Damaged or Missing Shipments',
        paragraphs: [
          'Please photograph any damaged, leaking, or tampered parcel on arrival and contact neolivesprivatelimited@gmail.com promptly so we can review and assist under our Return & Refund Policy.',
        ],
      },
    ],
  },
  {
    slug: 'return-refund-policy',
    title: 'Return & Refund Policy',
    group: 'shopping',
    excerpt: 'Eligibility criteria, damaged or expired item claims, non-returnable items, and refund processing details.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Consumer-Fair Return Principles',
        paragraphs: [
          'Nothing in this policy excludes statutory rights under the Consumer Protection Act, 2019 for defective, spurious, damaged, expired, misdescribed, or incorrectly delivered goods. Return claim request window: [RETURN_REQUEST_WINDOW].',
        ],
      },
      {
        heading: '2. Eligible Reasons & Non-Returnable Exceptions',
        bullets: [
          'Eligible: Damaged/leaking items, wrong products, missing items, expired items, and eligible unopened returns per [UNOPENED_RETURN_POLICY].',
          'Generally Non-Returnable (where legally permissible): Opened, unsealed, partially consumed, or customer-damaged consumables for change-of-mind reasons.',
        ],
      },
      {
        heading: '3. Refund Approval & Processing',
        paragraphs: [
          'Approved refunds are returned to the original payment method (or verified bank details for COD orders). Administrator-verified refund processing window: [REFUND_PROCESSING_WINDOW].',
        ],
      },
    ],
  },
  {
    slug: 'order-cancellation-policy',
    title: 'Order Cancellation Policy',
    group: 'shopping',
    excerpt: 'How and when orders can be cancelled by customers or by the store, plus refund handling.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Cancellation Before & After Dispatch',
        paragraphs: [
          'Request cancellation before dispatch by contacting neolivesprivatelimited@gmail.com or +91 7353969969 with your Order ID. Orders already handed to the courier with an active AWB generally cannot be intercepted as a standard cancellation.',
        ],
      },
      {
        heading: '2. Refunds on Cancelled Prepaid Orders',
        paragraphs: [
          'Eligible prepaid cancellations are refunded via the original payment gateway. Expected refund settlement window: [REFUND_PROCESSING_WINDOW].',
        ],
      },
    ],
  },
  {
    slug: 'payment-policy',
    title: 'Payment Policy',
    group: 'shopping',
    excerpt: 'Supported payment modes, INR pricing, gateway security, failed transactions, and COD rules.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Accepted Currency & Secure Gateways',
        paragraphs: [
          'All transactions are billed in INR (₹) via enabled WooCommerce payment gateways (such as Razorpay, PayU, or COD where enabled). NeoLives Mart does not store raw card numbers, CVVs, or UPI PINs.',
        ],
      },
      {
        heading: '2. Failed or Duplicate Debits',
        paragraphs: [
          'If a debit occurs on a pending or failed order, allow automatic gateway reconciliation before reordering, and share the payment reference ID with neolivesprivatelimited@gmail.com if unresolved.',
        ],
      },
    ],
  },
  {
    slug: 'exchange-policy',
    title: 'Exchange Policy',
    group: 'shopping',
    excerpt: 'When exchanges or replacements are offered for damaged, incorrect, or eligible unopened products.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Eligibility & Hygiene Conditions',
        paragraphs: [
          'Replacements apply subject to stock availability for damaged, defective, expired, incorrect, or eligible unopened items reported within [RETURN_REQUEST_WINDOW]. Opened consumables cannot be exchanged for preference reasons.',
        ],
      },
    ],
  },

  // 4. Ayurvedic Product Policies (4)
  {
    slug: 'ayurvedic-product-disclaimer',
    title: 'Ayurvedic Product Disclaimer',
    group: 'ayurvedic',
    excerpt: 'Important medical, labeling, allergy, and regulatory disclaimer for Ayurvedic products listed on NeoLives Mart.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Not a Substitute for Professional Medical Advice',
        paragraphs: [
          'Product descriptions, traditional references, wellness guides, FAQs, and customer reviews on NeoLives Mart are strictly informational and are not medical advice, clinical diagnosis, or a substitute for guidance from a qualified physician or registered Ayurvedic practitioner.',
        ],
      },
      {
        heading: '2. No Unsupported Disease-Cure Claims',
        paragraphs: [
          'Unless explicitly approved by the competent authority for a licensed formulation, products are not represented as guaranteed cures or universal treatments for diseases. Always follow the physical product label, dosage instructions, and allergy warnings.',
        ],
      },
      {
        heading: '3. Regulatory Status & Manufacturer Details',
        paragraphs: [
          'Different products may hold different regulatory classifications under the Drugs and Cosmetics Act, 1940 (Ayurvedic, Siddha & Unani rules), FSSAI rules, or Legal Metrology rules. Verified manufacturer / licence info: [DRUG_LICENCE_OR_AYUSH_INFO].',
        ],
      },
    ],
  },
  {
    slug: 'product-usage-safety',
    title: 'Product Usage & Safety Information',
    group: 'ayurvedic',
    excerpt: 'General safe-handling, storage, patch-testing, and adverse-event reporting guidance.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Safe Handling & Storage',
        bullets: [
          'Keep all formulations out of reach of children and do not exceed label directions.',
          'Do not use products with broken tamper seals or past expiry.',
          'Store in a cool, dry place away from direct sunlight unless the label instructs otherwise.',
          'Patch-test topical oils and skincare preparations on intact skin prior to regular use.',
        ],
      },
      {
        heading: '2. Adverse Reactions',
        paragraphs: [
          'If any unexpected reaction occurs, discontinue use immediately and consult a qualified healthcare professional. Notify neolivesprivatelimited@gmail.com with the batch number for quality tracking.',
        ],
      },
    ],
  },
  {
    slug: 'prescription-policy',
    title: 'Prescription Policy',
    group: 'ayurvedic',
    excerpt: 'Rules governing prescription-required products, where applicable under Indian law.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Applicability & Verification',
        paragraphs: [
          'Applies only where a specific formulation legally requires a valid prescription or practitioner recommendation under Indian law. Current status: [PRESCRIPTION_POLICY_STATUS].',
        ],
      },
      {
        heading: '2. Valid Prescription & Confidentiality',
        paragraphs: [
          'Submitted prescriptions must be legible, current, and issued by a qualified registered practitioner. Orders lacking valid verification are held or cancelled with a refund of prepaid amounts. Health documents are kept confidential under our Privacy Policy.',
        ],
      },
    ],
  },
  {
    slug: 'product-quality-authenticity',
    title: 'Product Quality & Authenticity Policy',
    group: 'ayurvedic',
    excerpt: 'Our commitment to accurate sourcing disclosures, proper packaging, and batch/expiry transparency.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Packaging & Traceability',
        paragraphs: [
          'Products are dispatched with protective cushioning and intact manufacturer labeling showing batch numbers and expiry dates. Verified quality/licence details: [DRUG_LICENCE_OR_AYUSH_INFO].',
        ],
      },
    ],
  },

  // 5. Customer Support (3)
  {
    slug: 'grievance-redressal-policy',
    title: 'Grievance Redressal Policy',
    group: 'support',
    excerpt: 'Dedicated grievance officer details, complaint filing steps, acknowledgement, and statutory escalation procedures.',
    reviewFlag: true,
    sections: [
      {
        heading: '1. Grievance Officer Details (Administrator-Editable)',
        paragraphs: ['Do NOT publish this policy until verified Grievance Officer particulars are populated in Appearance → Legal & Policies.'],
        bullets: [
          'Grievance Officer Name: [GRIEVANCE_OFFICER_NAME]',
          'Designation: [GRIEVANCE_OFFICER_DESIGNATION]',
          'Official Postal Address: B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka, India',
          'Official Email Address: neolivesprivatelimited@gmail.com',
          'Contact Telephone Number: +91 7353969969',
          'Operating Hours: [SUPPORT_HOURS]',
        ],
      },
      {
        heading: '2. Acknowledgement & Resolution Timelines',
        bullets: [
          'Acknowledgement SLA: [GRIEVANCE_ACK_WINDOW] (Consumer Protection (E-Commerce) Rules, 2020 generally require acknowledgement within 48 hours).',
          'Resolution SLA: [GRIEVANCE_RESOLUTION_WINDOW] (generally within one month from receipt).',
        ],
      },
      {
        heading: '3. Further Escalation',
        paragraphs: [
          'Customers retain full rights to approach the National Consumer Helpline (NCH) or the appropriate Consumer Disputes Redressal Commission under the Consumer Protection Act, 2019.',
        ],
      },
    ],
  },
  {
    slug: 'customer-support-policy',
    title: 'Customer Support Policy',
    group: 'support',
    excerpt: 'How to reach NeoLives Mart customer care, expected response practices, and respectful conduct standards.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Support Channels',
        bullets: [
          'Email: neolivesprivatelimited@gmail.com',
          'Telephone: +91 7353969969',
          'Hours: [SUPPORT_HOURS]',
          'Address: B. No. 4-1-38 (1), Saptapadhi, Behind Lions Bhavana, Nayarkere 3rd Cross Road, Near Infinitevl Technologies, Brahmagiri, Amablpady, Udupi - 576101, Karnataka, India',
        ],
      },
      {
        heading: '2. Safe Communication',
        paragraphs: [
          'NeoLives Mart staff never diagnose medical conditions and never ask for passwords, OTPs, UPI PINs, full card numbers, or CVVs.',
        ],
      },
    ],
  },
  {
    slug: 'warranty-policy',
    title: 'Warranty Policy',
    group: 'support',
    excerpt: 'Applicable warranty notice for durable wellness accessories and shelf-life clarification for consumables.',
    reviewFlag: false,
    sections: [
      {
        heading: '1. Consumables vs. Durable Accessories',
        paragraphs: [
          'Consumable Ayurvedic preparations are governed by their printed shelf life / expiry date and our Return & Refund Policy. Applicable warranty terms for any durable wellness accessories: [WARRANTY_POLICY_STATUS].',
        ],
      },
    ],
  },
];
