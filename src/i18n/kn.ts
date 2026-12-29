import { useEffect } from 'react';

/**
 * Comprehensive English -> Kannada (ಕನ್ನಡ) UI translation dictionary.
 * Keeps proper CSV product names, SKUs, prices (₹), URLs, emails, and legal identifiers untouched.
 */
export const KN_DICT: Record<string, string> = {
  // Brand & Entity
  'NeoLives Mart': 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್',
  'Neolives Wellness Center Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
  'NEOLIVES WELLNESS CENTER PRIVATE LIMITED': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
  'Neolives Wellness Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
  'NeoLife Wellness Private Limited': 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್',
  'NeoLife Wellness Center': 'ನಿಯೋಲೈಫ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್',
  'Traditional Healing. Modern Wellness.': 'ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
  'Ancient Wisdom. Modern Wellness.': 'ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
  'neolivesmart.store · Traditional Healing. Modern Wellness.': 'neolivesmart.store · ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
  'neolivesmart.store · Ancient Wisdom. Modern Wellness.': 'neolivesmart.store · ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ.',
  'Traditional Healing. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).':
    'ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ. ಭಾರತದಾದ್ಯಂತ ಗ್ರಾಹಕರಿಗೆ ಸೇವೆ ಸಲ್ಲಿಸುವ ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್‌ನ ಆನ್‌ಲೈನ್ ಮಳಿಗೆ (INR ₹).',
  'Ancient Wisdom. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).':
    'ಪ್ರಾಚೀನ ಜ್ಞಾನ. ಆಧುನಿಕ ಆರೋಗ್ಯ. ಭಾರತದಾದ್ಯಂತ ಗ್ರಾಹಕರಿಗೆ ಸೇವೆ ಸಲ್ಲಿಸುವ ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್‌ನ ಆನ್‌ಲೈನ್ ಮಳಿಗೆ (INR ₹).',

  // Announcement & Header
  'Complimentary standard shipping across India on orders above ₹999 · Secure UPI, Cards & COD':
    '₹999 ಮೇಲ್ಪಟ್ಟ ಆರ್ಡರ್‌ಗಳಿಗೆ ಭಾರತದಾದ್ಯಂತ ಉಚಿತ ವಿತರಣೆ · ಸುರಕ್ಷಿತ UPI, ಕಾರ್ಡ್‌ಗಳು ಮತ್ತು COD',
  'Select language': 'ಭಾಷೆಯನ್ನು ಆಯ್ಕೆಮಾಡಿ',
  'Toggle menu': 'ಮೆನು ತೆರೆಯಿರಿ',
  'Home': 'ಮುಖಪುಟ',
  'Shop': 'ಅಂಗಡಿ',
  'All Products': 'ಎಲ್ಲಾ ಉತ್ಪನ್ನಗಳು',
  'Legal & Policies': 'ಕಾನೂನು ಮತ್ತು ನೀತಿಗಳು',
  'All Legal & Policies': 'ಎಲ್ಲಾ ಕಾನೂನು ಮತ್ತು ನೀತಿಗಳು',
  'Track Order': 'ಆರ್ಡರ್ ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
  'Contact': 'ಸಂಪರ್ಕಿಸಿ',
  'Contact Us': 'ನಮ್ಮನ್ನು ಸಂಪರ್ಕಿಸಿ',
  'Search products': 'ಉತ್ಪನ್ನಗಳನ್ನು ಹುಡುಕಿ',
  'Search Ayurvedic products, herbs...': 'ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು, ಗಿಡಮೂಲಿಕೆಗಳನ್ನು ಹುಡುಕಿ...',
  'Search Ayurvedic formulations, herbs, or SKU...': 'ಆಯುರ್ವೇದ ಔಷಧಗಳು, ಗಿಡಮೂಲಿಕೆಗಳು ಅಥವಾ SKU ಹುಡುಕಿ...',
  'Search name, SKU, brand...': 'ಹೆಸರು, SKU, ತಯಾರಕರನ್ನು ಹುಡುಕಿ...',
  'Submit search': 'ಹುಡುಕಿ',
  'Search': 'ಹುಡುಕಿ',
  'Clear search': 'ಹುಡುಕಾಟ ತೆರವುಗೊಳಿಸಿ',
  'Wishlist': 'ಇಷ್ಟಪಟ್ಟಿ',
  'My Account': 'ನನ್ನ ಖಾತೆ',
  'Account': 'ಖಾತೆ',
  'Login': 'ಲಾಗಿನ್',
  'Sign In': 'ಸೈನ್ ಇನ್',
  'Sign Up': 'ಸೈನ್ ಅಪ್',
  'Sign Out': 'ಸೈನ್ ಔಟ್',
  'Sign Up / Register': 'ಸೈನ್ ಅಪ್ / ನೋಂದಣಿ',
  'Cart': 'ಬ್ಯಾಗ್',
  'Bag': 'ಬ್ಯಾಗ್',
  'Your Cart': 'ನಿಮ್ಮ ಬ್ಯಾಗ್',
  'Your cart is empty': 'ನಿಮ್ಮ ಬ್ಯಾಗ್ ಖಾಲಿಯಾಗಿದೆ',
  'Your bag is empty': 'ನಿಮ್ಮ ಬ್ಯಾಗ್ ಖಾಲಿಯಾಗಿದೆ',
  'Close cart': 'ಬ್ಯಾಗ್ ಮುಚ್ಚಿ',
  'Explore': 'ಅನ್ವೇಷಿಸಿ',
  'Language': 'ಭಾಷೆ',
  'Categories load live from WooCommerce.': 'ವರ್ಗಗಳು WooCommerce ನಿಂದ ನೇರವಾಗಿ ಲೋಡ್ ಆಗುತ್ತವೆ.',
  'Explore authentic Ayurvedic formulations crafted for daily wellness routines.':
    'ದೈನಂದಿನ ಆರೋಗ್ಯಕ್ಕಾಗಿ ರೂಪಿಸಲಾದ ಅಧಿಕೃತ ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳನ್ನು ಅನ್ವೇಷಿಸಿ.',
  'Browse Formulations': 'ಉತ್ಪನ್ನಗಳನ್ನು ನೋಡಿ',
  'Subtotal': 'ಉಪಮೊತ್ತ',
  'Total': 'ಒಟ್ಟು ಮೊತ್ತ',
  'Total Payable': 'ಪಾವತಿಸಬೇಕಾದ ಒಟ್ಟು ಮೊತ್ತ',
  'Shipping': 'ವಿತರಣೆ',
  'Discount': 'ರಿಯಾಯಿತಿ',
  'Eligible for complimentary standard shipping across India.': 'ಭಾರತದಾದ್ಯಂತ ಉಚಿತ ಪ್ರಮಾಣಿತ ವಿತರಣೆಗೆ ಅರ್ಹವಾಗಿದೆ.',
  'Proceed to Checkout': 'ಚೆಕ್‌ಔಟ್‌ಗೆ ಮುಂದುವರಿಯಿರಿ',
  'Remove': 'ತೆಗೆದುಹಾಕಿ',
  'Decrease quantity': 'ಪ್ರಮಾಣ ಕಡಿಮೆ ಮಾಡಿ',
  'Increase quantity': 'ಪ್ರಮಾಣ ಹೆಚ್ಚಿಸಿ',

  // Hero & Marquee
  'Traditional Healing. Modern Wellness. Authentic Ayurvedic formulations, herbal infusions, and classical botanical care delivered across India.':
    'ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಆರೋಗ್ಯ. ಭಾರತದಾದ್ಯಂತ ವಿತರಿಸಲಾಗುವ ಅಧಿಕೃತ ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು, ಗಿಡಮೂಲಿಕೆ ಕಷಾಯಗಳು ಮತ್ತು ಶಾಸ್ತ್ರೀಯ ಆರೈಕೆ.',
  'Shop Formulations': 'ಉತ್ಪನ್ನಗಳನ್ನು ಖರೀದಿಸಿ',
  'Shop Now': 'ಈಗ ಖರೀದಿಸಿ',
  'Explore Bestsellers': 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು',
  'Explore Centers': 'ಕೇಂದ್ರಗಳನ್ನು ಅನ್ವೇಷಿಸಿ',
  'Browse by Practice': 'ಪದ್ಧತಿಯ ಪ್ರಕಾರ ನೋಡಿ',
  'Shop by Category': 'ವರ್ಗದ ಪ್ರಕಾರ ಖರೀದಿಸಿ',
  'View All': 'ಎಲ್ಲವನ್ನೂ ನೋಡಿ',
  'View Full Catalog': 'ಸಂಪೂರ್ಣ ಕ್ಯಾಟಲಾಗ್ ನೋಡಿ',
  'Curated Catalog': 'ಆಯ್ದ ಕ್ಯಾಟಲಾಗ್',
  'Explore Formulations': 'ಉತ್ಪನ್ನಗಳನ್ನು ಅನ್ವೇಷಿಸಿ',
  'Most Ordered': 'ಹೆಚ್ಚು ಆರ್ಡರ್ ಮಾಡಲಾದವು',
  'Bestsellers': 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು',
  'Fresh Additions': 'ಹೊಸ ಸೇರ್ಪಡೆಗಳು',
  'New Arrivals': 'ಹೊಸ ಉತ್ಪನ್ನಗಳು',
  'Featured': 'ವಿಶೇಷ',
  'Offers': 'ಕೊಡುಗೆಗಳು',
  'All': 'ಎಲ್ಲಾ',
  'Quick View': 'ತ್ವರಿತ ನೋಟ',
  'Close quick view': 'ತ್ವರಿತ ನೋಟ ಮುಚ್ಚಿ',
  'Full Details': 'ಸಂಪೂರ್ಣ ವಿವರಗಳು',
  'Quick view': 'ತ್ವರಿತ ನೋಟ',
  'Coastal Karnataka Heritage': 'ಕರಾವಳಿ ಕರ್ನಾಟಕದ ಪರಂಪರೆ',
  'Classical & Patent Ayurvedic Formulations': 'ಶಾಸ್ತ್ರೀಯ ಮತ್ತು ಪೇಟೆಂಟ್ ಆಯುರ್ವೇದ',
  'Classical Botanical Formulations': 'ಶಾಸ್ತ್ರೀಯ ಗಿಡಮೂಲಿಕೆ ಔಷಧಗಳು',
  'Protective Amber Glass Packaging': 'ಸುರಕ್ಷಿತ ಅಂಬರ್ ಗ್ಲಾಸ್ ಪ್ಯಾಕೇಜಿಂಗ್',
  'Protective Packaging for Transit': 'ಸುರಕ್ಷಿತ ಸಾರಿಗೆ ಪ್ಯಾಕೇಜಿಂಗ್',
  'Tracked Pan-India Dispatch': 'ಭಾರತದಾದ್ಯಂತ ಟ್ರ್ಯಾಕ್ಡ್ ವಿತರಣೆ',
  'UPI, Cards, Net Banking & COD': 'UPI, ಕಾರ್ಡ್‌ಗಳು, ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ ಮತ್ತು COD',
  'UPI · Cards · Net Banking · COD (where enabled)': 'UPI · ಕಾರ್ಡ್‌ಗಳು · ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ · COD (ಲಭ್ಯವಿರುವಲ್ಲಿ)',
  'Transparent Legal & Policy Centre': 'ಪಾರದರ್ಶಕ ಕಾನೂನು ಮತ್ತು ನೀತಿ ಕೇಂದ್ರ',

  // Real CSV Types & All 26 Dosage Forms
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

  // Our Promise / Why Choose NeoLives Mart?
  'Our Promise': 'ನಮ್ಮ ಭರವಸೆ',
  'Why Choose NeoLives Mart?': 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್ ಏಕೆ?',
  'Authentic Formulations': 'ಅಧಿಕೃತ ಔಷಧಗಳು',
  'Carefully sourced Ayurvedic essentials packed in protective amber & matte glass bottles.':
    'ಸುರಕ್ಷಿತ ಅಂಬರ್ ಮತ್ತು ಮ್ಯಾಟ್ ಗ್ಲಾಸ್ ಬಾಟಲಿಗಳಲ್ಲಿ ಪ್ಯಾಕ್ ಮಾಡಲಾದ ಎಚ್ಚರಿಕೆಯಿಂದ ಆಯ್ದ ಆಯುರ್ವೇದ ಉತ್ಪನ್ನಗಳು.',
  'Secure Payments': 'ಸುರಕ್ಷಿತ ಪಾವತಿಗಳು',
  'Encrypted checkout with UPI, debit/credit cards, net banking, and Cash on Delivery.':
    'UPI, ಡೆಬಿಟ್/ಕ್ರೆಡಿಟ್ ಕಾರ್ಡ್‌ಗಳು, ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ ಮತ್ತು ಕ್ಯಾಶ್ ಆನ್ ಡೆಲಿವರಿಯೊಂದಿಗೆ ಸುರಕ್ಷಿತ ಚೆಕ್‌ಔಟ್.',
  'Reliable Pan-India Delivery': 'ಭಾರತದಾದ್ಯಂತ ವಿಶ್ವಾಸಾರ್ಹ ವಿತರಣೆ',
  'Live shipment tracking and free standard shipping on eligible orders above ₹999.':
    'ನೇರ ಶಿಪ್‌ಮೆಂಟ್ ಟ್ರ್ಯಾಕಿಂಗ್ ಮತ್ತು ₹999 ಮೇಲ್ಪಟ್ಟ ಅರ್ಹ ಆರ್ಡರ್‌ಗಳಿಗೆ ಉಚಿತ ಪ್ರಮಾಣಿತ ವಿತರಣೆ.',
  'Direct Center Support': 'ನೇರ ಕೇಂದ್ರ ಬೆಂಬಲ',
  'Backed by our NeoLife Wellness Centers in Udupi and Brahmavara, Karnataka.':
    'ಕರ್ನಾಟಕದ ಉಡುಪಿ ಮತ್ತು ಬ್ರಹ್ಮಾವರದಲ್ಲಿರುವ ನಮ್ಮ ನಿಯೋಲೈಫ್ ವೆಲ್ನೆಸ್ ಕೇಂದ್ರಗಳ ಬೆಂಬಲದೊಂದಿಗೆ.',

  // Daily Ritual Guide (Dinacharya)
  'Dinacharya Guide': 'ದಿನಚರಿ ಮಾರ್ಗದರ್ಶಿ',
  'From Sunrise to Restful Evening': 'ಸೂರ್ಯೋದಯದಿಂದ ಶಾಂತ ಸಂಜೆಯವರೆಗೆ',
  'Three calm, approachable daily rituals inspired by traditional coastal Karnataka routines.':
    'ಸಾಂಪ್ರದಾಯಿಕ ಕರಾವಳಿ ಕರ್ನಾಟಕದ ಜೀವನಶೈಲಿಯಿಂದ ಪ್ರೇರಿತವಾದ ಮೂರು ಸರಳ ದೈನಂದಿನ ಆಚರಣೆಗಳು.',
  'I. Morning · 6:30 AM': 'I. ಬೆಳಿಗ್ಗೆ · 6:30 AM',
  'II. Midday · 1:00 PM': 'II. ಮಧ್ಯಾಹ್ನ · 1:00 PM',
  'III. Evening · 8:30 PM': 'III. ಸಂಜೆ · 8:30 PM',
  'Awaken & Warm': 'ಎಚ್ಚರ ಮತ್ತು ಉಷ್ಣತೆ',
  'Begin gently with warm hydration, fresh tulsi infusions, and steady breath.':
    'ಬೆಚ್ಚಗಿನ ನೀರು, ತಾಜಾ ತುಳಸಿ ಕಷಾಯ ಮತ್ತು ಶಾಂತ ಉಸಿರಾಟದೊಂದಿಗೆ ದಿನವನ್ನು ಪ್ರಾರಂಭಿಸಿ.',
  'Explore Morning Care': 'ಬೆಳಗಿನ ಆರೈಕೆ ನೋಡಿ',
  'Nourish & Balance': 'ಪೋಷಣೆ ಮತ್ತು ಸಮತೋಲನ',
  'Support steady daily vitality with seasonal spices, whole herbs, and mindful meals.':
    'ಋತುಮಾನದ ಮಸಾಲೆಗಳು, ಪೂರ್ಣ ಗಿಡಮೂಲಿಕೆಗಳು ಮತ್ತು ಸಮತೋಲಿತ ಆಹಾರದೊಂದಿಗೆ ದೈನಂದಿನ ಚೈತನ್ಯವನ್ನು ಬೆಂಬಲಿಸಿ.',
  'Explore Botanicals': 'ಗಿಡಮೂಲಿಕೆಗಳನ್ನು ನೋಡಿ',
  'Unwind & Restore': 'ವಿಶ್ರಾಂತಿ ಮತ್ತು ಪುನಶ್ಚೇತನ',
  'Slow down with warm botanical oil care, soothing aromatics, and unhurried rest.':
    'ಬೆಚ್ಚಗಿನ ತೈಲ ಆರೈಕೆ, ಸುವಾಸನೆಗಳು ಮತ್ತು ಶಾಂತ ವಿಶ್ರಾಂತಿಯೊಂದಿಗೆ ಸಂಜೆಯನ್ನು ಆಸ್ವಾದಿಸಿ.',
  'Explore Evening Care': 'ಸಂಜೆಯ ಆರೈಕೆ ನೋಡಿ',

  // Wellness Collections
  'Daily Rituals': 'ದೈನಂದಿನ ಆಚರಣೆಗಳು',
  'Ayurvedic Wellness Collections': 'ಆಯುರ್ವೇದ ಆರೋಗ್ಯ ಸಂಗ್ರಹಗಳು',
  'Herbal Infusions': 'ಗಿಡಮೂಲಿಕೆ ಕಷಾಯಗಳು',
  'Whole-Leaf Botanical Teas': 'ಪೂರ್ಣ-ಎಲೆಯ ಗಿಡಮೂಲಿಕೆ ಚಹಾಗಳು',
  'Caffeine-free tulsi, ginger, cardamom, and soothing evening infusions crafted for daily balance.':
    'ದೈನಂದಿನ ಸಮತೋಲನಕ್ಕಾಗಿ ಕೆಫೀನ್-ಮುಕ್ತ ತುಳಸಿ, ಶುಂಠಿ, ಏಲಕ್ಕಿ ಮತ್ತು ಶಾಂತಗೊಳಿಸುವ ಸಂಜೆಯ ಕಷಾಯಗಳು.',
  'Explore Infusions': 'ಕಷಾಯಗಳನ್ನು ನೋಡಿ',
  'Classical Care': 'ಶಾಸ್ತ್ರೀಯ ಆರೈಕೆ',
  'Slow-Infused Tailas & Oils': 'ಸಾಂಪ್ರದಾಯಿಕ ತೈಲಗಳು ಮತ್ತು ಎಣ್ಣೆಗಳು',
  'Traditional botanical oil preparations in UV-protective amber glass for scalp, body, and evening care.':
    'ಕೂದಲು, ದೇಹ ಮತ್ತು ಸಂಜೆಯ ಆರೈಕೆಗಾಗಿ UV-ರಕ್ಷಣಾ ಅಂಬರ್ ಗ್ಲಾಸ್‌ನಲ್ಲಿ ಸಾಂಪ್ರದಾಯಿಕ ತೈಲ ಸಿದ್ಧತೆಗಳು.',
  'Explore Oils': 'ತೈಲಗಳನ್ನು ನೋಡಿ',

  // Sanctuary Gallery
  'Sanctuary & Craft': 'ಕೇಂದ್ರ ಮತ್ತು ಕಲೆ',
  'Inside the Ayurvedic Ritual': 'ಆಯುರ್ವೇದ ಆಚರಣೆಯ ಒಳನೋಟ',
  'Herbal Courtyard': 'ಗಿಡಮೂಲಿಕೆ ಅಂಗಳ',
  'Coastal Karnataka · Golden Hour Sanctuary': 'ಕರಾವಳಿ ಕರ್ನಾಟಕ · ಶಾಂತ ಪರಿಸರ',
  'Abhyanga Oil Ritual': 'ಅಭ್ಯಂಗ ತೈಲ ಆರೈಕೆ',
  'Slow-warmed classical oils & jasmine': 'ಬೆಚ್ಚಗಿನ ಶಾಸ್ತ್ರೀಯ ತೈಲಗಳು ಮತ್ತು ಮಲ್ಲಿಗೆ',
  'Whole Botanicals': 'ಪೂರ್ಣ ಗಿಡಮೂಲಿಕೆಗಳು',
  'Amla, ashwagandha, cardamom & rose': 'ನೆಲ್ಲಿಕಾಯಿ, ಅಶ್ವಗಂಧ, ಏಲಕ್ಕಿ ಮತ್ತು ಗುಲಾಬಿ',
  'Consultation Lounge': 'ಸಮಾಲೋಚನೆ ಕೋಣೆ',
  'Quiet teak apothecary & practitioner care': 'ಶಾಂತ ತೇಗದ ಔಷಧಾಲಯ ಮತ್ತು ತಜ್ಞರ ಆರೈಕೆ',
  'Saffron & Sandalwood': 'ಕೇಸರಿ ಮತ್ತು ಶ್ರೀಗಂಧ',
  'Traditional evening skin care rituals': 'ಸಾಂಪ್ರದಾಯಿಕ ಸಂಜೆಯ ಚರ್ಮದ ಆರೈಕೆ',
  'Morning Dinacharya': 'ಬೆಳಗಿನ ದಿನಚರಿ',
  'Fresh tulsi, turmeric & warm herbal infusions': 'ತಾಜಾ ತುಳಸಿ, ಅರಿಶಿನ ಮತ್ತು ಬೆಚ್ಚಗಿನ ಕಷಾಯ',

  // Story & Centers
  'Our Story': 'ನಮ್ಮ ಕಥೆ',
  'From Coastal Karnataka to Your Home': 'ಕರಾವಳಿ ಕರ್ನಾಟಕದಿಂದ ನಿಮ್ಮ ಮನೆಗೆ',
  'NeoLives Mart brings the trusted standards of Neolives Wellness Private Limited directly to families across India. Every order is carefully packed at our centers with clear product information, transparent delivery tracking, and attentive support.':
    'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್, ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್‌ನ ವಿಶ್ವಾಸಾರ್ಹ ಗುಣಮಟ್ಟವನ್ನು ಭಾರತದಾದ್ಯಂತ ಕುಟುಂಬಗಳಿಗೆ ನೇರವಾಗಿ ತಲುಪಿಸುತ್ತದೆ. ಪ್ರತಿ ಆರ್ಡರ್ ಅನ್ನು ಸ್ಪಷ್ಟ ಮಾಹಿತಿ, ಪಾರದರ್ಶಕ ಟ್ರ್ಯಾಕಿಂಗ್ ಮತ್ತು ಕಾಳಜಿಯ ಬೆಂಬಲದೊಂದಿಗೆ ನಮ್ಮ ಕೇಂದ್ರಗಳಲ್ಲಿ ಪ್ಯಾಕ್ ಮಾಡಲಾಗುತ್ತದೆ.',
  'Udupi Center': 'ಉಡುಪಿ ಕೇಂದ್ರ',
  'Brahmagiri, Ambalpadi, Karnataka': 'ಬ್ರಹ್ಮಗಿರಿ, ಅಂಬಲಪಾಡಿ, ಕರ್ನಾಟಕ',
  'Brahmavara Center': 'ಬ್ರಹ್ಮಾವರ ಕೇಂದ್ರ',
  'Varambally, Chanthar, Udupi': 'ವಾರಂಬಳ್ಳಿ, ಚಾಂತಾರು, ಉಡುಪಿ',
  'Careful Packaging': 'ಎಚ್ಚರಿಕೆಯ ಪ್ಯಾಕೇಜಿಂಗ್',
  'Protective glass & sealed dispatch': 'ಸುರಕ್ಷಿತ ಗ್ಲಾಸ್ ಮತ್ತು ಸೀಲ್ಡ್ ರವಾನೆ',
  'Read Our Story': 'ನಮ್ಮ ಕಥೆಯನ್ನು ಓದಿ',
  'Legal & Policies Centre': 'ಕಾನೂನು ಮತ್ತು ನೀತಿ ಕೇಂದ್ರ',

  // Journal & Newsletter
  'Wellness Journal': 'ಆರೋಗ್ಯ ಪತ್ರಿಕೆ',
  'Seasonal Guides': 'ಋತುಮಾನದ ಮಾರ್ಗದರ್ಶಿಗಳು',
  'Live WordPress Journal': 'ಲೈವ್ WordPress ಪತ್ರಿಕೆ',
  'Placeholder articles have been removed. Published posts in WordPress → Posts appear automatically in the live theme’s Seasonal Reading & Guides section.':
    'ನಕಲಿ ಲೇಖನಗಳನ್ನು ತೆಗೆದುಹಾಕಲಾಗಿದೆ. WordPress → Posts ನಲ್ಲಿ ಪ್ರಕಟಿಸಿದ ಲೇಖನಗಳು ಲೈವ್ ಥೀಮ್‌ನಲ್ಲಿ ಸ್ವಯಂಚಾಲಿತವಾಗಿ ಕಾಣಿಸುತ್ತವೆ.',
  'Stay Connected': 'ಸಂಪರ್ಕದಲ್ಲಿರಿ',
  'Newsletter & Offers': 'ಸುದ್ದಿಪತ್ರ ಮತ್ತು ಕೊಡುಗೆಗಳು',
  'Hear first about seasonal restocks, wellness guides, and exclusive NeoLives Mart offers.':
    'ಋತುಮಾನದ ಉತ್ಪನ್ನಗಳು, ಆರೋಗ್ಯ ಮಾರ್ಗದರ್ಶಿಗಳು ಮತ್ತು ವಿಶೇಷ ಕೊಡುಗೆಗಳ ಬಗ್ಗೆ ಮೊದಲು ತಿಳಿಯಿರಿ.',
  'Thank you — you are subscribed to NeoLives Mart updates.': 'ಧನ್ಯವಾದಗಳು — ನೀವು ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್ ಅಪ್‌ಡೇಟ್‌ಗಳಿಗೆ ಚಂದಾದಾರರಾಗಿದ್ದೀರಿ.',
  'Your email address': 'ನಿಮ್ಮ ಇಮೇಲ್ ವಿಳಾಸ',
  'Subscribe': 'ಚಂದಾದಾರರಾಗಿ',

  // Shop Page
  'WooCommerce Storefront': 'WooCommerce ಅಂಗಡಿ',
  'Filter Catalog': 'ಕ್ಯಾಟಲಾಗ್ ಫಿಲ್ಟರ್',
  'Filters': 'ಫಿಲ್ಟರ್‌ಗಳು',
  'Product Type': 'ಉತ್ಪನ್ನದ ಪ್ರಕಾರ',
  'Dosage Form': 'ಔಷಧದ ರೂಪ',
  'Manufacturer': 'ತಯಾರಕರು',
  'Max Price': 'ಗರಿಷ್ಠ ಬೆಲೆ',
  'In stock only': 'ಸ್ಟಾಕ್‌ನಲ್ಲಿರುವವು ಮಾತ್ರ',
  'Reset': 'ಮರುಹೊಂದಿಸಿ',
  'Reset Filters': 'ಫಿಲ್ಟರ್‌ಗಳನ್ನು ಮರುಹೊಂದಿಸಿ',
  'Sort: Featured': 'ವಿಂಗಡಣೆ: ವಿಶೇಷ',
  'Sort: Featured First': 'ವಿಂಗಡಣೆ: ವಿಶೇಷ ಮೊದಲು',
  'Price: Low to High': 'ಬೆಲೆ: ಕಡಿಮೆಯಿಂದ ಹೆಚ್ಚಿಗೆ',
  'Price: High to Low': 'ಬೆಲೆ: ಹೆಚ್ಚಿನಿಂದ ಕಡಿಮೆಗೆ',
  'Name: A to Z': 'ಹೆಸರು: A ನಿಂದ Z',
  'Sort products': 'ಉತ್ಪನ್ನಗಳನ್ನು ವಿಂಗಡಿಸಿ',
  'Sync WooCommerce': 'WooCommerce ಸಿಂಕ್',
  'Previous': 'ಹಿಂದಿನದು',
  'Next': 'ಮುಂದಿನದು',
  'In Stock': 'ಸ್ಟಾಕ್‌ನಲ್ಲಿದೆ',
  'Out of Stock': 'ಸ್ಟಾಕ್ ಮುಗಿದಿದೆ',
  'Add to Cart': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಿ',
  'Add to Bag': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಿ',
  'Buy Now': 'ಈಗಲೇ ಖರೀದಿಸಿ',
  'Added to Cart': 'ಬ್ಯಾಗ್‌ಗೆ ಸೇರಿಸಲಾಗಿದೆ',
  'No products found': 'ಯಾವುದೇ ಉತ್ಪನ್ನಗಳು ಕಂಡುಬಂದಿಲ್ಲ',
  'Try clearing filters or searching another term.': 'ಫಿಲ್ಟರ್‌ಗಳನ್ನು ತೆರವುಗೊಳಿಸಿ ಅಥವಾ ಬೇರೆ ಪದವನ್ನು ಹುಡುಕಿ.',
  'View Product': 'ಉತ್ಪನ್ನ ನೋಡಿ',

  // Single Product Page
  'Back to Catalog': 'ಕ್ಯಾಟಲಾಗ್‌ಗೆ ಹಿಂತಿರುಗಿ',
  'Verified catalog listing': 'ದೃಢೀಕೃತ ಕ್ಯಾಟಲಾಗ್ ಪಟ್ಟಿ',
  'Product Specifications': 'ಉತ್ಪನ್ನದ ವಿವರಗಳು',
  'Specifications': 'ವಿವರಗಳು',
  'Description': 'ವಿವರಣೆ',
  'Reviews': 'ವಿಮರ್ಶೆಗಳು',
  'Net Qty': 'ನಿವ್ವಳ ಪ್ರಮಾಣ',
  'Weight (kg)': 'ತೂಕ (ಕೆಜಿ)',
  'Expiry Date': 'ಮುಕ್ತಾಯ ದಿನಾಂಕ',
  'Pack Size': 'ಪ್ಯಾಕ್ ಗಾತ್ರ',
  'Inclusive of applicable taxes': 'ಅನ್ವಯವಾಗುವ ತೆರಿಗೆಗಳನ್ನು ಒಳಗೊಂಡಿದೆ',
  'Inclusive of all taxes': 'ಎಲ್ಲಾ ತೆರಿಗೆಗಳನ್ನು ಒಳಗೊಂಡಿದೆ',
  'Check Delivery Serviceability (India)': 'ವಿತರಣೆ ಲಭ್ಯತೆಯನ್ನು ಪರಿಶೀಲಿಸಿ (ಭಾರತ)',
  'Enter 6-digit PIN (e.g. 576101)': '6-ಅಂಕಿಯ ಪಿನ್ ಕೋಡ್ ನಮೂದಿಸಿ (ಉದಾ. 576101)',
  'Check': 'ಪರಿಶೀಲಿಸಿ',
  'Pan-India Delivery': 'ಭಾರತದಾದ್ಯಂತ ವಿತರಣೆ',
  'Free shipping above ₹999': '₹999 ಮೇಲ್ಪಟ್ಟರೆ ಉಚಿತ ವಿತರಣೆ',
  'Secure Checkout': 'ಸುರಕ್ಷಿತ ಚೆಕ್‌ಔಟ್',
  'UPI, Cards & COD': 'UPI, ಕಾರ್ಡ್‌ಗಳು ಮತ್ತು COD',
  'Authentic Care': 'ಅಧಿಕೃತ ಆರೈಕೆ',
  'Careful sealed dispatch': 'ಎಚ್ಚರಿಕೆಯ ಸೀಲ್ಡ್ ರವಾನೆ',
  'Usage Directions': 'ಬಳಕೆಯ ಸೂಚನೆಗಳು',
  'Storage Instructions': 'ಸಂಗ್ರಹಣೆ ಸೂಚನೆಗಳು',
  'Prescription Required': 'ವೈದ್ಯರ ಚೀಟಿ ಅಗತ್ಯವಿದೆ',
  'Active Batch': 'ಸಕ್ರಿಯ ಬ್ಯಾಚ್',
  'Related Formulations': 'ಸಂಬಂಧಿತ ಉತ್ಪನ್ನಗಳು',
  'You May Also Like': 'ನಿಮಗೆ ಇಷ್ಟವಾಗಬಹುದಾದವು',
  'Save to wishlist': 'ಇಷ್ಟಪಟ್ಟಿಗೆ ಸೇರಿಸಿ',
  'Saved to wishlist': 'ಇಷ್ಟಪಟ್ಟಿಯಲ್ಲಿ ಉಳಿಸಲಾಗಿದೆ',
  'Previous image': 'ಹಿಂದಿನ ಚಿತ್ರ',
  'Next image': 'ಮುಂದಿನ ಚಿತ್ರ',
  'Previous product image': 'ಹಿಂದಿನ ಉತ್ಪನ್ನ ಚಿತ್ರ',
  'Next product image': 'ಮುಂದಿನ ಉತ್ಪನ್ನ ಚಿತ್ರ',
  'Open fullscreen image preview': 'ಪೂರ್ಣ ಪರದೆಯಲ್ಲಿ ಚಿತ್ರ ನೋಡಿ',
  'Close image preview': 'ಚಿತ್ರ ಪೂರ್ವನೋಟ ಮುಚ್ಚಿ',
  'Pause slideshow': 'ಸ್ಲೈಡ್‌ಶೋ ವಿರಮಿಸಿ',
  'Play slideshow': 'ಸ್ಲೈಡ್‌ಶೋ ಪ್ಲೇ ಮಾಡಿ',
  'Share Product': 'ಉತ್ಪನ್ನ ಹಂಚಿಕೊಳ್ಳಿ',
  'Copy Link': 'ಲಿಂಕ್ ನಕಲಿಸಿ',
  'Link Copied': 'ಲಿಂಕ್ ನಕಲಿಸಲಾಗಿದೆ',

  // Reviews Section
  'Verified Customer Feedback': 'ದೃಢೀಕೃತ ಗ್ರಾಹಕರ ಅಭಿಪ್ರಾಯ',
  'Google & Store Reviews': 'Google ಮತ್ತು ಅಂಗಡಿ ವಿಮರ್ಶೆಗಳು',
  'Refresh Live Reviews': 'ಲೈವ್ ವಿಮರ್ಶೆಗಳನ್ನು ನವೀಕರಿಸಿ',
  'Write a Review': 'ವಿಮರ್ಶೆ ಬರೆಯಿರಿ',
  'Write a Review on Google': 'Google ನಲ್ಲಿ ವಿಮರ್ಶೆ ಬರೆಯಿರಿ',
  'Review on Google': 'Google ನಲ್ಲಿ ವಿಮರ್ಶೆ',
  'View on Google': 'Google ನಲ್ಲಿ ನೋಡಿ',
  'Share Your Experience': 'ನಿಮ್ಮ ಅನುಭವವನ್ನು ಹಂಚಿಕೊಳ್ಳಿ',
  'Share your honest experience (minimum 15 characters)…': 'ನಿಮ್ಮ ಪ್ರಾಮಾಣಿಕ ಅನುಭವವನ್ನು ಹಂಚಿಕೊಳ್ಳಿ (ಕನಿಷ್ಠ 15 ಅಕ್ಷರಗಳು)…',
  'Submit Review': 'ವಿಮರ್ಶೆ ಸಲ್ಲಿಸಿ',
  'Full name': 'ಪೂರ್ಣ ಹೆಸರು',
  'City (Optional)': 'ನಗರ (ಐಚ್ಛಿಕ)',
  'e.g. Udupi, Bengaluru': 'ಉದಾ. ಉಡುಪಿ, ಬೆಂಗಳೂರು',
  'Product Reviewed': 'ವಿಮರ್ಶಿಸಿದ ಉತ್ಪನ್ನ',
  'Published after moderation on WordPress.': 'WordPress ನಲ್ಲಿ ಪರಿಶೀಲನೆಯ ನಂತರ ಪ್ರಕಟಿಸಲಾಗುತ್ತದೆ.',
  'No fake or sample reviews displayed': 'ಯಾವುದೇ ನಕಲಿ ಅಥವಾ ಮಾದರಿ ವಿಮರ್ಶೆಗಳನ್ನು ತೋರಿಸಲಾಗುವುದಿಲ್ಲ',
  'Not published publicly': 'ಸಾರ್ವಜನಿಕವಾಗಿ ಪ್ರಕಟಿಸಲಾಗುವುದಿಲ್ಲ',
  'Select star rating': 'ನಕ್ಷತ್ರ ರೇಟಿಂಗ್ ಆಯ್ಕೆಮಾಡಿ',
  'Filter reviews by source': 'ಮೂಲದ ಪ್ರಕಾರ ವಿಮರ್ಶೆಗಳನ್ನು ಫಿಲ್ಟರ್ ಮಾಡಿ',
  'Google': 'Google',
  'Store Reviews': 'ಅಂಗಡಿ ವಿಮರ್ಶೆಗಳು',
  'Customer Reviews': 'ಗ್ರಾಹಕರ ವಿಮರ್ಶೆಗಳು',

  // Checkout
  'Checkout': 'ಚೆಕ್‌ಔಟ್',
  'Order Summary': 'ಆರ್ಡರ್ ಸಾರಾಂಶ',
  'Full Name *': 'ಪೂರ್ಣ ಹೆಸರು *',
  'Email Address *': 'ಇಮೇಲ್ ವಿಳಾಸ *',
  'Mobile Number *': 'ಮೊಬೈಲ್ ಸಂಖ್ಯೆ *',
  'PIN Code *': 'ಪಿನ್ ಕೋಡ್ *',
  'Street Address, House / Flat No. *': 'ರಸ್ತೆ ವಿಳಾಸ, ಮನೆ / ಫ್ಲಾಟ್ ಸಂಖ್ಯೆ *',
  'City': 'ನಗರ',
  'State': 'ರಾಜ್ಯ',
  'Apply': 'ಅನ್ವಯಿಸಿ',
  'WooCommerce promo code': 'WooCommerce ಪ್ರೋಮೋ ಕೋಡ್',
  'Place Order': 'ಆರ್ಡರ್ ಮಾಡಿ',
  'Print Receipt': 'ರಸೀದಿ ಮುದ್ರಿಸಿ',
  'Go to Shop': 'ಅಂಗಡಿಗೆ ಹೋಗಿ',
  'Add formulations from the catalog to proceed with checkout.': 'ಚೆಕ್‌ಔಟ್‌ಗೆ ಮುಂದುವರಿಯಲು ಕ್ಯಾಟಲಾಗ್‌ನಿಂದ ಉತ್ಪನ್ನಗಳನ್ನು ಸೇರಿಸಿ.',
  'Payment Method': 'ಪಾವತಿ ವಿಧಾನ',
  'Cash on Delivery': 'ಕ್ಯಾಶ್ ಆನ್ ಡೆಲಿವರಿ',

  // Account & Tracking
  'Track Your Order': 'ನಿಮ್ಮ ಆರ್ಡರ್ ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
  'Track Shipment': 'ಶಿಪ್‌ಮೆಂಟ್ ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
  'Track': 'ಟ್ರ್ಯಾಕ್ ಮಾಡಿ',
  'Order ID or AWB number': 'ಆರ್ಡರ್ ID ಅಥವಾ AWB ಸಂಖ್ಯೆ',
  'Shiprocket-Compatible Tracking': 'Shiprocket-ಹೊಂದಾಣಿಕೆಯ ಟ್ರ್ಯಾಕಿಂಗ್',
  'Orders placed through checkout appear here automatically.': 'ಚೆಕ್‌ಔಟ್ ಮೂಲಕ ಮಾಡಿದ ಆರ್ಡರ್‌ಗಳು ಇಲ್ಲಿ ಸ್ವಯಂಚಾಲಿತವಾಗಿ ಕಾಣಿಸುತ್ತವೆ.',
  'No orders yet': 'ಇನ್ನೂ ಯಾವುದೇ ಆರ್ಡರ್‌ಗಳಿಲ್ಲ',
  'Your wishlist is empty': 'ನಿಮ್ಮ ಇಷ್ಟಪಟ್ಟಿ ಖಾಲಿಯಾಗಿದೆ',
  'Browse Catalog': 'ಕ್ಯಾಟಲಾಗ್ ನೋಡಿ',
  'Full Name': 'ಪೂರ್ಣ ಹೆಸರು',
  'Email': 'ಇಮೇಲ್',
  'Email Address': 'ಇಮೇಲ್ ವಿಳಾಸ',
  'Mobile': 'ಮೊಬೈಲ್',
  'Mobile Number (optional)': 'ಮೊಬೈಲ್ ಸಂಖ್ಯೆ (ಐಚ್ಛಿಕ)',
  'Invoice': 'ರಸೀದಿ',
  'Print': 'ಮುದ್ರಿಸಿ',
  'Close': 'ಮುಚ್ಚಿ',
  'Order': 'ಆರ್ಡರ್',
  'Qty': 'ಪ್ರಮಾಣ',
  'Amount': 'ಮೊತ್ತ',
  'Status': 'ಸ್ಥಿತಿ',
  'Date:': 'ದಿನಾಂಕ:',
  'Payment:': 'ಪಾವತಿ:',
  'Billed To:': 'ಬಿಲ್ ಮಾಡಿದವರು:',

  // Footer Headings & Links
  'About': 'ನಮ್ಮ ಬಗ್ಗೆ',
  'About Us': 'ನಮ್ಮ ಬಗ್ಗೆ',
  'Our Brand': 'ನಮ್ಮ ಬ್ರಾಂಡ್',
  'Customer Service': 'ಗ್ರಾಹಕ ಸೇವೆ',
  'FAQ': 'ಪದೇ ಪದೇ ಕೇಳುವ ಪ್ರಶ್ನೆಗಳು',
  'Frequently Asked Questions': 'ಪದೇ ಪದೇ ಕೇಳುವ ಪ್ರಶ್ನೆಗಳು',
  'Shipping & Delivery': 'ವಿತರಣೆ ಮತ್ತು ಸಾಗಾಟ',
  'Returns & Refunds': 'ವಾಪಸಾತಿ ಮತ್ತು ಮರುಪಾವತಿ',
  'Order Cancellation': 'ಆರ್ಡರ್ ರದ್ದತಿ',
  'Legal': 'ಕಾನೂನು',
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
  'Grievance Policy': 'ದೂರು ನೀತಿ',
  'Grievance & Support': 'ದೂರು ಮತ್ತು ಬೆಂಬಲ',
  'Customer Support': 'ಗ್ರಾಹಕ ಬೆಂಬಲ',
  'Legal Review': 'ಕಾನೂನು ಪರಿಶೀಲನೆ',
  'Contact Support': 'ಬೆಂಬಲವನ್ನು ಸಂಪರ್ಕಿಸಿ',
  'Search policies': 'ನೀತಿಗಳನ್ನು ಹುಡುಕಿ',
  'Read policy': 'ನೀತಿಯನ್ನು ಓದಿ',
  'Contents': 'ವಿಷಯಗಳು',
  'On this page (Table of Contents)': 'ಈ ಪುಟದಲ್ಲಿ (ವಿಷಯಸೂಚಿ)',
  'Last updated: Draft Preview': 'ಕೊನೆಯ ನವೀಕರಣ: ಕರಡು ಪೂರ್ವನೋಟ',
  'Draft Policy Centre Preview:': 'ಕರಡು ನೀತಿ ಕೇಂದ್ರ ಪೂರ್ವನೋಟ:',
  'Send Message': 'ಸಂದೇಶ ಕಳುಹಿಸಿ',
  'Get in Touch': 'ಸಂಪರ್ಕಿಸಿ',
  'Contact NeoLives Mart': 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್ ಸಂಪರ್ಕಿಸಿ',
  'How can we assist you?': 'ನಾವು ನಿಮಗೆ ಹೇಗೆ ಸಹಾಯ ಮಾಡಬಹುದು?',
  'Order ID (optional)': 'ಆರ್ಡರ್ ID (ಐಚ್ಛಿಕ)',
  'Thank you — your message has been recorded.': 'ಧನ್ಯವಾದಗಳು — ನಿಮ್ಮ ಸಂದೇಶವನ್ನು ದಾಖಲಿಸಲಾಗಿದೆ.',
  'Udupi Wellness Center': 'ಉಡುಪಿ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್',
  'Bramavara Wellness Center': 'ಬ್ರಹ್ಮಾವರ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್',
  'Wellness Education': 'ಆರೋಗ್ಯ ಶಿಕ್ಷಣ',
  'No published articles yet': 'ಇನ್ನೂ ಯಾವುದೇ ಪ್ರಕಟಿತ ಲೇಖನಗಳಿಲ್ಲ',
  'Loading…': 'ಲೋಡ್ ಆಗುತ್ತಿದೆ…',
};

