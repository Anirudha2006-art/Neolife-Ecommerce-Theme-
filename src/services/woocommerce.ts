import {
  CategoryItem,
  GoogleReviewsPayload,
  LiveStoreReview,
  Product,
  ProductVariant,
} from '../types';

export const DEFAULT_WC_STORE_URL = 'https://neolivesmart.store';

const STORAGE_URL_KEY = 'neolives_wc_store_url_v1';
const STORAGE_GOOGLE_REVIEW_URL_KEY = 'neolives_google_review_url_v1';

export function getConfiguredStoreUrl(): string {
  try {
    const envUrl = (import.meta.env.VITE_WC_STORE_URL as string | undefined)?.trim();
    const saved = localStorage.getItem(STORAGE_URL_KEY)?.trim();
    const raw = saved || envUrl || DEFAULT_WC_STORE_URL;
    return normalizeHttpsUrl(raw) || DEFAULT_WC_STORE_URL;
  } catch {
    return DEFAULT_WC_STORE_URL;
  }
}

export function setConfiguredStoreUrl(url: string): string {
  const clean = normalizeHttpsUrl(url);
  if (!clean) return DEFAULT_WC_STORE_URL;
  try {
    localStorage.setItem(STORAGE_URL_KEY, clean);
  } catch {
    // ignore storage errors
  }
  return clean;
}

export function getConfiguredGoogleReviewUrl(): string {
  try {
    const envUrl = (import.meta.env.VITE_GOOGLE_REVIEW_URL as string | undefined)?.trim();
    const saved = localStorage.getItem(STORAGE_GOOGLE_REVIEW_URL_KEY)?.trim();
    const raw = saved || envUrl || '';
    return raw ? normalizeHttpsUrl(raw) : '';
  } catch {
    return '';
  }
}

export function setConfiguredGoogleReviewUrl(url: string): void {
  try {
    const clean = url.trim() ? normalizeHttpsUrl(url.trim()) : '';
    if (clean) localStorage.setItem(STORAGE_GOOGLE_REVIEW_URL_KEY, clean);
    else localStorage.removeItem(STORAGE_GOOGLE_REVIEW_URL_KEY);
  } catch {
    // ignore storage errors
  }
}

export function normalizeHttpsUrl(input: string): string {
  const trimmed = input.trim().replace(/\/+$/, '');
  if (!trimmed) return '';
  try {
    const parsed = new URL(trimmed.startsWith('http') ? trimmed : `https://${trimmed}`);
    if (parsed.protocol !== 'https:' && parsed.protocol !== 'http:') return '';
    return parsed.origin + (parsed.pathname === '/' ? '' : parsed.pathname);
  } catch {
    return '';
  }
}

function stripHtmlToText(html: string | undefined | null): string {
  if (!html) return '';
  const withoutTags = html.replace(/<[^>]+>/g, ' ').replace(/\s+/g, ' ').trim();
  const textarea = document.createElement('textarea');
  textarea.innerHTML = withoutTags;
  return textarea.value.trim();
}

interface WcStorePrice {
  price?: string;
  regular_price?: string;
  sale_price?: string;
  currency_minor_unit?: number;
}

interface WcStoreImage {
  src?: string;
  alt?: string;
}

interface WcStoreCategory {
  id: number;
  name: string;
  slug: string;
  description?: string;
  count?: number;
  image?: { src?: string } | null;
}

interface WcStoreProduct {
  id: number;
  slug: string;
  name: string;
  permalink?: string;
  sku?: string;
  short_description?: string;
  description?: string;
  is_in_stock?: boolean;
  on_sale?: boolean;
  average_rating?: string;
  review_count?: number;
  prices?: WcStorePrice;
  images?: WcStoreImage[];
  categories?: { id: number; name: string; slug: string }[];
  tags?: { id: number; name: string; slug: string }[];
  featured?: boolean;
  stock_availability?: { text?: string };
}

