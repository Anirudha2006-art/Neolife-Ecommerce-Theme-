import {
  BatchRecord,
  BlogArticle,
  CategoryItem,
  Order,
  PrescriptionRecord,
  Product,
  ThemeSettings,
} from '../types';

export const IMAGES = {
  hero: '/src/assets/images/hero_ayurveda_botanicals_1798272008118.jpg',
  rasayana: '/src/assets/images/wellness_herbs_mortar_1798278791549.jpg',
  oil: '/src/assets/images/wellness_spa_abhyanga_1798278790436.jpg',
  capsules: '/src/assets/images/wellness_consultation_room_1798278792278.jpg',
  tea: '/src/assets/images/wellness_morning_ritual_1798278790924.jpg',
  center: '/src/assets/images/editorial_wellness_center_1798272012962.jpg',
  wellnessAbhyanga: '/src/assets/images/wellness_spa_abhyanga_1798278790436.jpg',
  wellnessMorning: '/src/assets/images/wellness_morning_ritual_1798278790924.jpg',
  wellnessHerbs: '/src/assets/images/wellness_herbs_mortar_1798278791549.jpg',
  wellnessConsultation: '/src/assets/images/wellness_consultation_room_1798278792278.jpg',
  wellnessGarden: '/src/assets/images/wellness_meditation_garden_1798278793032.jpg',
  wellnessSkincare: '/src/assets/images/wellness_botanical_skincare_1798278792278.jpg',
};

export interface WellnessGalleryItem {
  id: string;
  title: string;
  caption: string;
  image: string;
  alt: string;
  wide?: boolean;
}

export const WELLNESS_GALLERY: WellnessGalleryItem[] = [
  {
    id: 'garden',
    title: 'Herbal Courtyard',
    caption: 'Coastal Karnataka · Golden Hour Sanctuary',
    image: IMAGES.wellnessGarden,
    alt: 'Coastal Karnataka Ayurvedic courtyard garden at golden hour',
    wide: true,
  },
  {
    id: 'abhyanga',
    title: 'Abhyanga Oil Ritual',
    caption: 'Slow-warmed classical oils & jasmine',
    image: IMAGES.wellnessAbhyanga,
    alt: 'Warm brass bowl prepared for Abhyanga herbal oil therapy',
  },
  {
    id: 'herbs',
    title: 'Whole Botanicals',
    caption: 'Amla, ashwagandha, cardamom & rose',
    image: IMAGES.wellnessHerbs,
    alt: 'Brass mortar with ashwagandha roots, amla, cardamom, and cinnamon',
  },
  {
    id: 'consultation',
    title: 'Consultation Lounge',
    caption: 'Quiet teak apothecary & practitioner care',
    image: IMAGES.wellnessConsultation,
    alt: 'NeoLife Wellness Center consultation lounge with teak apothecary shelves',
  },
  {
    id: 'skincare',
    title: 'Saffron & Sandalwood',
    caption: 'Traditional evening skin care rituals',
    image: IMAGES.wellnessSkincare,
    alt: 'Sandalwood paste, saffron strands, rose petals, and amber glass dropper',
  },
  {
    id: 'morning',
    title: 'Morning Dinacharya',
    caption: 'Fresh tulsi, turmeric & warm herbal infusions',
    image: IMAGES.wellnessMorning,
    alt: 'Morning herbal infusion ritual overlooking tropical greenery',
    wide: true,
  },
];

export const DEFAULT_THEME_SETTINGS: ThemeSettings = {
  brandName: 'NeoLives Mart',
  tagline: 'Traditional Healing. Modern Wellness.',
  announcementEnabled: true,
  announcementText:
    'Complimentary standard delivery across India on orders above ₹999 · Authentic NeoLife Wellness formulations',
  primaryColor: '#174D35',
  deepColor: '#103B2B',
  herbalColor: '#5E8B55',
  ivoryColor: '#FAF8F0',
  goldColor: '#C5A45B',
  borderRadius: 6,
  containerWidth: 1240,
  gridColumns: 3,
  stickyHeader: true,
  heroHeading: 'Traditional Healing. Modern Wellness.',
  heroSubheading:
    'Your trusted destination for authentic Ayurvedic formulations, daily herbal rituals, and practitioner-guided wellness from coastal Karnataka.',
};

import catalogData from './neolivesCatalog.json';

