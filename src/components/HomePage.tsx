import React, { useEffect, useState } from 'react';
import {
  RefreshCw,
  ArrowRight,
  ChevronLeft,
  ChevronRight,
  CreditCard,
  MapPin,
  ShieldCheck,
  ShoppingBag,
  Truck,
  X,
  Zap,
} from 'lucide-react';
import {
  CATALOG_META,
  IMAGES,
  WELLNESS_GALLERY,
  WellnessGalleryItem,
} from '../data/catalog';
import { AppRoute, Product } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR, ProductCard, SafeImage } from './Shared';
import { Reveal } from './Motion';
import { ReviewsSection } from './ReviewsSection';
import { WellnessCentersShowcase } from './WellnessCentersShowcase';

interface HomePageProps {
  store: NeoLifeStore;
  onNavigate: (route: AppRoute, slug?: string) => void;
  onOpenCategory: (categoryId: string) => void;
}

export const QuickViewModal: React.FC<{
  product: Product;
  store: NeoLifeStore;
  onClose: () => void;
  onOpenFull: (slug: string) => void;
  onBuyNow?: (productId: string, variantId: string) => void;
}> = ({ product, store, onClose, onOpenFull, onBuyNow }) => {
  const [variantId, setVariantId] = useState(product.variants[0].id);
  const gallery = product.gallery && product.gallery.length > 0 ? product.gallery : product.image ? [product.image] : [];
  const [activeImg, setActiveImg] = useState(gallery[0] || product.image);
  const variant = product.variants.find((v) => v.id === variantId) ?? product.variants[0];

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/55 backdrop-blur-[2px]"
      onClick={onClose}
      role="dialog"
      aria-modal="true"
      aria-label={product.name}
    >
      <div
        className="bg-white max-w-3xl w-full nl-card overflow-hidden shadow-2xl border border-[var(--nl-border)] grid grid-cols-1 md:grid-cols-2 nl-page-enter"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="bg-[#F4F0E5] flex flex-col">
          <div className="aspect-square overflow-hidden flex-1">
            <SafeImage src={activeImg} alt={product.name} className="w-full h-full object-cover transition-all duration-300" />
          </div>
          {gallery.length > 1 && (
            <div className="flex items-center gap-2 p-3 bg-white border-t border-[var(--nl-border)] overflow-x-auto">
              {gallery.map((imgUrl, i) => (
                <button
                  key={`${imgUrl}-${i}`}
                  type="button"
                  onClick={() => setActiveImg(imgUrl)}
                  aria-label={`View image ${i + 1}`}
                  className={`w-14 h-14 rounded overflow-hidden shrink-0 border-2 transition-all ${
                    activeImg === imgUrl
                      ? 'border-[var(--nl-emerald)] shadow-sm'
                      : 'border-transparent opacity-70 hover:opacity-100'
                  }`}
                >
                  <SafeImage src={imgUrl} alt="" className="w-full h-full object-cover" />
                </button>
              ))}
            </div>
          )}
        </div>
        <div className="p-6 sm:p-7 flex flex-col gap-4 relative">
          <button
            type="button"
            onClick={onClose}
            aria-label="Close quick view"
            className="absolute top-4 right-4 p-1.5 rounded-full text-[var(--nl-muted)] hover:bg-[var(--nl-ivory)] hover:text-[var(--nl-deep)] transition-colors"
          >
            <X className="w-4 h-4" />
          </button>
          <div className="pr-7">
            <div className="text-xs text-[var(--nl-muted)]">
              {product.categoryLabel}
              {product.manufacturer ? ` · ${product.manufacturer}` : ''}
            </div>
            <h2 className="font-heading text-2xl sm:text-[26px] font-semibold text-[var(--nl-deep)] leading-tight mt-1">
              {product.name}
            </h2>
          </div>
          <p className="text-xs sm:text-sm text-[var(--nl-muted)] leading-relaxed">{product.subtitle}</p>

          <div className="flex items-baseline gap-2.5 pt-1 border-t border-[var(--nl-border)]">
            <span className="text-2xl font-bold text-[var(--nl-deep)] tabular-nums">
              {formatINR(variant.price)}
            </span>
            {variant.mrp > variant.price && (
              <span className="text-xs text-[var(--nl-muted)] line-through tabular-nums">
                {formatINR(variant.mrp)}
              </span>
            )}
            <span className="text-xs text-[#1F6B45] font-medium ml-auto">
              In stock
            </span>
          </div>

          <div className="space-y-1.5">
            <div className="text-xs font-semibold text-[var(--nl-deep)]">Pack Size</div>
            <div className="flex flex-wrap gap-2">
              {product.variants.map((v) => (
                <button
                  key={v.id}
                  type="button"
                  onClick={() => setVariantId(v.id)}
                  className={`px-3.5 py-1.5 text-xs font-medium nl-btn border transition-colors whitespace-nowrap ${
                    v.id === variant.id
                      ? 'bg-[var(--nl-forest)] text-white border-[var(--nl-forest)]'
                      : 'border-[var(--nl-border)] text-[var(--nl-text)] hover:border-[var(--nl-forest)]'
                  }`}
                >
                  {v.label}
                </button>
              ))}
            </div>
          </div>

          <div className="mt-auto pt-4 flex flex-col gap-2">
            <div className={`grid gap-2 ${onBuyNow ? 'grid-cols-2' : 'grid-cols-1'}`}>
              <button
                type="button"
                onClick={() => {
                  store.addToCart(product.id, variant.id);
                  onClose();
                }}
                className="w-full py-3 px-3 text-sm font-semibold bg-[var(--nl-forest)] text-white nl-green-btn nl-btn inline-flex items-center justify-center gap-1.5 whitespace-nowrap"
              >
                <ShoppingBag className="w-4 h-4 shrink-0" />
                <span>Add to Cart</span>
              </button>
              {onBuyNow && (
                <button
                  type="button"
                  onClick={() => {
                    onBuyNow(product.id, variant.id);
                    onClose();
                  }}
                  className="w-full py-3 px-3 text-sm font-semibold bg-[var(--nl-gold)] hover:bg-[var(--nl-gold-hover)] text-[#073B2B] border border-[#B08D42]/60 nl-btn nl-btn-sheen inline-flex items-center justify-center gap-1.5 whitespace-nowrap"
                >
                  <Zap className="w-4 h-4 shrink-0" />
                  <span>Buy Now</span>
                </button>
              )}
            </div>
            <button
              type="button"
              onClick={() => {
                onClose();
                onOpenFull(product.slug);
              }}
              className="w-full py-2 text-xs font-semibold text-[var(--nl-forest)] hover:text-[var(--nl-emerald)] hover:underline whitespace-nowrap"
            >
              View Full Details & Specifications →
            </button>
          </div>
        </div>
      </div>
    </div>
  );
};

type CollectionTab = 'featured' | 'bestsellers' | 'new' | 'offers';