interface WcStoreReview {
  id: number;
  product_id: number;
  product_name?: string;
  product_permalink?: string;
  reviewer?: string;
  review?: string;
  rating?: number;
  date_created?: string;
  verified?: boolean;
}

function parseMinorPrice(raw: string | undefined, minorUnit = 2): number {
  if (!raw) return 0;
  const num = Number(raw);
  if (!Number.isFinite(num)) return 0;
  return num / Math.pow(10, minorUnit);
}

function mapWcProduct(item: WcStoreProduct): Product {
  const minor = item.prices?.currency_minor_unit ?? 2;
  const price = parseMinorPrice(item.prices?.price, minor);
  const regular = parseMinorPrice(item.prices?.regular_price, minor) || price;
  const gallery = (item.images ?? [])
    .map((img) => img.src)
    .filter((src): src is string => typeof src === 'string' && src.startsWith('http'));
  const mainImg = gallery[0] ?? '';
  const primaryCat = item.categories?.[0];
  const shortText = stripHtmlToText(item.short_description);
  const fullText = stripHtmlToText(item.description) || shortText;
  const inStock = item.is_in_stock !== false;

  const variant: ProductVariant = {
    id: `wc-v-${item.id}`,
    label: item.stock_availability?.text || (inStock ? 'Standard Pack' : 'Out of Stock'),
    price,
    mrp: Math.max(regular, price),
    sku: item.sku || `WC-${item.id}`,
    stock: inStock ? 99 : 0,
  };

  return {
    id: `wc-${item.id}`,
    slug: item.slug || String(item.id),
    name: stripHtmlToText(item.name),
    nameKn: stripHtmlToText(item.name),
    category: primaryCat?.slug ?? 'uncategorized',
    categoryLabel: primaryCat?.name ? stripHtmlToText(primaryCat.name) : 'Store Catalog',
    subtitle: shortText || fullText.slice(0, 140),
    description: fullText,
    image: mainImg,
    gallery: gallery.length ? gallery : mainImg ? [mainImg] : [],
    featured: Boolean(item.featured),
    bestseller: false,
    newArrival: true,
    regulatoryClass: 'otc',
    requiresPrescription: false,
    keyIngredients: [],
    usageGuide: 'Refer to the product packaging and manufacturer label supplied with your order.',
    storageNote: 'Store in a cool, dry place away from direct sunlight as printed on the pack.',
    tags: (item.tags ?? []).map((t) => stripHtmlToText(t.name)),
    variants: [variant],
    reviews: [],
    defaultBatchCode: '',
    defaultExpiry: '',
  };
}

export interface LiveCatalogResult {
  products: Product[];
  categories: CategoryItem[];
  storeReviews: LiveStoreReview[];
  googleReviews: GoogleReviewsPayload;
  error?: string;
}

const EMPTY_GOOGLE_REVIEWS: GoogleReviewsPayload = {
  configured: false,
  displayName: '',
  rating: 0,
  userRatingCount: 0,
  googleMapsUri: '',
  writeReviewUri: '',
  reviews: [],
};

async function fetchJsonWithTimeout<T>(url: string, timeoutMs = 8000): Promise<T> {
  const controller = new AbortController();
  const timer = window.setTimeout(() => controller.abort(), timeoutMs);
  try {
    const res = await fetch(url, {
      method: 'GET',
      headers: { Accept: 'application/json' },
      signal: controller.signal,
    });
    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }
    return (await res.json()) as T;
  } finally {
    window.clearTimeout(timer);
  }
}