interface RawCsvProduct {
  sku: string;
  slug: string;
  name: string;
  price: number;
  priceLabel: string;
  netQty?: string;
  weightKg?: string;
  expiryDate?: string;
  dosageForm?: string;
  medicineType?: string;
  manufacturer?: string;
  featured?: boolean;
  image?: string;
  gallery?: string[];
}

interface RawCsvCategory {
  id: string;
  name: string;
  count: number;
  group: 'type' | 'form';
}

function slugifyMeta(val: string): string {
  return val
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '') || 'other';
}

const rawProducts = (catalogData as { products: RawCsvProduct[] }).products;
const rawCategories = (catalogData as { categories: RawCsvCategory[] }).categories;

export const CATALOG_META = {
  sourceCount: (catalogData as { sourceCount: number }).sourceCount,
  minPrice: (catalogData as { minPrice: number }).minPrice,
  maxPrice: (catalogData as { maxPrice: number }).maxPrice,
  types: (catalogData as { types: { name: string; count: number }[] }).types,
  dosageForms: (catalogData as { dosageForms: { name: string; count: number }[] }).dosageForms,
  manufacturers: (catalogData as { manufacturers: { name: string; count: number }[] }).manufacturers,
};

const TYPE_IMAGE_MAP: Record<string, string> = {
  patent: IMAGES.wellnessConsultation,
  classical: IMAGES.wellnessHerbs,
  panchagavya: IMAGES.wellnessAbhyanga,
  folklore: IMAGES.wellnessMorning,
};

export const CATEGORIES: CategoryItem[] = rawCategories.map((c) => ({
  id: c.id,
  name: c.name,
  nameKn: c.name,
  description: c.group === 'type' ? `${c.count} ${c.name} formulations` : `${c.count} ${c.name} products`,
  image: TYPE_IMAGE_MAP[c.id] || IMAGES.wellnessHerbs,
  count: c.count,
}));

export const INITIAL_PRODUCTS: Product[] = rawProducts.map((row) => {
  const categoryLabel = [row.medicineType, row.dosageForm].filter(Boolean).join(' · ') || 'Ayurveda';
  const primaryCat = row.medicineType ? slugifyMeta(row.medicineType) : row.dosageForm ? slugifyMeta(row.dosageForm) : 'all';
  const subtitleParts = [
    row.netQty ? `Net Qty: ${row.netQty}` : '',
    row.dosageForm ? row.dosageForm : '',
    row.manufacturer ? row.manufacturer : '',
  ].filter(Boolean);
  const descLines = [
    `Product Name: ${row.name}`,
    row.netQty ? `Net Qty: ${row.netQty}` : '',
    row.weightKg ? `Weight (kg): ${row.weightKg}` : '',
    row.dosageForm ? `Dosage Form: ${row.dosageForm}` : '',
    row.medicineType ? `Type: ${row.medicineType}` : '',
    row.manufacturer ? `Manufacturer Name: ${row.manufacturer}` : '',
    row.expiryDate ? `Expiry Date: ${row.expiryDate}` : '',
  ].filter(Boolean);

  return {
    id: row.sku,
    slug: row.slug,
    name: row.name,
    nameKn: row.name,
    category: primaryCat,
    categoryLabel,
    subtitle: subtitleParts.join(' · '),
    description: descLines.join(' | '),
    image: row.image || '',
    gallery: row.gallery && row.gallery.length > 0 ? row.gallery : row.image ? [row.image] : [],
    featured: Boolean(row.featured),
    bestseller: false,
    newArrival: false,
    regulatoryClass: 'otc',
    requiresPrescription: false,
    keyIngredients: [],
    usageGuide: '',
    storageNote: '',
    tags: [row.medicineType, row.dosageForm, row.manufacturer].filter(Boolean) as string[],
    variants: [
      {
        id: `${row.sku}-std`,
        label: row.netQty || 'Standard Pack',
        price: row.price,
        mrp: row.price,
        sku: row.sku,
        stock: 1,
      },
    ],
    reviews: [],
    defaultBatchCode: '',
    defaultExpiry: row.expiryDate || '',
    netQty: row.netQty,
    weightKg: row.weightKg,
    expiryDate: row.expiryDate,
    dosageForm: row.dosageForm,
    medicineType: row.medicineType,
    manufacturer: row.manufacturer,
    priceLabel: row.priceLabel,
    isCsvCatalog: true,
  };
});