export const HomePage: React.FC<HomePageProps> = ({ store, onNavigate, onOpenCategory }) => {
  const [quickViewProduct, setQuickViewProduct] = useState<Product | null>(null);
  const [lightboxItem, setLightboxItem] = useState<WellnessGalleryItem | null>(null);
  const [activeTab, setActiveTab] = useState<CollectionTab>('featured');
  const [newsletterEmail, setNewsletterEmail] = useState('');
  const [newsletterDone, setNewsletterDone] = useState(false);

  const photographedProducts = store.products.filter((p) => Boolean(p.image));
  const featuredProducts =
    photographedProducts.length > 0
      ? photographedProducts.slice(0, 5)
      : store.products.filter((p) => p.featured).slice(0, 6);
  const bestsellerProducts = [
    ...photographedProducts,
    ...store.products.filter((p) => !p.image),
  ].slice(0, 4);
  const newArrivals = store.products.filter((p) => p.newArrival).slice(0, 4);
  const specialOffers = store.products
    .filter((p) => p.variants[0]?.mrp > p.variants[0]?.price)
    .slice(0, 4);

  const stepLightbox = (dir: -1 | 1) => {
    if (!lightboxItem) return;
    const idx = WELLNESS_GALLERY.findIndex((x) => x.id === lightboxItem.id);
    if (idx < 0) return;
    const nextIdx = (idx + dir + WELLNESS_GALLERY.length) % WELLNESS_GALLERY.length;
    setLightboxItem(WELLNESS_GALLERY[nextIdx]);
  };

  useEffect(() => {
    if (!lightboxItem) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setLightboxItem(null);
      else if (e.key === 'ArrowRight') stepLightbox(1);
      else if (e.key === 'ArrowLeft') stepLightbox(-1);
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  });

  const collectionTabs: { id: CollectionTab; label: string; items: Product[] }[] = [
    { id: 'featured', label: 'Featured', items: featuredProducts.length ? featuredProducts : store.products.slice(0, 6) },
    { id: 'bestsellers', label: 'All Products', items: bestsellerProducts },
    { id: 'new', label: 'New Arrivals', items: newArrivals },
    { id: 'offers', label: 'Special Offers', items: specialOffers },
  ].filter((t) => t.items.length > 0) as { id: CollectionTab; label: string; items: Product[] }[];

  const currentTab = collectionTabs.find((t) => t.id === activeTab) ?? collectionTabs[0];

  const handleNewsletter = (e: React.FormEvent) => {
    e.preventDefault();
    if (!newsletterEmail.trim()) return;
    setNewsletterDone(true);
    setNewsletterEmail('');
    store.showToast('Subscribed to NeoLives Mart updates');
  };

  const renderProductGrid = (items: Product[], cols = 'lg:grid-cols-4', showCatalogCard = false) => (
    <div className={`grid grid-cols-2 ${cols} gap-3.5 sm:gap-6`}>
      {items.map((product, idx) => {
        const dirs = ['left', 'up', 'down', 'right'] as const;
        return (
          <Reveal key={product.id} direction={dirs[idx % dirs.length]} delay={idx * 75}>
            <ProductCard
              product={product}
              language={store.language}
              isWishlisted={store.wishlist.includes(product.id)}
              onSelect={(slug) => onNavigate('product', slug)}
              onAddToCart={store.addToCart}
              onBuyNow={(pid, vid) => {
                store.addToCart(pid, vid, 1);
                onNavigate('checkout');
              }}
              onToggleWishlist={store.toggleWishlist}
              onQuickView={setQuickViewProduct}
            />
          </Reveal>
        );
      })}
      {showCatalogCard && store.products.length > items.length && (
        <Reveal direction="right" delay={items.length * 75}>
          <button
            type="button"
            onClick={() => onNavigate('shop')}
            className="group nl-green-dark-card w-full h-full min-h-[340px] rounded-lg border border-[var(--nl-gold)]/35 p-7 sm:p-8 text-left flex flex-col justify-between text-white"
            style={{
              background:
                'radial-gradient(circle at 88% 12%, rgba(198,164,91,0.22), transparent 52%), linear-gradient(155deg, #073B2B 0%, #0C5138 100%)',
            }}
          >
            <div className="space-y-3">
              <span className="nl-eyebrow-rule text-[11px] font-semibold tracking-[0.12em] uppercase text-[var(--nl-gold)]">
                Full Apothecary
              </span>
              <div className="font-heading text-5xl sm:text-6xl font-semibold text-white tabular-nums leading-none">
                {store.products.length}
              </div>
              <h3 className="font-heading text-2xl font-semibold text-white leading-snug">
                Verified Formulations in Our Catalog
              </h3>
              <p className="text-xs sm:text-sm text-[#D4DDD4] leading-relaxed">
                Explore Classical, Patent, and Folklore Neolives &amp; Neolife Ayurvedic formulations crafted in-house.
              </p>
            </div>
            <span className="inline-flex items-center gap-2 pt-4 mt-4 border-t border-white/15 text-sm font-semibold text-[var(--nl-gold)] group-hover:text-white transition-colors">
              <span>Browse Full Catalog</span>
              <ArrowRight className="w-4 h-4 transition-transform group-hover:translate-x-1" />
            </span>
          </button>
        </Reveal>
      )}
    </div>
  );

  return (
    <div>
      {/* 1. Flagship Split Hero (Staggered Entrance · Panning Botanical Backdrop · Dual Aurora) */}
      <section className="nl-hero-aurora text-white bg-[#092C20]">
        {/* Full-bleed smoothly panning botanical garden backdrop */}
        <div className="nl-hero-bg-layer" aria-hidden="true">
          <img src={IMAGES.wellnessGarden} alt="" />
        </div>
        <div className="nl-hero-bg-scrim" aria-hidden="true" />

        <div className="relative z-10 nl-container px-4 sm:px-5 py-9 sm:py-14 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-stretch">
          <div className="lg:col-span-6 flex flex-col justify-center space-y-5 nl-hero-stagger">
            <div className="flex flex-wrap items-center justify-between gap-3">
              <span className="nl-hero-copy text-xs font-medium tracking-wide text-[var(--nl-gold)]">
                {store.language === 'kn'
                  ? 'ನಿಯೋಲೈವ್ಸ್ ವೆಲ್ನೆಸ್ ಸೆಂಟರ್ ಪ್ರೈವೇಟ್ ಲಿಮಿಟೆಡ್ · ಅಧಿಕೃತ ಆಯುರ್ವೇದ'
                  : 'Neolives Wellness Center Private Limited · Authentic Ayurveda'}
              </span>

              <div
                className="inline-flex p-0.5 rounded-full bg-white/10 border border-[var(--nl-gold)]/40"
                role="group"
                aria-label="Hero language switcher"
                data-no-kn
              >
                <button
                  type="button"
                  onClick={() => store.setLanguage('en')}
                  className={`px-3 py-1 rounded-full text-xs font-semibold transition-colors ${
                    store.language === 'en'
                      ? 'bg-[var(--nl-gold)] text-[#0E2E21]'
                      : 'text-[#DDE5DD] hover:text-white'
                  }`}
                >
                  English
                </button>
                <button
                  type="button"
                  onClick={() => store.setLanguage('kn')}
                  className={`px-3 py-1 rounded-full text-xs font-semibold transition-colors ${
                    store.language === 'kn'
                      ? 'bg-[var(--nl-gold)] text-[#0E2E21]'
                      : 'text-[#DDE5DD] hover:text-white'
                  }`}
                >
                  ಕನ್ನಡ
                </button>
              </div>
            </div>

            <h1
              className={`nl-hero-title font-semibold text-white ${
                store.language === 'kn'
                  ? 'text-[1.55rem] sm:text-4xl lg:text-[2.75rem] leading-[1.28]'
                  : 'font-heading text-[1.95rem] sm:text-5xl lg:text-[3.4rem] leading-[1.09] tracking-[0.02em]'
              }`}
              style={{ textWrap: 'balance' }}
            >
              {store.language === 'kn'
                ? 'ಸಾಂಪ್ರದಾಯಿಕ ಚಿಕಿತ್ಸೆ. ಆಧುನಿಕ ಸ್ವಾಸ್ಥ್ಯ.'
                : 'Traditional Healing. Modern Wellness.'}
            </h1>

            <div className="nl-hero-rule" aria-hidden="true" />

            <p className="nl-hero-copy text-sm sm:text-base text-[#D7DFD7] leading-relaxed max-w-xl">
              {store.language === 'kn'
                ? 'ಅಧಿಕೃತ ಆಯುರ್ವೇದ ಔಷಧಿಗಳು, ಶಾಸ್ತ್ರೀಯ ತೈಲಗಳು ಮತ್ತು ದೈನಂದಿನ ಗಿಡಮೂಲಿಕೆ ಪಾನೀಯಗಳು ಸುರಕ್ಷಿತವಾಗಿ ನಿಮ್ಮ ಮನೆ ಬಾಗಿಲಿಗೆ.'
                : 'Authentic Ayurvedic formulations, classical botanical oils, and daily herbal infusions delivered with care across India.'}
            </p>

            <div className="pt-1 flex flex-wrap items-center gap-3">
              <button
                type="button"
                onClick={() => onNavigate('shop')}
                className="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm font-semibold bg-[var(--nl-gold)] text-[#073B2B] hover:bg-[#D4B66E] active:bg-[var(--nl-jade)] active:text-white active:scale-[0.985] nl-btn nl-btn-sheen shadow-md transition-all whitespace-nowrap"
              >
                <span>{store.language === 'kn' ? 'ಈಗ ಖರೀದಿಸಿ' : 'Shop Now'}</span>
                <ArrowRight className="w-4 h-4" />
              </button>
              <button
                type="button"
                onClick={() =>
                  document.getElementById('bestsellers')?.scrollIntoView({ behavior: 'smooth' })
                }
                className="flex-1 sm:flex-none inline-flex items-center justify-center gap-2 px-6 py-3.5 text-sm font-medium text-white border border-white/35 hover:border-[var(--nl-mint-glow)] hover:bg-[#1B7D54]/45 active:bg-[#1B7D54]/65 active:scale-[0.985] nl-btn transition-all whitespace-nowrap"
              >
                {store.language === 'kn' ? 'ಜನಪ್ರಿಯ ಉತ್ಪನ್ನಗಳು' : 'Explore Bestsellers'}
              </button>
            </div>

            <div className="pt-4 border-t border-white/15 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-[#C7D1C8]">
              <span>Free delivery above ₹999</span>
              <span aria-hidden="true">·</span>
              <span>UPI, Cards & COD</span>
              <span aria-hidden="true">·</span>
              <span>Pan-India Shipping</span>
            </div>
          </div>

          <div className="lg:col-span-6 nl-hero-media-in">
            <div className="nl-hero-frame h-full">
              <div className="relative z-10 w-full h-full aspect-[16/10] lg:aspect-auto lg:min-h-[420px] rounded-xl overflow-hidden border border-[var(--nl-gold)]/35 bg-[#0D2B1F] shadow-2xl">
                <SafeImage
                  src={IMAGES.hero}
                  alt="NeoLives Mart Ayurvedic amber glass bottles, turmeric root, and brass mortar"
                  className="w-full h-full object-cover nl-ken-burns"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      {/* 1b. Quiet Editorial Heritage Marquee Ribbon */}
      <div
        className="nl-marquee nl-marquee-drop"
        role="region"
        aria-label={store.language === 'kn' ? 'ನಿಯೋಲೈವ್ಸ್ ಮಾರ್ಟ್ ವಿಶೇಷಗಳು' : 'NeoLives Mart highlights'}
      >
        <div className="nl-marquee-track">
          {[0, 1].map((loop) => (
            <div
              key={loop}
              className="flex items-center gap-8 pr-8 whitespace-nowrap text-xs font-semibold tracking-[0.12em] uppercase text-[#E7E1CF]"
              aria-hidden={loop === 1}
            >
              {(store.language === 'kn'
                ? [
                    'ಕರಾವಳಿ ಕರ್ನಾಟಕದ ಪರಂಪರೆ',
                    'ಶಾಸ್ತ್ರೀಯ ಮತ್ತು ಪೇಟೆಂಟ್ ಆಯುರ್ವೇದ',
                    'ಸುರಕ್ಷಿತ ಪ್ಯಾಕೇಜಿಂಗ್',
                    'ಭಾರತದಾದ್ಯಂತ ಟ್ರ್ಯಾಕ್ಡ್ ವಿತರಣೆ',
                    'UPI, ಕಾರ್ಡ್‌ಗಳು, ನೆಟ್ ಬ್ಯಾಂಕಿಂಗ್ ಮತ್ತು COD',
                    'ಪಾರದರ್ಶಕ ಕಾನೂನು ಮತ್ತು ನೀತಿ ಕೇಂದ್ರ',
                  ]
                : [
                    'Coastal Karnataka Heritage',
                    'Classical & Patent Ayurvedic Formulations',
                    'Protective Packaging for Transit',
                    'Tracked Pan-India Dispatch',
                    'UPI, Cards, Net Banking & COD',
                    'Transparent Legal & Policy Centre',
                  ]
              ).map((txt) => (
                <React.Fragment key={`${loop}-${txt}`}>
                  <span className="transition-colors duration-200 hover:text-[var(--nl-gold)]">
                    {txt}
                  </span>
                  <span aria-hidden="true" className="nl-marquee-star">
                    ✦
                  </span>
                </React.Fragment>
              ))}
            </div>
          ))}
        </div>
      </div>

      {/* 1c. Enterprise Service & Heritage Ledger (full-width 4-column strip below hero) */}
      <section className="bg-white border-b border-[var(--nl-border)]" aria-label="Store highlights">
        <div className="nl-container px-4 sm:px-5 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-[var(--nl-border)]">
          {[
            {
              figure: String(store.products.length || 21),
              title: 'Neolives Formulations',
              sub: 'Classical, Patent & Folklore',
            },
            {
              figure: '2',
              title: 'Wellness Centers',
              sub: 'Udupi & Brahmavara, coastal Karnataka',
            },
            {
              figure: '₹999',
              title: 'Free Pan-India Shipping',
              sub: 'Standard tracked delivery on eligible orders',
            },
            {
              figure: 'UPI · COD',
              title: 'Secure Checkout',
              sub: 'Encrypted cards, UPI, net banking & COD',
            },
          ].map((stat) => (
            <div key={stat.title} className="nl-trust-ledger-item px-4 sm:px-6 py-5 sm:py-6 flex flex-col gap-0.5">
              <span className="font-heading text-2xl sm:text-[28px] font-semibold text-[var(--nl-forest)] tabular-nums leading-none mb-1">
                {stat.figure}
              </span>
              <strong className="text-xs sm:text-[13px] font-semibold text-[var(--nl-deep)]">
                {stat.title}
              </strong>
              <span className="text-[11px] sm:text-xs text-[var(--nl-muted)] leading-snug">
                {stat.sub}
              </span>
            </div>
          ))}
        </div>
      </section>

      {/* 2. Shop by Category (Photo Scrim Cards — Left/Top/Top/Right Arc) */}
      <section className="nl-container px-4 sm:px-5 py-14 lg:py-20">
        <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-9">
          <Reveal direction="left">
            <div>
              <div className="nl-eyebrow-rule text-xs font-semibold uppercase tracking-[0.12em] text-[var(--nl-herbal)] mb-1.5">
                Browse by Practice
              </div>
              <h2 className="font-heading text-3xl lg:text-[2.45rem] font-semibold text-[var(--nl-deep)] leading-tight">
                Shop by Category
              </h2>
            </div>
          </Reveal>
          <Reveal direction="right">
            <button
              type="button"
              onClick={() => onNavigate('shop')}
              className="self-start sm:self-auto px-4 py-2 text-xs font-semibold text-[var(--nl-deep)] bg-white border border-[var(--nl-border)] nl-green-outline-btn nl-btn"
            >
              View All
            </button>
          </Reveal>
        </div>

        {store.categories.length > 0 ? (
          <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
            {store.categories.slice(0, 4).map((cat, idx) => {
              const catDirs = ['left', 'down', 'up', 'right'] as const;
              const fallbacks = [IMAGES.wellnessHerbs, IMAGES.wellnessAbhyanga, IMAGES.wellnessMorning, IMAGES.wellnessConsultation];
              return (
                <Reveal key={cat.id} direction={catDirs[idx % catDirs.length]} delay={idx * 90}>
                  <button
                    type="button"
                    onClick={() => onOpenCategory(cat.id)}
                    className="group nl-shine-media relative w-full aspect-[4/5] rounded-lg overflow-hidden border border-[var(--nl-border)] bg-[#EBE6D7] text-left flex items-end hover:-translate-y-1.5 hover:border-[var(--nl-leaf-border)] hover:shadow-[0_18px_38px_rgba(15,106,72,0.22)] active:scale-[0.985] transition-all"
                  >
                    <SafeImage
                      src={cat.image || fallbacks[idx % fallbacks.length]}
                      alt={cat.name}
                      className="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                    />
                    <div className="relative z-10 w-full px-4 pt-12 pb-4 nl-green-scrim">
                      <h3 className="font-heading text-base font-semibold text-white transition-transform group-hover:translate-x-1">
                        {cat.name}
                      </h3>
                      <span className="text-xs text-[#D9E0D9] group-hover:text-[var(--nl-mint-glow)] transition-colors tabular-nums">
                        {cat.count} products
                      </span>
                    </div>
                  </button>
                </Reveal>
              );
            })}
          </div>
        ) : (
          <div className="bg-white border border-dashed border-[var(--nl-forest)]/30 rounded-xl p-8 text-center space-y-2">
            <p className="text-sm font-semibold text-[var(--nl-deep)]">
              Live WooCommerce categories load automatically
            </p>
            <p className="text-xs text-[var(--nl-muted)] max-w-xl mx-auto leading-relaxed">
              No placeholder categories are shown. Published categories from{' '}
              <span className="font-mono text-[var(--nl-deep)]">{store.storeUrl}</span> appear here as soon as your WooCommerce Store API responds.
            </p>
          </div>
        )}
      </section>

      {/* 2b. Reverse-Direction Clickable Formulations Marquee (Real CSV Catalog Types & Forms) */}
      {(CATALOG_META.types.length > 0 || CATALOG_META.dosageForms.length > 0) && (
        <div
          className="nl-marquee nl-marquee--light nl-marquee--reverse"
          role="region"
          aria-label="Browse Ayurveda practices and dosage forms"
        >
          <div className="nl-marquee-track">
            {[0, 1].map((loop) => (
              <div
                key={loop}
                className="flex items-center gap-7 pr-7 whitespace-nowrap"
                aria-hidden={loop === 1}
              >
                {[
                  ...CATALOG_META.types.map((t) => ({ name: t.name, count: t.count })),
                  ...CATALOG_META.dosageForms.slice(0, 10).map((f) => ({ name: f.name, count: f.count })),
                ].map((item) => {
                  const slug = item.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                  return (
                    <React.Fragment key={`${loop}-${item.name}`}>
                      <button
                        type="button"
                        tabIndex={loop === 1 ? -1 : 0}
                        onClick={() => onOpenCategory(slug)}
                        className="nl-marquee-link"
                      >
                        <span>{item.name}</span>
                        <span className="text-[11px] font-medium text-[var(--nl-muted)] tabular-nums">
                          ({item.count})
                        </span>
                      </button>
                      <span aria-hidden="true" className="nl-marquee-star text-[var(--nl-emerald)]">
                        ✦
                      </span>
                    </React.Fragment>
                  );
                })}
              </div>
            ))}
          </div>
        </div>
      )}

      {/* 3. Interactive Collection Showcase (Featured / Bestsellers / New Arrivals / Offers) */}
      <section id="bestsellers" className="bg-white border-y border-[var(--nl-border)] py-14 lg:py-20">
        <div className="nl-container px-4 sm:px-5">
          <div className="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-9">
            <Reveal direction="left">
              <div>
                <div className="nl-eyebrow-rule text-xs font-semibold uppercase tracking-[0.12em] text-[var(--nl-herbal)] mb-1.5">
                  Curated Catalog
                </div>
                <h2 className="font-heading text-3xl lg:text-[2.45rem] font-semibold text-[var(--nl-deep)] leading-tight">
                  Explore Formulations
                </h2>
              </div>
            </Reveal>

            <Reveal direction="right">
              <div className="flex flex-wrap items-center gap-3">
                <div
                  role="tablist"
                  aria-label="Product collections"
                  className="inline-flex flex-wrap items-center gap-1 p-1 bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-lg"
                >
                  {collectionTabs.map((tab) => {
                    const isActive = tab.id === currentTab?.id;
                    return (
                      <button
                        key={tab.id}
                        type="button"
                        role="tab"
                        aria-selected={isActive}
                        onClick={() => setActiveTab(tab.id)}
                        className={`px-3.5 py-1.5 text-xs font-semibold rounded-md transition-all whitespace-nowrap ${
                          isActive
                            ? 'bg-[var(--nl-emerald)] text-white shadow-sm'
                            : 'text-[var(--nl-muted)] hover:bg-[var(--nl-leaf-wash)] hover:text-[var(--nl-emerald)]'
                        }`}
                      >
                        {tab.label}
                      </button>
                    );
                  })}
                </div>

                <button
                  type="button"
                  onClick={() => onNavigate('shop')}
                  className="px-4 py-2 text-xs font-semibold text-[var(--nl-deep)] bg-white border border-[var(--nl-border)] nl-green-outline-btn nl-btn whitespace-nowrap"
                >
                  View All
                </button>
              </div>
            </Reveal>
          </div>

          {store.syncStatus === 'loading' && store.products.length === 0 ? (
            <div className="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
              {[0, 1, 2, 3].map((s) => (
                <div
                  key={s}
                  className="h-80 rounded-xl bg-[var(--nl-ivory)] border border-[var(--nl-border)] animate-pulse"
                />
              ))}
            </div>
          ) : currentTab ? (
            <div key={currentTab.id} className="nl-page-enter">
              {renderProductGrid(
                currentTab.items,
                currentTab.id === 'featured' ? 'lg:grid-cols-3' : 'lg:grid-cols-4',
                currentTab.id === 'featured'
              )}
            </div>
          ) : (
            <div className="bg-[var(--nl-ivory)] border border-dashed border-[var(--nl-forest)]/30 rounded-xl p-10 text-center space-y-3">
              <p className="text-base font-semibold text-[var(--nl-deep)]">
                {store.syncStatus === 'offline'
                  ? 'Connect your live WooCommerce catalog'
                  : 'No published WooCommerce products found yet'}
              </p>
              <p className="text-xs text-[var(--nl-muted)] max-w-xl mx-auto leading-relaxed">
                All dummy medicines have been removed.{' '}
                {store.syncError
                  ? store.syncError
                  : `Add published products in WooCommerce at ${store.storeUrl} to display live pricing, images, and stock here.`}
              </p>
              <div className="flex flex-wrap items-center justify-center gap-3 pt-1">
                <button
                  type="button"
                  onClick={() => void store.syncLiveCatalog()}
                  className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold border border-[var(--nl-border)] bg-white text-[var(--nl-deep)] nl-green-outline-btn nl-btn"
                >
                  <RefreshCw className="w-3.5 h-3.5" />
                  <span>Sync WooCommerce Now</span>
                </button>
              </div>
            </div>
          )}
        </div>
      </section>

      {/* 3b. Flagship Bento Spotlight — Studio-Photographed In-House Neolives Formulations */}
      {photographedProducts.length >= 3 && (
        <section className="bg-[var(--nl-ivory)] border-b border-[var(--nl-border)] py-14 lg:py-20" aria-label="Signature Neolives Formulations">
          <div className="nl-container px-4 sm:px-5 space-y-8">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
              <Reveal direction="left">
                <div>
                  <div className="nl-eyebrow-rule text-xs font-semibold uppercase tracking-[0.14em] text-[var(--nl-herbal)] mb-1.5">
                    Signature House Editions
                  </div>
                  <h2 className="font-heading text-3xl lg:text-[2.5rem] font-semibold text-[var(--nl-deep)] leading-tight">
                    Crafted Exclusively by Neolives
                  </h2>
                </div>
              </Reveal>
              <Reveal direction="right">
                <button
                  type="button"
                  onClick={() => onNavigate('shop')}
                  className="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[var(--nl-forest)] hover:text-[var(--nl-deep)] transition-colors self-start sm:self-auto"
                >
                  <span>Explore all {store.products.length} formulations</span>
                  <ArrowRight className="w-4 h-4" />
                </button>
              </Reveal>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 sm:gap-5 items-stretch">
              {/* Commanding Hero Bento Tile (First Studio Formulation) */}
              {(() => {
                const heroProd = photographedProducts[0];
                const v = heroProd.variants[0];
                return (
                  <Reveal direction="left" className="lg:col-span-6">
                    <div className="group relative h-full min-h-[380px] sm:min-h-[460px] rounded-xl overflow-hidden border border-[var(--nl-gold)]/45 bg-[#073B2B] shadow-[0_20px_48px_rgba(7,59,43,0.16)] flex flex-col justify-end">
                      <SafeImage
                        src={heroProd.image}
                        alt={heroProd.name}
                        className="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                      />
                      <div
                        className="relative z-10 p-6 sm:p-8 text-white space-y-3"
                        style={{
                          background:
                            'linear-gradient(180deg, rgba(5,41,30,0) 0%, rgba(5,41,30,0.72) 45%, rgba(5,41,30,0.95) 100%)',
                        }}
                      >
                        <div className="flex flex-wrap items-center gap-2 text-[10px] uppercase tracking-[0.2em] font-semibold text-[#E2C785]">
                          <span>Flagship Edition</span>
                          <span>·</span>
                          <span>{heroProd.categoryLabel}</span>
                        </div>
                        <h3 className="font-heading text-3xl sm:text-4xl font-semibold text-white leading-tight">
                          {heroProd.name}
                        </h3>
                        <p className="text-xs sm:text-sm text-[#DCECE3] max-w-md leading-relaxed">
                          {v?.label} · Prepared under Neolives Wellness Center Private Limited quality standards.
                        </p>
                        <div className="flex flex-wrap items-center justify-between gap-3 pt-3 border-t border-white/15">
                          <span className="font-heading text-2xl font-semibold text-white tabular-nums">
                            {formatINR(v?.price ?? 0)}
                          </span>
                          <div className="flex flex-wrap gap-2">
                            <button
                              type="button"
                              onClick={() => v && store.addToCart(heroProd.id, v.id)}
                              className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-white/15 hover:bg-white/25 border border-white/40 text-white nl-btn"
                            >
                              <ShoppingBag className="w-3.5 h-3.5" />
                              <span>Add to Cart</span>
                            </button>
                            <button
                              type="button"
                              onClick={() => {
                                if (v) {
                                  store.addToCart(heroProd.id, v.id, 1);
                                  onNavigate('checkout');
                                }
                              }}
                              className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-[var(--nl-gold)] text-[#05291E] hover:bg-[#D4B570] nl-btn"
                            >
                              <Zap className="w-3.5 h-3.5" />
                              <span>Buy Now</span>
                            </button>
                          </div>
                        </div>
                      </div>
                    </div>
                  </Reveal>
                );
              })()}

              {/* Secondary 2x2 Bento Tiles */}
              <div className="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                {photographedProducts.slice(1, 5).map((prod, idx) => {
                  const v = prod.variants[0];
                  return (
                    <Reveal key={prod.id} direction={idx % 2 === 0 ? 'up' : 'right'} delay={idx * 70}>
                      <div className="group h-full bg-white rounded-xl border border-[var(--nl-border)] overflow-hidden flex flex-col justify-between hover:border-[var(--nl-gold)]/70 hover:shadow-[0_14px_34px_rgba(7,59,43,0.1)] transition-all">
                        <button
                          type="button"
                          onClick={() => onNavigate('product', prod.slug)}
                          className="relative aspect-[4/3] w-full overflow-hidden bg-[#F5F2E8] text-left"
                        >
                          <SafeImage
                            src={prod.image}
                            alt={prod.name}
                            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                          />
                        </button>
                        <div className="p-4 flex flex-col gap-2.5 flex-1 justify-between">
                          <div>
                            <p className="text-[10px] uppercase tracking-[0.16em] font-semibold text-[var(--nl-herbal)]">
                              {prod.categoryLabel}
                            </p>
                            <button
                              type="button"
                              onClick={() => onNavigate('product', prod.slug)}
                              className="font-heading text-lg font-semibold text-[var(--nl-deep)] hover:text-[var(--nl-forest)] text-left leading-snug mt-0.5 block"
                            >
                              {prod.name}
                            </button>
                            <span className="text-xs text-[var(--nl-muted)]">{v?.label}</span>
                          </div>
                          <div className="space-y-2 pt-2 border-t border-[var(--nl-border)]/70">
                            <div className="font-heading text-lg font-semibold text-[var(--nl-deep)] tabular-nums">
                              {formatINR(v?.price ?? 0)}
                            </div>
                            <div className="grid grid-cols-2 gap-1.5">
                              <button
                                type="button"
                                onClick={() => v && store.addToCart(prod.id, v.id)}
                                className="inline-flex items-center justify-center gap-1 px-2 py-1.5 text-[11px] font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn whitespace-nowrap"
                              >
                                <ShoppingBag className="w-3 h-3 shrink-0" />
                                <span>Add to Cart</span>
                              </button>
                              <button
                                type="button"
                                onClick={() => {
                                  if (v) {
                                    store.addToCart(prod.id, v.id, 1);
                                    onNavigate('checkout');
                                  }
                                }}
                                className="inline-flex items-center justify-center gap-1 px-2 py-1.5 text-[11px] font-semibold text-[#073B2B] bg-[var(--nl-gold)] hover:bg-[var(--nl-gold-hover)] nl-btn whitespace-nowrap"
                              >
                                <Zap className="w-3 h-3 shrink-0" />
                                <span>Buy Now</span>
                              </button>
                            </div>
                          </div>
                        </div>
                      </div>
                    </Reveal>
                  );
                })}
              </div>
            </div>
          </div>
        </section>
      )}

      {/* 6. Why Choose NeoLives Mart? (Shopper-Focused Trust Band) */}
      <section
        className="nl-dark-aurora text-white py-16 lg:py-20"
        style={{
          background:
            'radial-gradient(circle at 12% 10%, rgba(197,164,91,0.14), transparent 42%), linear-gradient(155deg, #0D3123 0%, #103B2B 60%, #134430 100%)',
        }}
      >
        <div className="nl-container px-4 sm:px-5">
          <Reveal direction="flip">
            <div className="text-center mb-10">
              <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)] mb-1">
                Our Promise
              </div>
              <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-white">
                Why Choose NeoLives Mart?
              </h2>
              <div className="nl-section-rule" aria-hidden="true" />
            </div>
          </Reveal>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {[
              {
                icon: ShieldCheck,
                title: 'Authentic Formulations',
                text: 'Carefully sourced Ayurvedic essentials packed in protective amber & matte glass bottles.',
              },
              {
                icon: CreditCard,
                title: 'Secure Payments',
                text: 'Encrypted checkout with UPI, debit/credit cards, net banking, and Cash on Delivery.',
              },
              {
                icon: Truck,
                title: 'Reliable Pan-India Delivery',
                text: 'Live shipment tracking and free standard shipping on eligible orders above ₹999.',
              },
              {
                icon: MapPin,
                title: 'Direct Center Support',
                text: 'Backed by our NeoLife Wellness Centers in Udupi and Brahmavara, Karnataka.',
              },
            ].map((item, idx) => {
              const Icon = item.icon;
              return (
                <Reveal key={item.title} direction={idx % 2 === 0 ? 'left' : 'right'} delay={idx * 90}>
                  <div className="group nl-green-dark-card h-full bg-white/5 border border-[var(--nl-gold)]/28 rounded-lg p-6 space-y-2.5">
                    <span className="w-11 h-11 rounded-full bg-[var(--nl-gold)]/15 text-[var(--nl-gold)] group-hover:bg-[var(--nl-gold)] group-hover:text-[#073B2B] inline-flex items-center justify-center transition-all">
                      <Icon className="w-5 h-5" strokeWidth={1.8} />
                    </span>
                    <h3 className="font-heading text-base font-semibold text-white">{item.title}</h3>
                    <p className="text-xs text-[#D3DDD4] leading-relaxed">{item.text}</p>
                  </div>
                </Reveal>
              );
            })}
          </div>
        </div>
      </section>

      {/* 7. Daily Ritual Guide (Morning · Midday · Evening) */}
      <section className="bg-white border-b border-[var(--nl-border)] py-14 lg:py-20">
        <div className="nl-container px-4 sm:px-5">
          <Reveal direction="down">
            <div className="text-center max-w-2xl mx-auto mb-10">
              <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
                Dinacharya Guide
              </div>
              <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)]">
                From Sunrise to Restful Evening
              </h2>
              <p className="text-sm text-[var(--nl-muted)] mt-2 leading-relaxed">
                Three calm, approachable daily rituals inspired by traditional coastal Karnataka routines.
              </p>
            </div>
          </Reveal>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {[
              {
                index: 'I. Morning · 6:30 AM',
                title: 'Awaken & Warm',
                desc: 'Begin gently with warm hydration, fresh tulsi infusions, and steady breath.',
                cta: 'Explore Morning Care',
                image: IMAGES.wellnessMorning,
                cat: 'infusions',
              },
              {
                index: 'II. Midday · 1:00 PM',
                title: 'Nourish & Balance',
                desc: 'Support steady daily vitality with seasonal spices, whole herbs, and mindful meals.',
                cta: 'Explore Botanicals',
                image: IMAGES.wellnessHerbs,
                cat: 'capsules',
              },
              {
                index: 'III. Evening · 8:30 PM',
                title: 'Unwind & Restore',
                desc: 'Slow down with warm botanical oil care, soothing aromatics, and unhurried rest.',
                cta: 'Explore Evening Care',
                image: IMAGES.wellnessAbhyanga,
                cat: 'taila',
              },
            ].map((ritual, idx) => {
              const rDirs = ['left', 'down', 'right'] as const;
              return (
              <Reveal key={ritual.title} direction={rDirs[idx % rDirs.length]} delay={idx * 105}>
                <button
                  type="button"
                  onClick={() => onOpenCategory(ritual.cat)}
                  className="group relative w-full aspect-[4/5] rounded-xl overflow-hidden border border-[var(--nl-border)] bg-[var(--nl-deep)] text-left shadow-sm hover:-translate-y-1.5 hover:border-[var(--nl-gold)] hover:shadow-[0_18px_38px_rgba(15,106,72,0.22)] active:scale-[0.985] transition-all"
                >
                  <SafeImage
                    src={ritual.image}
                    alt={ritual.title}
                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                  />
                  <div className="absolute inset-x-0 bottom-0 px-6 pt-20 pb-6 space-y-1.5 nl-green-scrim">
                    <span className="block text-[11px] font-bold tracking-[0.12em] uppercase text-[var(--nl-gold)] group-hover:text-[var(--nl-mint-glow)] transition-colors">
                      {ritual.index}
                    </span>
                    <h3 className="text-xl font-semibold text-white">{ritual.title}</h3>
                    <p className="text-xs text-[#DCE3DC] leading-relaxed">{ritual.desc}</p>
                    <span className="inline-flex items-center gap-1 pt-1.5 text-xs font-semibold text-[var(--nl-gold)] group-hover:text-white transition-all group-hover:translate-x-1.5">
                      {ritual.cta} <ArrowRight className="w-3.5 h-3.5" />
                    </span>
                  </div>
                </button>
              </Reveal>
              );
            })}
          </div>
        </div>
      </section>

      {/* 8. Ayurvedic Wellness Collections */}
      <section className="nl-container px-4 sm:px-5 py-14 lg:py-18">
        <Reveal direction="down">
          <div className="mb-8">
            <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
              Daily Rituals
            </div>
            <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)]">
              Ayurvedic Wellness Collections
            </h2>
          </div>
        </Reveal>

        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <Reveal direction="left">
            <div className="nl-green-dark-card bg-[var(--nl-deep)] border border-[var(--nl-gold)]/25 text-white rounded-xl overflow-hidden grid grid-cols-1 sm:grid-cols-[1.15fr_0.85fr] min-h-[260px] h-full group">
              <div className="p-7 flex flex-col justify-center gap-3">
                <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)]">
                  Herbal Infusions
                </div>
                <h3 className="font-heading text-2xl font-semibold">Whole-Leaf Botanical Teas</h3>
                <p className="text-sm text-[#D3DCD3] leading-relaxed">
                  Caffeine-free tulsi, ginger, cardamom, and soothing evening infusions crafted for daily balance.
                </p>
                <button
                  type="button"
                  onClick={() => onOpenCategory('herbal-teas')}
                  className="self-start mt-1 px-5 py-2.5 text-xs font-semibold bg-[var(--nl-gold)] text-[#073B2B] hover:bg-[#D4B66E] active:bg-[var(--nl-jade)] active:text-white nl-btn nl-btn-sheen transition-all"
                >
                  Explore Infusions
                </button>
              </div>
              <div className="min-h-[180px] order-first sm:order-last overflow-hidden">
                <SafeImage
                  src={IMAGES.wellnessMorning}
                  alt="Morning herbal infusion ritual overlooking coastal greenery"
                  className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                />
              </div>
            </div>
          </Reveal>

          <Reveal direction="right">
            <div className="nl-green-card bg-white border border-[var(--nl-border)] text-[var(--nl-deep)] rounded-xl overflow-hidden grid grid-cols-1 sm:grid-cols-[1.15fr_0.85fr] min-h-[260px] h-full group">
              <div className="p-7 flex flex-col justify-center gap-3">
                <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)]">
                  Classical Care
                </div>
                <h3 className="font-heading text-2xl font-semibold">Slow-Infused Tailas & Oils</h3>
                <p className="text-sm text-[var(--nl-muted)] leading-relaxed">
                  Traditional botanical oil preparations in UV-protective amber glass for scalp, body, and evening care.
                </p>
                <button
                  type="button"
                  onClick={() => onOpenCategory('classical-oils')}
                  className="self-start mt-1 px-5 py-2.5 text-xs font-semibold bg-[var(--nl-forest)] text-white nl-green-btn nl-btn"
                >
                  Explore Oils
                </button>
              </div>
              <div className="min-h-[180px] order-first sm:order-last overflow-hidden">
                <SafeImage
                  src={IMAGES.wellnessAbhyanga}
                  alt="Warm brass bowl prepared for Abhyanga herbal oil therapy"
                  className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                />
              </div>
            </div>
          </Reveal>
        </div>
      </section>

      {/* 8b. Wellness Sanctuary Bento Gallery (6 Brand-New Ayurvedic Wellness Photos + Lightbox) */}
      <section className="bg-white border-y border-[var(--nl-border)] py-14 lg:py-18">
        <div className="nl-container px-4 sm:px-5">
          <Reveal direction="down">
            <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
              <div>
                <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
                  Sanctuary & Craft
                </div>
                <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)]">
                  Inside the Ayurvedic Ritual
                </h2>
              </div>
              <button
                type="button"
                onClick={() => onNavigate('legal', 'about-us')}
                className="self-start sm:self-auto px-4 py-2 text-xs font-semibold text-[var(--nl-deep)] bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-green-outline-btn nl-btn"
              >
                Explore Centers
              </button>
            </div>
          </Reveal>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            {WELLNESS_GALLERY.map((item, idx) => {
              const gDirs = ['left', 'zoom', 'right', 'left', 'up', 'right'] as const;
              return (
              <Reveal
                key={item.id}
                direction={gDirs[idx % gDirs.length]}
                delay={idx * 80}
                className={item.wide ? 'sm:col-span-2' : ''}
              >
                <button
                  type="button"
                  onClick={() => setLightboxItem(item)}
                  className={`group relative w-full rounded-xl overflow-hidden border border-[var(--nl-border)] bg-[var(--nl-deep)] text-left shadow-sm hover:-translate-y-1.5 hover:border-[var(--nl-leaf-border)] hover:shadow-[0_18px_38px_rgba(15,106,72,0.22)] active:scale-[0.985] transition-all ${
                    item.wide ? 'aspect-[16/9]' : 'aspect-[4/3]'
                  }`}
                >
                  <SafeImage
                    src={item.image}
                    alt={item.alt}
                    className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                  />
                  <div className="absolute inset-x-0 bottom-0 px-5 pt-14 pb-4 nl-green-scrim">
                    <strong className="block text-base font-semibold text-white">
                      {item.title}
                    </strong>
                    <span className="text-xs text-[#DCE3DC] group-hover:text-[var(--nl-mint-glow)] transition-colors">
                      {item.caption}
                    </span>
                  </div>
                </button>
              </Reveal>
              );
            })}
          </div>
        </div>
      </section>

      {/* 9. Live Google & WooCommerce Reviews + Write a Review Section */}
      <ReviewsSection store={store} />

      {/* 10. Live Google Maps & Photos — Neolife Wellness Centers Showcase */}
      <WellnessCentersShowcase />

      {/* 10b. Compact Brand Story & Legal Access Strip */}
      <section className="bg-[var(--nl-ivory)] border-t border-[var(--nl-border)] py-12 lg:py-14">
        <div className="nl-container px-4 sm:px-5 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
          <div className="max-w-2xl space-y-2">
            <div className="text-xs font-semibold uppercase tracking-[0.14em] text-[var(--nl-herbal)]">
              Neolives Wellness Center Private Limited
            </div>
            <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)] leading-tight">
              From Coastal Karnataka to Your Home
            </h2>
            <p className="text-sm text-[var(--nl-muted)] leading-relaxed">
              Every order is carefully packed at our Udupi and Brahmavara centers with clear product information, branded printable payment bills, tracked pan-India dispatch, and attentive support.
            </p>
          </div>
          <div className="flex flex-wrap gap-3 shrink-0">
            <button
              type="button"
              onClick={() => onNavigate('legal', 'about-us')}
              className="px-5 py-2.5 text-sm font-semibold bg-[var(--nl-forest)] text-white nl-green-btn nl-btn"
            >
              Read Our Story
            </button>
            <button
              type="button"
              onClick={() => onNavigate('legal-centre')}
              className="px-5 py-2.5 text-sm font-medium bg-white border border-[var(--nl-border)] text-[var(--nl-deep)] nl-green-outline-btn nl-btn"
            >
              Legal &amp; Policies Centre
            </button>
          </div>
        </div>
      </section>

      {/* 11. Wellness Journal & Newsletter */}
      <section className="bg-[var(--nl-ivory)] border-t border-[var(--nl-border)] py-14 lg:py-18">
        <div className="nl-container px-4 sm:px-5 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <Reveal direction="left" className="lg:col-span-8">
            <div className="mb-6">
              <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
                Wellness Journal
              </div>
              <h2 className="font-heading text-2xl font-semibold text-[var(--nl-deep)]">
                Seasonal Guides
              </h2>
            </div>
            <div className="bg-white border border-dashed border-[var(--nl-forest)]/30 rounded-xl p-8 text-center space-y-2">
              <p className="text-sm font-semibold text-[var(--nl-deep)]">
                Live WordPress Journal
              </p>
              <p className="text-xs text-[var(--nl-muted)] max-w-lg mx-auto leading-relaxed">
                Placeholder articles have been removed. Published posts in WordPress → Posts appear automatically in the live theme’s Seasonal Reading & Guides section.
              </p>
            </div>
          </Reveal>

          <Reveal direction="right" className="lg:col-span-4">
            <div
              className="rounded-xl p-7 text-white space-y-4"
              style={{
                background: 'linear-gradient(160deg, #103B2B 0%, #0E3325 100%)',
              }}
            >
              <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)]">
                Stay Connected
              </div>
              <h3 className="font-heading text-xl font-semibold">Newsletter & Offers</h3>
              <p className="text-sm text-[#D2DBD2] leading-relaxed">
                Hear first about seasonal restocks, wellness guides, and exclusive NeoLives Mart offers.
              </p>
              {newsletterDone ? (
                <div className="py-3 text-sm font-medium text-[var(--nl-gold)]">
                  Thank you — you are subscribed to NeoLives Mart updates.
                </div>
              ) : (
                <form onSubmit={handleNewsletter} className="space-y-3">
                  <input
                    type="email"
                    required
                    value={newsletterEmail}
                    onChange={(e) => setNewsletterEmail(e.target.value)}
                    placeholder="Your email address"
                    className="w-full px-4 py-2.5 text-sm bg-white text-[var(--nl-deep)] rounded-md focus:outline-none focus:ring-2 focus:ring-[var(--nl-gold)]"
                  />
                  <button
                    type="submit"
                    className="w-full py-2.5 text-sm font-semibold bg-[var(--nl-gold)] text-[#103B2B] hover:bg-[#D4B66E] nl-btn nl-btn-sheen transition-colors"
                  >
                    Subscribe
                  </button>
                </form>
              )}
            </div>
          </Reveal>
        </div>
      </section>

      {quickViewProduct && (
        <QuickViewModal
          product={quickViewProduct}
          store={store}
          onClose={() => setQuickViewProduct(null)}
          onOpenFull={(slug) => onNavigate('product', slug)}
          onBuyNow={(pid, vid) => {
            store.addToCart(pid, vid, 1);
            onNavigate('checkout');
          }}
        />
      )}

      {lightboxItem && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/82 backdrop-blur-sm"
          onClick={() => setLightboxItem(null)}
          role="dialog"
          aria-modal="true"
          aria-label={lightboxItem.title}
        >
          <div
            className="relative max-w-4xl w-full bg-[var(--nl-deep)] rounded-xl overflow-hidden border border-[var(--nl-gold)]/45 shadow-2xl nl-page-enter"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setLightboxItem(null)}
              aria-label="Close gallery preview"
              className="absolute top-3 right-3 z-10 w-9 h-9 rounded-full bg-black/55 text-white hover:bg-[var(--nl-gold)] hover:text-[#0E2E21] inline-flex items-center justify-center transition-colors"
            >
              <X className="w-4 h-4" />
            </button>

            <button
              type="button"
              onClick={() => stepLightbox(-1)}
              aria-label="Previous wellness photo"
              className="absolute left-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-black/55 text-white hover:bg-[var(--nl-gold)] hover:text-[#0E2E21] inline-flex items-center justify-center transition-colors"
            >
              <ChevronLeft className="w-5 h-5" />
            </button>
            <button
              type="button"
              onClick={() => stepLightbox(1)}
              aria-label="Next wellness photo"
              className="absolute right-3 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-black/55 text-white hover:bg-[var(--nl-gold)] hover:text-[#0E2E21] inline-flex items-center justify-center transition-colors"
            >
              <ChevronRight className="w-5 h-5" />
            </button>

            <div className="aspect-[16/10] bg-black">
              <SafeImage
                src={lightboxItem.image}
                alt={lightboxItem.alt}
                className="w-full h-full object-cover"
              />
            </div>
            <div className="px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-white">
              <div>
                <h3 className="text-lg font-semibold">{lightboxItem.title}</h3>
                <p className="text-xs text-[#D2DDD3]">{lightboxItem.caption}</p>
              </div>
              <button
                type="button"
                onClick={() => {
                  setLightboxItem(null);
                  onNavigate('shop');
                }}
                className="self-start sm:self-auto px-4 py-2 text-xs font-semibold bg-[var(--nl-gold)] text-[#103B2B] hover:bg-[#D4B66E] nl-btn nl-btn-sheen"
              >
                Shop Wellness Collection
              </button>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
