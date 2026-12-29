/**
 * NeoLives Mart Enterprise — Full Kannada (ಕನ್ನಡ) UI Translator (Pure Vanilla JS)
 * Mirrors src/i18n/kn.ts for WordPress + WooCommerce storefront pages.
 * Keeps proper CSV product names, SKUs, prices (₹), URLs, and emails untouched.
 */
(function () {
	'use strict';

	var DICT = {
		'NeoLives Mart': 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್',
		'Neolives Wellness Center Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
		'NEOLIVES WELLNESS CENTER PRIVATE LIMITED': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
		'Neolives Wellness Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
		'NeoLife Wellness Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
		'Traditional Healing. Modern Wellness.': 'ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
		'Ancient Wisdom. Modern Wellness.': 'ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
		'neolivesmart.store · Ancient Wisdom. Modern Wellness.': 'neolivesmart.store · ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
		'neolivesmart.store · Traditional Healing. Modern Wellness.': 'neolivesmart.store · ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
		'Ancient Wisdom. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).':
			'ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ. ಭಾರತದಾದ್ಯಂತ ಗ್ರಾಹಕರಿಗೆ ಸೇವೆ ಸಲ್ಲಿಸುವ ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್‌ನ ಆನ್‌ಲೈನ್ ಮಳಿಗೆ (INR ₹).',
		'Complimentary standard shipping across India on orders above ₹999 · Secure UPI, Cards & COD':
			'₹999 ಮೇಲ್ಪಟ್ಟ ಆರ್ಡರ್‌ಗಳಿಗೆ ಭಾರತದಾದ್ಯಂತ ಉಚಿತ ವಿತರಣೆ · ಸುರಕ್ಷಿತ UPI, ಕಾರ್ಡ್‌ಗಳು ಮತ್ತು COD',
		'Home': 'ಮುಖಪುಟ',
		'Shop': 'ಅಂಗಡಿ',
		'All Products': 'ಎಲ್ಲಾ ಉತ್ಪನ್ನಗಳು',
		'About': 'ನಮ್ಮ ಬಗ್ಗೆ',
		'About Us': 'ನಮ್ಮ ಬಗ್ಗೆ',
		'Our Brand': 'ನಮ್ಮ ಬ್ರಾಂಡ್',
		'Track Order': 'ಆರ್ಡರ್ ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
		'Track Your Order': 'ನಿಮ್ಮ ಆರ್ಡರ್ ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
		'Contact': 'ಸಂಪರ್ಕಿಸಿ',
		'Contact Us': 'ನಮ್ಮನ್ನು ಸಂಪರ್ಕಿಸಿ',
		'Account': 'ಖಾತೆ',
		'My Account': 'ನನ್ನ ಖಾತೆ',
		'Login': 'ಲಾಗಿನ್',
		'Sign In': 'ಸೈನ್ ಇನ್',
		'Sign Up': 'ಸೈನ್ ಅಪ್',
		'Logout': 'ಲಾಗ್ ಔಟ್',
		'Register': 'ನೋಂದಣಿ',
		'Cart': 'ಬ್ಯಾಗ್',
		'Bag': 'ಬ್ಯಾಗ್',
		'Your Cart': 'ನಿಮ್ಮ ಬ್ಯಾಗ್',
		'Your Bag': 'ನಿಮ್ಮ ಬ್ಯಾಗ್',
		'Wishlist': 'ಇಷ್ಟಪಟ್ಟಿ',
		'Search': 'ಹುಡುಕಿ',
		'Search Ayurvedic products': 'ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳನ್ನು ಹುಡುಕಿ',
		'Search Ayurvedic products, herbs...': 'ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು, ಗಿಡಮೂಲಿಕೆಗಳನ್ನು ಹುಡುಕಿ...',
		'Search formulations, botanicals, or SKU...': 'ಆಯುರ್ವೇದ ಔಷಧಗಳು, ಗಿಡಮೂಲಿಕೆಗಳು ಅಥವಾ SKU ಹುಡುಕಿ...',
		'Search products': 'ಉತ್ಪನ್ನಗಳನ್ನು ಹುಡುಕಿ',
		'Shop Now': 'ಈಗ ಖರೀದಿಸಿ',
		'Shop Formulations': 'ಉತ್ಪನ್ನಗಳನ್ನು ಖರೀದಿಸಿ',
		'View All': 'ಎಲ್ಲವನ್ನೂ ನೋಡಿ',
		'Quick View': 'ತ್ವರಿತ ನೋಟ',
		'Add to cart': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಿ',
		'Add to Cart': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಿ',
		'Add to Bag': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಿ',
		'Buy Now': 'ಈಗಲೇ ಖರೀದಿಸಿ',
		'Proceed to checkout': 'ಚೆಕ್‌ಔಟ್‌ಗೆ ಮುಂದುವರಿಯಿರಿ',
		'Proceed to Checkout': 'ಚೆಕ್‌ಔಟ್‌ಗೆ ಮುಂದುವರಿಯಿರಿ',
		'View cart': 'ಬ್ಯಾಗ್ ನೋಡಿ',
		'View Cart': 'ಬ್ಯಾಗ್ ನೋಡಿ',
		'Update cart': 'ಬ್ಯಾಗ್ ನವೀಕರಿಸಿ',
		'Apply coupon': 'ಕೂಪನ್ ಅನ್ವಯಿಸಿ',
		'Coupon code': 'ಕೂಪನ್ ಕೋಡ್',
		'Checkout': 'ಚೆಕ್‌ಔಟ್',
		'Place order': 'ಆರ್ಡರ್ ಮಾಡಿ',
		'Subtotal': 'ಉಪಮೊತ್ತ',
		'Shipping': 'ವಿತರಣೆ',
		'Total': 'ಒಟ್ಟು ಮೊತ್ತ',
		'In stock': 'ಸ್ಟಾಕ್‌ನಲ್ಲಿದೆ',
		'Out of stock': 'ಸ್ಟಾಕ್ ಮುಗಿದಿದೆ',
		'Description': 'ವಿವರಣೆ',
		'Additional information': 'ಹೆಚ್ಚುವರಿ ಮಾಹಿತಿ',
		'Product Specifications': 'ಉತ್ಪನ್ನದ ವಿವರಗಳು',
		'Reviews': 'ವಿಮರ್ಶೆಗಳು',
		'Related products': 'ಸಂಬಂಧಿತ ಉತ್ಪನ್ನಗಳು',
		'Categories': 'ವರ್ಗಗಳು',
		'Shop by Category': 'ವರ್ಗದ ಪ್ರಕಾರ ಖರೀದಿಸಿ',
		'Shop by Wellness Need': 'ಆರೋಗ್ಯ ಅಗತ್ಯದ ಪ್ರಕಾರ ಖರೀದಿಸಿ',
		'Browse by Practice': 'ಪದ್ಧತಿಯ ಪ್ರಕಾರ ನೋಡಿ',
		'Most Ordered': 'ಹೆಚ್ಚು ಆರ್ಡರ್ ಮಾಡಲಾದವು',
		'Bestsellers': 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು',
		'Explore Bestsellers': 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು',
		'Fresh Additions': 'ಹೊಸ ಸೇರ್ಪಡೆಗಳು',
		'New Arrivals': 'ಹೊಸ ಉತ್ಪನ್ನಗಳು',
		'Featured Collection': 'ವಿಶೇಷ ಸಂಗ್ರಹ',
		'Explore Collection': 'ಸಂಗ್ರಹವನ್ನು ನೋಡಿ',
		'Our Philosophy': 'ನಮ್ಮ ತತ್ತ್ವಶಾಸ್ತ್ರ',
		'Our Story': 'ನಮ್ಮ ಕಥೆ',
		'Read Our Story': 'ನಮ್ಮ ಕಥೆಯನ್ನು ಓದಿ',
		'Our Promise': 'ನಮ್ಮ ಭರವಸೆ',
		'Why Choose NeoLives Mart?': 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್ ಏಕೆ?',
		'Pan-India Dispatch': 'ಭಾರತದಾದ್ಯಂತ ವಿತರಣೆ',
		'Tracked delivery to serviceable PIN codes': 'ಸೇವೆಯ ಪಿನ್ ಕೋಡ್‌ಗಳಿಗೆ ಟ್ರ್ಯಾಕ್ಡ್ ವಿತರಣೆ',
		'Secure Indian Checkout': 'ಸುರಕ್ಷಿತ ಭಾರತೀಯ ಚೆಕ್‌ಔಟ್',
		'UPI, debit/credit cards, net banking & COD': 'UPI, ಡೆಬಿಟ್/ಕ್ರೆಡಿಟ್ ಕಾರ್ಡ್‌ಗಳು, ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ ಮತ್ತು COD',
		'Protective Packaging': 'ಸುರಕ್ಷಿತ ಪ್ಯಾಕೇಜಿಂಗ್',
		'Sealed bottles packed carefully for transit': 'ಸಾರಿಗೆಗಾಗಿ ಎಚ್ಚರಿಕೆಯಿಂದ ಪ್ಯಾಕ್ ಮಾಡಲಾದ ಬಾಟಲಿಗಳು',
		'Coastal Karnataka Heritage': 'ಕರಾವಳಿ ಕರ್ನಾಟಕದ ಪರಂಪರೆ',
		'Classical Botanical Formulations': 'ಶಾಸ್ತ್ರೀಯ ಗಿಡಮೂಲಿಕೆ ಔಷಧಗಳು',
		'Protective Amber Glass Packaging': 'ಸುರಕ್ಷಿತ ಅಂಬರ್ ಗ್ಲಾಸ್ ಪ್ಯಾಕೇಜಿಂಗ್',
		'Tracked Pan-India Dispatch': 'ಭಾರತದಾದ್ಯಂತ ಟ್ರ್ಯಾಕ್ಡ್ ವಿತರಣೆ',
		'UPI, Cards, Net Banking & COD': 'UPI, ಕಾರ್ಡ್‌ಗಳು, ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ ಮತ್ತು COD',
		'Transparent Legal & Policy Centre': 'ಪಾರದರ್ಶಕ ಕಾನೂನು ಮತ್ತು ನೀತಿ ಕೇಂದ್ರ',
		'Store highlights': 'ಅಂಗಡಿ ವಿಶೇಷಗಳು',
		'Google & Store Reviews': 'Google ಮತ್ತು ಅಂಗಡಿ ವಿಮರ್ಶೆಗಳು',
		'Write a Review': 'ವಿಮರ್ಶೆ ಬರೆಯಿರಿ',
		'Write a Review on Google': 'Google ನಲ್ಲಿ ವಿಮರ್ಶೆ ಬರೆಯಿರಿ',
		'Submit Review': 'ವಿಮರ್ಶೆ ಸಲ್ಲಿಸಿ',
		'Customer Reviews': 'ಗ್ರಾಹಕರ ವಿಮರ್ಶೆಗಳು',
		'Customer Service': 'ಗ್ರಾಹಕ ಸೇವೆ',
		'FAQ': 'ಪದೇ ಪದೇ ಕೇಳುವ ಪ್ರಶ್ನೆಗಳು',
		'Shipping & Delivery': 'ವಿತರಣೆ ಮತ್ತು ಸಾಗಾಟ',
		'Returns & Refunds': 'ವಾಪಸಾತಿ ಮತ್ತು ಮರುಪಾವತಿ',
		'Order Cancellation': 'ಆರ್ಡರ್ ರದ್ದತಿ',
		'Legal': 'ಕಾನೂನು',
		'Legal & Policies': 'ಕಾನೂನು ಮತ್ತು ನೀತಿಗಳು',
		'All Legal & Policies': 'ಎಲ್ಲಾ ಕಾನೂನು ಮತ್ತು ನೀತಿಗಳು',
		'Privacy Policy': 'ಗೌಪ್ಯತಾ ನೀತಿ',
		'Terms & Conditions': 'ನಿಯಮಗಳು ಮತ್ತು ಷರತ್ತುಗಳು',
		'Terms of Sale': 'ಮಾರಾಟದ ನಿಯಮಗಳು',
		'Cookie Policy': 'ಕುಕೀ ನೀತಿ',
		'Disclaimer': 'ಹಕ್ಕು ನಿರಾಕರಣೆ',
		'Ayurvedic Information': 'ಆಯುರ್ವೇದ ಮಾಹಿತಿ',
		'Product Safety': 'ಉತ್ಪನ್ನದ ಸುರಕ್ಷತೆ',
		'Product Disclaimer': 'ಉತ್ಪನ್ನ ಹಕ್ಕು ನಿರಾಕರಣೆ',
		'Prescription Policy': 'ವೈದ್ಯರ ಚೀಟಿ ನೀತಿ',
		'Grievance': 'ದೂರು',
		'Grievance Redressal': 'ದೂರು ಪರಿಹಾರ',
		'Customer Support': 'ಗ್ರಾಹಕ ಬೆಂಬಲ',
		'Net Qty': 'ನಿವ್ವಳ ಪ್ರಮಾಣ',
		'Dosage Form': 'ಔಷಧದ ರೂಪ',
		'Type': 'ಪ್ರಕಾರ',
		'Manufacturer': 'ತಯಾರಕರು',
		'Expiry Date': 'ಮುಕ್ತಾಯ ದಿನಾಂಕ',
		'Weight (kg)': 'ತೂಕ (ಕೆಜಿ)',
		'Patent': 'ಪೇಟೆಂಟ್',
		'Classical': 'ಶಾಸ್ತ್ರೀಯ',
		'Panchagavya': 'ಪಂಚಗವ್ಯ',
		'Folklore': 'ಜಾನಪದ',
		'Tablets': 'ಮಾತ್ರೆಗಳು',
		'Syrup': 'ಸಿರಪ್',
		'Capsule': 'ಕ್ಯಾಪ್ಸೂಲ್',
		'Cream': 'ಕ್ರೀಮ್',
		'Kashayam': 'ಕಷಾಯಂ',
		'Arishta': 'ಅರಿಷ್ಟ',
		'Drops': 'ಹನಿಗಳು',
		'Liquid': 'ದ್ರವ',
		'Powder': 'ಪುಡಿ',
		'Churna': 'ಚೂರ್ಣ',
		'Oil': 'ತೈಲ',
		'Shampoo': 'ಶಾಂಪೂ',
		'Soap': 'ಸಾಬೂನು',
		'Gel': 'ಜೆಲ್',
		'Roll On': 'ರೋಲ್ ಆನ್',
		'Spray': 'ಸ್ಪ್ರೇ',
		'Leha': 'ಲೇಹ',
		'Lotion': 'ಲೋಶನ್',
		'Taila': 'ತೈಲ',
		'Suppositories': 'ಸಪೊಸಿಟರಿಗಳು',
		'Paste': 'ಪೇಸ್ಟ್',
		'Inhaler': 'ಇನ್ಹೇಲರ್',
		'Balm': 'ಬಾಮ್',
		'Lepa / Cream': 'ಲೇಪ / ಕ್ರೀಮ್',
		'Tonic': 'ಟಾನಿಕ್',
		'Semi Solid': 'ಅರೆ ಘನ',
		'Previous': 'ಹಿಂದಿನದು',
		'Next': 'ಮುಂದಿನದು',
		'Close': 'ಮುಚ್ಚಿ',
		'Pause slideshow': 'ಸ್ಲೈಡ್‌ಶೋ ವಿರಮಿಸಿ',
		'Play slideshow': 'ಸ್ಲೈಡ್‌ಶೋ ಪ್ಲೇ ಮಾಡಿ',
		'Seasonal Reading & Guides': 'ಋತುಮಾನದ ಲೇಖನಗಳು ಮತ್ತು ಮಾರ್ಗದರ್ಶಿಗಳು',
		'Newsletter & Offers': 'ಸುದ್ದಿಪತ್ರ ಮತ್ತು ಕೊಡುಗೆಗಳು',
		'Subscribe': 'ಚಂದಾದಾರರಾಗಿ',
		'Your email address': 'ನಿಮ್ಮ ಇಮೇಲ್ ವಿಳಾಸ',
		'Default sorting': 'ಡೀಫಾಲ್ಟ್ ವಿಂಗಡಣೆ',
		'Sort by popularity': 'ಜನಪ್ರಿಯತೆಯ ಪ್ರಕಾರ',
		'Sort by average rating': 'ರೇಟಿಂಗ್ ಪ್ರಕಾರ',
		'Sort by latest': 'ಹೊಸದರ ಪ್ರಕಾರ',
		'Sort by price: low to high': 'ಬೆಲೆ: ಕಡಿಮೆಯಿಂದ ಹೆಚ್ಚಿಗೆ',
		'Sort by price: high to low': 'ಬೆಲೆ: ಹೆಚ್ಚಿನಿಂದ ಕಡಿಮೆಗೆ',
		'Return to shop': 'ಅಂಗಡಿಗೆ ಹಿಂತಿರುಗಿ',
		'No products were found matching your selection.': 'ನಿಮ್ಮ ಆಯ್ಕೆಗೆ ಹೊಂದಿಕೆಯಾಗುವ ಉತ್ಪನ್ನಗಳು ಕಂಡುಬಂದಿಲ್ಲ.'
	};

	var LOWER = {};
	Object.keys(DICT).forEach(function (k) {
		LOWER[k.toLowerCase()] = DICT[k];
	});

	var SKIP_TAGS = { SCRIPT: 1, STYLE: 1, NOSCRIPT: 1, CODE: 1, PRE: 1, SVG: 1, PATH: 1, TEXTAREA: 1 };
	var ATTRS = ['placeholder', 'aria-label', 'title'];
	var textCache = new WeakMap();
	var attrCache = new WeakMap();
	var observer = null;
	var currentLang = 'en';
	var isApplying = false;

	function translate(raw) {
		if (!raw) return null;
		var lead = (raw.match(/^\s*/) || [''])[0];
		var trail = (raw.match(/\s*$/) || [''])[0];
		var core = raw.trim();
		if (!core || core.length < 2) return null;
		if (/^[\u0C80-\u0CFF0-9\s₹.,:/\-+%()✦·•]+$/.test(core)) return null;
		if (/^https?:\/\//i.test(core) || core.indexOf('@') !== -1) return null;
		if (DICT[core]) return lead + DICT[core] + trail;
		var lo = LOWER[core.toLowerCase()];
		if (lo) return lead + lo + trail;

		var m;
		if ((m = core.match(/^(\d+)\s+products?$/i))) {
			return lead + m[1] + ' ಉತ್ಪನ್ನಗಳು' + trail;
		}
		if ((m = core.match(/^©\s*(\d{4})\s+Neolives\s+Wellness\s+Private\s+Limited\.\s+All\s+rights\s+reserved\.?$/i))) {
			return lead + '© ' + m[1] + ' ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್. ಎಲ್ಲಾ ಹಕ್ಕುಗಳು ಕಾಯ್ದಿರಿಸಲ್ಪಟ್ಟಿವೆ.' + trail;
		}
		if ((m = core.match(/^Showing\s+(\d+)[–-](\d+)\s+of\s+(\d+)\s+results?$/i))) {
			return lead + 'ಒಟ್ಟು ' + m[3] + ' ರಲ್ಲಿ ' + m[1] + '–' + m[2] + ' ತೋರಿಸಲಾಗುತ್ತಿದೆ' + trail;
		}
		if ((m = core.match(/^Showing the single result$/i))) {
			return lead + '1 ಫಲಿತಾಂಶ ತೋರಿಸಲಾಗುತ್ತಿದೆ' + trail;
		}
		return null;
	}

	function shouldSkip(el) {
		var cur = el;
		while (cur && cur.nodeType === 1) {
			if (SKIP_TAGS[cur.tagName]) return true;
			if (cur.hasAttribute('data-no-kn') || cur.hasAttribute('data-nl-set-lang')) return true;
			cur = cur.parentElement;
		}
		return false;
	}

	function applyTextNode(node, lang) {
		if (shouldSkip(node.parentElement)) return;
		if (!textCache.has(node)) {
			textCache.set(node, node.nodeValue || '');
		}
		var orig = textCache.get(node) || '';
		if (lang === 'en') {
			if (node.nodeValue !== orig) node.nodeValue = orig;
			return;
		}
		var tr = translate(orig);
		if (tr && node.nodeValue !== tr) {
			node.nodeValue = tr;
		}
	}

	function applyElAttrs(el, lang) {
		if (shouldSkip(el)) return;
		var saved = attrCache.get(el);
		if (!saved) {
			saved = {};
			ATTRS.forEach(function (a) {
				var v = el.getAttribute(a);
				if (v !== null) saved[a] = v;
			});
			attrCache.set(el, saved);
		}
		ATTRS.forEach(function (a) {
			if (!(a in saved)) return;
			var orig = saved[a];
			if (lang === 'en') {
				if (el.getAttribute(a) !== orig) el.setAttribute(a, orig);
			} else {
				var tr = translate(orig);
				if (tr && el.getAttribute(a) !== tr) el.setAttribute(a, tr);
			}
		});
	}

	function walk(root, lang) {
		if (!root) return;
		if (root.nodeType === 3) {
			applyTextNode(root, lang);
			return;
		}
		if (root.nodeType !== 1 || shouldSkip(root)) return;
		applyElAttrs(root, lang);
		var walker = document.createTreeWalker(root, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
		var n;
		while ((n = walker.nextNode())) {
			if (n.nodeType === 3) {
				applyTextNode(n, lang);
			} else if (n.nodeType === 1) {
				applyElAttrs(n, lang);
			}
		}
	}

	function apply(lang) {
		currentLang = lang === 'kn' ? 'kn' : 'en';
		document.documentElement.setAttribute('lang', currentLang === 'kn' ? 'kn' : 'en');
		if (!document.body) return;
		isApplying = true;
		try {
			walk(document.body, currentLang);
		} finally {
			isApplying = false;
		}
		if (observer) {
			observer.disconnect();
			observer = null;
		}
		if (currentLang === 'kn' && 'MutationObserver' in window) {
			observer = new MutationObserver(function (mutations) {
				if (isApplying) return;
				isApplying = true;
				try {
					mutations.forEach(function (m) {
						if (m.type === 'childList') {
							m.addedNodes.forEach(function (node) { walk(node, 'kn'); });
						}
					});
				} finally {
					isApplying = false;
				}
			});
			observer.observe(document.body, { childList: true, subtree: true });
		}
	}

	window.NeoLifeKn = { apply: apply, translate: translate, dict: DICT };
})();