// Zero fabricated reviews, orders, batches, prescriptions, blog posts, or coupons.
export const INITIAL_BATCHES: BatchRecord[] = [];
export const INITIAL_ORDERS: Order[] = [];
export const INITIAL_PRESCRIPTIONS: PrescriptionRecord[] = [];
export const BLOG_ARTICLES: BlogArticle[] = [];
export const TESTIMONIALS: { name: string; role: string; city: string; quote: string }[] = [];
export const VALID_COUPONS: Record<string, { label: string; type: 'percent' | 'flat'; value: number; minCart: number }> = {};

export const FAQS = [
  {
    q: 'Do you ship NeoLives Mart products across India?',
    a: 'Yes. The platform is designed for nationwide Indian delivery via our Shiprocket-compatible integration layer. You can verify estimated transit zones using your 6-digit Indian PIN code on any product page.',
  },
  {
    q: 'Why do certain classical formulations require a prescription upload?',
    a: 'Products classified under Practitioner Formulations may require individualized dosing and suitability checks by a qualified physician. Our Compliance workflow holds fulfillment until a reviewer approves the uploaded prescription.',
  },
  {
    q: 'Where do product listings, prices, and stock come from?',
    a: 'Every product, category, price, and stock status comes live from WooCommerce. No dummy medicines or placeholder products are displayed.',
  },
  {
    q: 'How are Google Reviews and customer reviews verified?',
    a: 'Customer reviews shown on NeoLives Mart come strictly from your connected Google Business Profile (via Google Places API New) and approved WooCommerce customer reviews submitted through the Write a Review section.',
  },
  {
    q: 'Where are NeoLife Wellness Center clinics located?',
    a: 'NeoLife Wellness Center serves patients at two centers in Karnataka: Udupi (Brahmagiri / Ambalpadi) and Bramavara (Varambally, Chanthar).',
  },
];

export const INTEGRATIONS_LIST = [
  { id: 'woocommerce', name: 'WooCommerce Core (HPOS Enabled)', category: 'Core eCommerce', status: 'Supported', detail: 'Live Store API v1 + REST API v3 for products, categories, prices, stock, and approved reviews.' },
  { id: 'google-reviews', name: 'Google Places API (New) Reviews', category: 'Reviews', status: 'Ready to Configure', detail: 'Server-side WP Option API key + Place ID cached via Transients; key-free public JSON feed for storefront.' },
  { id: 'razorpay', name: 'Official Razorpay for WooCommerce', category: 'Primary Payment', status: 'Official Plugin Ready', detail: 'Install `woo-razorpay` from WordPress.org; supports UPI, Cards, NetBanking, Wallets & HMAC webhooks.' },
  { id: 'shiprocket', name: 'Official Shiprocket for WooCommerce', category: 'Primary Shipping', status: 'Official Plugin Ready', detail: 'Install official Shiprocket plugin from WordPress.org for automatic order sync, PIN check, AWB & COD.' },
  { id: 'payu', name: 'Official PayU India Gateway', category: 'Backup Payment', status: 'Official Plugin Ready', detail: 'Alternative Indian payment gateway with server-side hash verification & refund workflows.' },
  { id: 'invoices', name: 'WooCommerce PDF Invoices & Packing Slips', category: 'Operations', status: 'Compatible', detail: 'Auto-attach GST-ready PDF invoices to order emails and My Account downloads.' },
  { id: 'subscriptions', name: 'WooCommerce Subscriptions', category: 'Retention', status: 'Compatible', detail: 'Supports recurring monthly deliveries for daily wellness rasayanas, oils & herbal infusions.' },
  { id: 'google-auth', name: 'Nextend Social Login (Google)', category: 'Authentication', status: 'Recommended Plugin', detail: 'Install from WordPress.org; configure Google OAuth credentials securely inside WP Admin.' },
  { id: 'otp', name: 'miniOrange OTP Verification', category: 'Authentication', status: 'Recommended Plugin', detail: 'Mobile & Email OTP login and COD checkout verification via DLT-approved SMS providers.' },
  { id: 'seo', name: 'Rank Math / Yoast SEO & Site Kit', category: 'SEO & Analytics', status: 'Compatible', detail: 'Product schema, XML sitemaps, breadcrumbs, Search Console & GA4 hooks preserved.' },
  { id: 'security', name: 'Wordfence / Solid Security', category: 'Security', status: 'Compatible', detail: 'Paired with nonces, capability checks, private prescription storage & activity logs.' },
];