const KN_LOWER_MAP: Record<string, string> = {};
for (const [en, kn] of Object.entries(KN_DICT)) {
  KN_LOWER_MAP[en.toLowerCase()] = kn;
}

const SKIP_TAGS = new Set(['SCRIPT', 'STYLE', 'NOSCRIPT', 'CODE', 'PRE', 'SVG', 'PATH', 'TEXTAREA']);

/** Translate a single UI text string to Kannada using exact, case-insensitive, and pattern rules. */
export function translateTextToKn(raw: string): string | null {
  if (!raw) return null;
  const leading = raw.match(/^\s*/)?.[0] ?? '';
  const trailing = raw.match(/\s*$/)?.[0] ?? '';
  const core = raw.trim();
  if (!core || core.length < 2) return null;

  // Never alter pure numbers, prices, URLs, emails, or already-Kannada strings.
  if (/^[\u0C80-\u0CFF0-9\s₹.,:/\-+%()✦·•]+$/.test(core)) return null;
  if (/^https?:\/\//i.test(core) || core.includes('@')) return null;

  // 1. Exact or case-insensitive dictionary hit.
  if (KN_DICT[core]) return leading + KN_DICT[core] + trailing;
  const lowerHit = KN_LOWER_MAP[core.toLowerCase()];
  if (lowerHit) return leading + lowerHit + trailing;

  // 2. Dynamic pattern rules.
  let m: RegExpMatchArray | null;

  if ((m = core.match(/^Showing\s+(\d+)\s+of\s+(\d+)\s+matching\s+products\s+\((\d+)\s+total\)$/i))) {
    return `${leading}${m[2]} ಉತ್ಪನ್ನಗಳಲ್ಲಿ ${m[1]} ತೋರಿಸಲಾಗುತ್ತಿದೆ (ಒಟ್ಟು ${m[3]})${trailing}`;
  }
  if ((m = core.match(/^(\d+)\s+products?$/i))) {
    return `${leading}${m[1]} ಉತ್ಪನ್ನಗಳು${trailing}`;
  }
  if ((m = core.match(/^Your\s+Cart\s*\((\d+)\)$/i))) {
    return `${leading}ನಿಮ್ಮ ಬ್ಯಾಗ್ (${m[1]})${trailing}`;
  }
  if ((m = core.match(/^Cart\s*\((\d+)\)$/i))) {
    return `${leading}ಬ್ಯಾಗ್ (${m[1]})${trailing}`;
  }
  if ((m = core.match(/^Wishlist\s*\((\d+)\)$/i))) {
    return `${leading}ಇಷ್ಟಪಟ್ಟಿ (${m[1]})${trailing}`;
  }
  if ((m = core.match(/^Shopping cart with\s+(\d+)\s+items?$/i))) {
    return `${leading}${m[1]} ಉತ್ಪನ್ನಗಳಿರುವ ಶಾಪಿಂಗ್ ಬ್ಯಾಗ್${trailing}`;
  }
  if ((m = core.match(/^Add\s+(₹[\d,.]+)\s+more for free shipping\.?$/i))) {
    return `${leading}ಉಚಿತ ವಿತರಣೆಗಾಗಿ ಇನ್ನೂ ${m[1]} ಸೇರಿಸಿ.${trailing}`;
  }
  if ((m = core.match(/^©\s*(\d{4})\s+Neolives\s+Wellness\s+Private\s+Limited\.\s+All\s+rights\s+reserved\.?$/i))) {
    return `${leading}© ${m[1]} ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್. ಎಲ್ಲಾ ಹಕ್ಕುಗಳು ಕಾಯ್ದಿರಿಸಲ್ಪಟ್ಟಿವೆ.${trailing}`;
  }
  if ((m = core.match(/^Page\s+(\d+)\s+of\s+(\d+)$/i))) {
    return `${leading}ಪುಟ ${m[1]} / ${m[2]}${trailing}`;
  }
  if ((m = core.match(/^Net Qty:\s*(.+)$/i))) {
    return `${leading}ನಿವ್ವಳ ಪ್ರಮಾಣ: ${m[1]}${trailing}`;
  }
  if ((m = core.match(/^Weight\s*\(kg\):\s*(.+)$/i))) {
    return `${leading}ತೂಕ (ಕೆಜಿ): ${m[1]}${trailing}`;
  }
  if ((m = core.match(/^Dosage Form:\s*(.+)$/i))) {
    const val = KN_LOWER_MAP[m[1].trim().toLowerCase()] ?? m[1];
    return `${leading}ಔಷಧದ ರೂಪ: ${val}${trailing}`;
  }
  if ((m = core.match(/^Type:\s*(.+)$/i))) {
    const val = KN_LOWER_MAP[m[1].trim().toLowerCase()] ?? m[1];
    return `${leading}ಪ್ರಕಾರ: ${val}${trailing}`;
  }
  if ((m = core.match(/^Expiry Date:\s*(.+)$/i))) {
    return `${leading}ಮುಕ್ತಾಯ ದಿನಾಂಕ: ${m[1]}${trailing}`;
  }
  if ((m = core.match(/^Manufacturer(?:\s+Name)?:\s*(.+)$/i))) {
    return `${leading}ತಯಾರಕರು: ${m[1]}${trailing}`;
  }
  if ((m = core.match(/^Save\s+(\d+%)$/i))) {
    return `${leading}${m[1]} ಉಳಿತಾಯ${trailing}`;
  }
  if ((m = core.match(/^Up to\s+(₹[\d,.]+)$/i))) {
    return `${leading}${m[1]} ವರೆಗೆ${trailing}`;
  }
  if ((m = core.match(/^Sort:\s*(.+)$/i))) {
    const inner = KN_LOWER_MAP[m[1].trim().toLowerCase()] ?? m[1];
    return `${leading}ವಿಂಗಡಣೆ: ${inner}${trailing}`;
  }
  if ((m = core.match(/^By\s+(.+)$/))) {
    return `${leading}${m[1]} ಅವರಿಂದ${trailing}`;
  }
  if ((m = core.match(/^Remove\s+(.+)\s+from wishlist$/i))) {
    return `${leading}${m[1]} ಅನ್ನು ಇಷ್ಟಪಟ್ಟಿಯಿಂದ ತೆಗೆಯಿರಿ${trailing}`;
  }
  if ((m = core.match(/^Save\s+(.+)\s+to wishlist$/i))) {
    return `${leading}${m[1]} ಅನ್ನು ಇಷ್ಟಪಟ್ಟಿಗೆ ಸೇರಿಸಿ${trailing}`;
  }
  // Compound "Patent · Capsule" category labels.
  if (core.includes(' · ')) {
    const parts = core.split(' · ');
    const mapped = parts.map((part) => KN_LOWER_MAP[part.trim().toLowerCase()] ?? part);
    if (mapped.some((v, idx) => v !== parts[idx])) {
      return leading + mapped.join(' · ') + trailing;
    }
  }

  return null;
}

const originalTextNodes = new WeakMap<Text, string>();
const originalAttrs = new WeakMap<Element, Record<string, string>>();
const ATTRS = ['placeholder', 'aria-label', 'title'] as const;

function shouldSkipElement(el: Element | null): boolean {
  let cur: Element | null = el;
  while (cur) {
    if (SKIP_TAGS.has(cur.tagName)) return true;
    if (cur.hasAttribute('data-no-kn')) return true;
    cur = cur.parentElement;
  }
  return false;
}

function applyNode(node: Text, lang: 'en' | 'kn') {
  if (shouldSkipElement(node.parentElement)) return;
  if (!originalTextNodes.has(node)) {
    originalTextNodes.set(node, node.nodeValue ?? '');
  }
  const orig = originalTextNodes.get(node) ?? '';
  if (lang === 'en') {
    if (node.nodeValue !== orig) node.nodeValue = orig;
    return;
  }
  const tr = translateTextToKn(orig);
  if (tr && node.nodeValue !== tr) {
    node.nodeValue = tr;
  }
}

function applyAttrs(el: Element, lang: 'en' | 'kn') {
  if (shouldSkipElement(el)) return;
  let saved = originalAttrs.get(el);
  if (!saved) {
    saved = {};
    for (const a of ATTRS) {
      const v = el.getAttribute(a);
      if (v !== null) saved[a] = v;
    }
    originalAttrs.set(el, saved);
  }
  for (const a of ATTRS) {
    if (!(a in saved)) continue;
    const orig = saved[a];
    if (lang === 'en') {
      if (el.getAttribute(a) !== orig) el.setAttribute(a, orig);
    } else {
      const tr = translateTextToKn(orig);
      if (tr && el.getAttribute(a) !== tr) el.setAttribute(a, tr);
    }
  }
}

function walkTree(root: Node, lang: 'en' | 'kn') {
  if (root.nodeType === Node.TEXT_NODE) {
    applyNode(root as Text, lang);
    return;
  }
  if (root.nodeType !== Node.ELEMENT_NODE) return;
  const el = root as Element;
  if (shouldSkipElement(el)) return;
  applyAttrs(el, lang);
  const walker = document.createTreeWalker(el, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
  let current: Node | null = walker.nextNode();
  while (current) {
    if (current.nodeType === Node.TEXT_NODE) {
      applyNode(current as Text, lang);
    } else if (current.nodeType === Node.ELEMENT_NODE) {
      applyAttrs(current as Element, lang);
    }
    current = walker.nextNode();
  }
}

/**
 * Automatically translates visible UI text, placeholders, aria-labels, and titles
 * across the entire React storefront when language === 'kn', and restores exact
 * original English instantaneously when switching back to 'en'.
 */
export function useKannadaAutoTranslate(language: 'en' | 'kn') {
  useEffect(() => {
    document.documentElement.setAttribute('data-nl-lang', language);
    document.documentElement.setAttribute('lang', language === 'kn' ? 'kn' : 'en');

    let isApplying = false;
    const run = (node: Node) => {
      if (isApplying) return;
      isApplying = true;
      try {
        walkTree(node, language);
      } finally {
        isApplying = false;
      }
    };

    run(document.body);

    if (language !== 'kn') {
      return;
    }

    const observer = new MutationObserver((mutations) => {
      if (isApplying) return;
      isApplying = true;
      try {
        for (const m of mutations) {
          if (m.type === 'childList') {
            m.addedNodes.forEach((n) => walkTree(n, 'kn'));
          } else if (m.type === 'characterData' && m.target.nodeType === Node.TEXT_NODE) {
            const textNode = m.target as Text;
            if (!shouldSkipElement(textNode.parentElement)) {
              const val = textNode.nodeValue ?? '';
              const tr = translateTextToKn(val);
              if (tr && tr !== val) {
                originalTextNodes.set(textNode, val);
                textNode.nodeValue = tr;
              }
            }
          }
        }
      } finally {
        isApplying = false;
      }
    });

    observer.observe(document.body, {
      childList: true,
      subtree: true,
      characterData: true,
    });

    return () => observer.disconnect();
  }, [language]);
}
