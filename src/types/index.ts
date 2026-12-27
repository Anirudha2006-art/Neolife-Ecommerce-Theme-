export type Language = 'en' | 'kn';

export type AppRoute =
  | 'home'
  | 'shop'
  | 'product'
  | 'wishlist'
  | 'checkout'
  | 'account'
  | 'tracking'
  | 'blog'
  | 'about'
  | 'contact'
  | 'faq'
  | 'policy-shipping'
  | 'policy-returns'
  | 'policy-privacy'
  | 'policy-terms'
  | 'legal-centre'
  | 'legal';

export type RegulatoryClass = 'otc' | 'classical-rx';

export interface ProductVariant {
  id: string;
  label: string;
  price: number;
  mrp: number;
  sku: string;
  stock: number;
}

export interface ProductReview {
  id: string;
  author: string;
  city: string;
  rating: number;
  date: string;
  comment: string;
}

export interface Product {
  id: string;
  slug: string;
  name: string;
  nameKn: string;
  category: string;
  categoryLabel: string;
  subtitle: string;
  description: string;
  image: string;
  gallery: string[];
  featured: boolean;
  bestseller: boolean;
  newArrival: boolean;
  regulatoryClass: RegulatoryClass;
  requiresPrescription: boolean;
  keyIngredients: string[];
  usageGuide: string;
  storageNote: string;
  tags: string[];
  variants: ProductVariant[];
  reviews: ProductReview[];
  defaultBatchCode: string;
  defaultExpiry: string;
  netQty?: string;
  weightKg?: string;
  expiryDate?: string;
  dosageForm?: string;
  medicineType?: string;
  manufacturer?: string;
  priceLabel?: string;
  isCsvCatalog?: boolean;
}

export interface CategoryItem {
  id: string;
  name: string;
  nameKn: string;
  description: string;
  image: string;
  count: number;
}

export interface CartItem {
  productId: string;
  variantId: string;
  quantity: number;
}

export interface Address {
  id: string;
  label: string;
  fullName: string;
  phone: string;
  line1: string;
  city: string;
  state: string;
  pincode: string;
  isDefault?: boolean;
}

export interface CustomerUser {
  id: string;
  name: string;
  email: string;
  phone: string;
  addresses: Address[];
}

export type OrderStatus =
  | 'Placed'
  | 'Prescription Review'
  | 'Confirmed'
  | 'Packed (FEFO)'
  | 'Dispatched'
  | 'Out for Delivery'
  | 'Delivered'
  | 'On Hold (Rx Rejected)';

export interface OrderItem {
  productId: string;
  productName: string;
  variantLabel: string;
  sku: string;
  unitPrice: number;
  quantity: number;
  batchCode?: string;
  requiresPrescription: boolean;
}

export interface TrackingStep {
  label: string;
  time: string;
  location: string;
  completed: boolean;
}

export interface Order {
  id: string;
  date: string;
  customerName: string;
  customerEmail: string;
  customerPhone: string;
  shippingAddress: string;
  pincode: string;
  paymentMethod: 'Razorpay' | 'PayU' | 'COD';
  paymentMode: 'Sandbox / Unconfigured' | 'COD Pending Collection';
  paymentStatus: 'Awaiting Gateway Verification' | 'COD Scheduled' | 'Refunded';
  status: OrderStatus;
  subtotal: number;
  discount: number;
  shippingFee: number;
  total: number;
  couponCode?: string;
  items: OrderItem[];
  prescriptionId?: string;
  awb?: string;
  courier?: string;
  timeline: TrackingStep[];
}

export type BatchStatus = 'Active' | 'Low Stock' | 'Expiring Soon' | 'Recalled';

export interface BatchRecord {
  id: string;
  batchCode: string;
  productId: string;
  productName: string;
  sku: string;
  mfgDate: string;
  expiryDate: string;
  quantity: number;
  allocated: number;
  recalled: boolean;
  notes: string;
}

export type RxStatus = 'Pending' | 'Approved' | 'Rejected';

export interface PrescriptionRecord {
  id: string;
  orderId: string;
  customerName: string;
  fileName: string;
  fileType: string;
  uploadedAt: string;
  notes: string;
  status: RxStatus;
  reviewerNote?: string;
  reviewedAt?: string;
  products: string[];
}

export interface AuditEntry {
  id: string;
  timestamp: string;
  actor: string;
  module: 'Compliance' | 'Batch' | 'Theme' | 'Order' | 'Integration';
  action: string;
  detail: string;
}

export interface ConsultationBooking {
  id: string;
  name: string;
  phone: string;
  email: string;
  center: 'Udupi (Brahmagiri)' | 'Bramavara (Varambally)' | 'Online Video';
  service: string;
  preferredDate: string;
  preferredSlot: string;
  concern: string;
  createdAt: string;
}

export interface BlogArticle {
  id: string;
  title: string;
  category: string;
  readTime: string;
  date: string;
  excerpt: string;
  content: string[];
  image: string;
  author: string;
}

export interface ThemeSettings {
  brandName: string;
  tagline: string;
  announcementEnabled: boolean;
  announcementText: string;
  primaryColor: string;
  deepColor: string;
  herbalColor: string;
  ivoryColor: string;
  goldColor: string;
  borderRadius: number;
  containerWidth: number;
  gridColumns: 2 | 3 | 4;
  stickyHeader: boolean;
  heroHeading: string;
  heroSubheading: string;
}

export interface EcosystemFile {
  path: string;
  packageId: string;
  language: 'php' | 'css' | 'json' | 'md' | 'conf' | 'sh' | 'js';
  description: string;
  content: string;
}

export interface EcosystemPackage {
  id: string;
  name: string;
  version: string;
  type: 'Theme' | 'Child Theme' | 'Plugin' | 'Docs & Ops';
  zipName: string;
  folder: string;
  description: string;
}

export interface GoogleReview {
  id: string;
  author: string;
  authorUri?: string;
  photoUri?: string;
  rating: number;
  text: string;
  relativeTime?: string;
  publishTime?: string;
  googleUri?: string;
}

export interface GoogleReviewsPayload {
  configured: boolean;
  displayName: string;
  rating: number;
  userRatingCount: number;
  googleMapsUri: string;
  writeReviewUri: string;
  reviews: GoogleReview[];
  fetchedAt?: string;
}

export interface LiveStoreReview {
  id: string;
  source: 'store';
  author: string;
  productId?: string;
  productName?: string;
  productUrl?: string;
  rating: number;
  date: string;
  comment: string;
  verified?: boolean;
}

export type StoreSyncStatus = 'loading' | 'live' | 'empty' | 'offline';