export async function fetchLiveWooCommerceBundle(baseUrl: string): Promise<LiveCatalogResult> {
  const origin = normalizeHttpsUrl(baseUrl);
  const manualGoogleUrl = getConfiguredGoogleReviewUrl();

  if (!origin) {
    return {
      products: [],
      categories: [],
      storeReviews: [],
      googleReviews: { ...EMPTY_GOOGLE_REVIEWS, writeReviewUri: manualGoogleUrl },
      error: 'Invalid WooCommerce store URL.',
    };
  }

  const [prodRes, catRes, revRes, googleRes] = await Promise.allSettled([
    fetchJsonWithTimeout<WcStoreProduct[]>(`${origin}/wp-json/wc/store/v1/products?per_page=48`),
    fetchJsonWithTimeout<WcStoreCategory[]>(
      `${origin}/wp-json/wc/store/v1/products/categories?per_page=24&hide_empty=true`
    ),
    fetchJsonWithTimeout<WcStoreReview[]>(
      `${origin}/wp-json/wc/store/v1/products/reviews?per_page=12`
    ),
    fetchJsonWithTimeout<GoogleReviewsPayload>(`${origin}/wp-json/neolife/v1/google-reviews`),
  ]);

  const products =
    prodRes.status === 'fulfilled' && Array.isArray(prodRes.value)
      ? prodRes.value.map(mapWcProduct)
      : [];

  const categories: CategoryItem[] =
    catRes.status === 'fulfilled' && Array.isArray(catRes.value)
      ? catRes.value
          .filter((c) => c.slug !== 'uncategorized')
          .map((c) => ({
            id: c.slug,
            name: stripHtmlToText(c.name),
            nameKn: stripHtmlToText(c.name),
            description: stripHtmlToText(c.description),
            image: c.image?.src && c.image.src.startsWith('http') ? c.image.src : '',
            count: c.count ?? 0,
          }))
      : [];

  const storeReviews: LiveStoreReview[] =
    revRes.status === 'fulfilled' && Array.isArray(revRes.value)
      ? revRes.value
          .filter((r) => typeof r.rating === 'number' && r.rating > 0)
          .map((r) => ({
            id: `wc-rev-${r.id}`,
            source: 'store',
            author: stripHtmlToText(r.reviewer) || 'Verified Customer',
            productId: `wc-${r.product_id}`,
            productName: stripHtmlToText(r.product_name),
            productUrl: r.product_permalink?.startsWith('http') ? r.product_permalink : undefined,
            rating: Math.max(1, Math.min(5, Math.round(r.rating ?? 0))),
            date: r.date_created
              ? new Date(r.date_created).toLocaleDateString('en-IN', {
                  day: '2-digit',
                  month: 'short',
                  year: 'numeric',
                })
              : '',
            comment: stripHtmlToText(r.review),
            verified: Boolean(r.verified),
          }))
      : [];

  const googleReviews: GoogleReviewsPayload =
    googleRes.status === 'fulfilled' && googleRes.value && typeof googleRes.value === 'object'
      ? {
          configured: Boolean(googleRes.value.configured),
          displayName: stripHtmlToText(googleRes.value.displayName),
          rating: Number(googleRes.value.rating) || 0,
          userRatingCount: Number(googleRes.value.userRatingCount) || 0,
          googleMapsUri: googleRes.value.googleMapsUri || '',
          writeReviewUri: googleRes.value.writeReviewUri || manualGoogleUrl,
          reviews: Array.isArray(googleRes.value.reviews) ? googleRes.value.reviews : [],
          fetchedAt: googleRes.value.fetchedAt,
        }
      : { ...EMPTY_GOOGLE_REVIEWS, writeReviewUri: manualGoogleUrl };

  // Attach live WooCommerce product reviews directly onto matching product cards.
  const productsWithReviews = products.map((p) => {
    const matched = storeReviews
      .filter((r) => r.productId === p.id)
      .map((r) => ({
        id: r.id,
        author: r.author,
        city: r.verified ? 'Verified Buyer' : 'Store Customer',
        rating: r.rating,
        date: r.date,
        comment: r.comment,
      }));
    return matched.length ? { ...p, reviews: matched } : p;
  });

  const failed = prodRes.status === 'rejected';

  return {
    products: productsWithReviews,
    categories,
    storeReviews,
    googleReviews,
    error: failed
      ? 'Could not reach the live WooCommerce Store API (check CORS headers or that WooCommerce is active on your site).'
      : undefined,
  };
}
