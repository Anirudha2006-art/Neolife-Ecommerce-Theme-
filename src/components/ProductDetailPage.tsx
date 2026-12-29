import React, { useCallback, useEffect, useMemo, useRef, useState } from 'react';
import {
  AlertCircle,
  ArrowLeft,
  Check,
  CheckCircle2,
  ChevronLeft,
  ChevronRight,
  CreditCard,
  Expand,
  Heart,
  MapPin,
  Minus,
  PackageCheck,
  Pause,
  Play,
  Plus,
  Share2,
  ShieldCheck,
  ShoppingBag,
  Star,
  Truck,
  X,
  Zap,
} from 'lucide-react';
import { AppRoute, Product } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR, ProductCard, SafeImage } from './Shared';
import { Reveal } from './Motion';

interface ProductDetailPageProps {
  store: NeoLifeStore;
  product: Product;
  onNavigate: (route: AppRoute, slug?: string) => void;
}

const SLIDE_INTERVAL_MS = 4000;

export const ProductDetailPage: React.FC<ProductDetailPageProps> = ({ store, product, onNavigate }) => {
  const gallery = useMemo(
    () => (product.gallery.length > 0 ? product.gallery : product.image ? [product.image] : []),
    [product.gallery, product.image]
  );

  const [selectedVariantId, setSelectedVariantId] = useState(product.variants[0].id);
  const [activeIndex, setActiveIndex] = useState(0);
  const [isPlaying, setIsPlaying] = useState(true);
  const [isPausedByHover, setIsPausedByHover] = useState(false);
  const [lightboxOpen, setLightboxOpen] = useState(false);
  const [qty, setQty] = useState(1);
  const [activeTab, setActiveTab] = useState<'ingredients' | 'usage' | 'reviews'>('ingredients');
  const [pincode, setPincode] = useState('');
  const [pinResult, setPinResult] = useState<string | null>(null);
  const touchStartX = useRef<number | null>(null);

  // Reset gallery state whenever navigating to a different product
  useEffect(() => {
    setSelectedVariantId(product.variants[0].id);
    setActiveIndex(0);
    setQty(1);
    setActiveTab('ingredients');
    setPincode('');
    setPinResult(null);
    setLightboxOpen(false);
    setIsPlaying(true);
  }, [product.id, product.variants]);

  const totalSlides = gallery.length;
  const hasMultipleSlides = totalSlides > 1;

  const goToNext = useCallback(() => {
    if (totalSlides <= 1) return;
    setActiveIndex((prev) => (prev + 1) % totalSlides);
  }, [totalSlides]);

  const goToPrev = useCallback(() => {
    if (totalSlides <= 1) return;
    setActiveIndex((prev) => (prev - 1 + totalSlides) % totalSlides);
  }, [totalSlides]);

  // Auto-advance moving product gallery
  useEffect(() => {
    if (!hasMultipleSlides || !isPlaying || isPausedByHover || lightboxOpen) return;
    if (typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return;
    }
    const timer = window.setInterval(goToNext, SLIDE_INTERVAL_MS);
    return () => window.clearInterval(timer);
  }, [hasMultipleSlides, isPlaying, isPausedByHover, lightboxOpen, goToNext]);

  // Keyboard support inside fullscreen lightbox
  useEffect(() => {
    if (!lightboxOpen) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setLightboxOpen(false);
      else if (e.key === 'ArrowRight') goToNext();
      else if (e.key === 'ArrowLeft') goToPrev();
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [lightboxOpen, goToNext, goToPrev]);

  const variant = product.variants.find((v) => v.id === selectedVariantId) ?? product.variants[0];
  const isWishlisted = store.wishlist.includes(product.id);
  const activeBatch = store.batches
    .filter((b) => b.productId === product.id && !b.recalled)
    .sort((a, b) => a.expiryDate.localeCompare(b.expiryDate))[0];

  const relatedProducts = useMemo(() => {
    const others = store.products.filter((p) => p.id !== product.id);
    // Prioritize items with real photos first, then same manufacturer, then same type
    const scored = others.map((p) => {
      let score = 0;
      if (product.manufacturer && p.manufacturer === product.manufacturer) score += 4;
      if (product.medicineType && p.medicineType === product.medicineType) score += 2;
      if (product.dosageForm && p.dosageForm === product.dosageForm) score += 1;
      if (p.image) score += 1;
      return { p, score };
    });
    return scored
      .filter((x) => x.score > 0)
      .sort((a, b) => b.score - a.score)
      .slice(0, 4)
      .map((x) => x.p);
  }, [store.products, product]);

  const checkPincode = (e: React.FormEvent) => {
    e.preventDefault();
    const cleaned = pincode.trim();
    if (!/^[1-9][0-9]{5}$/.test(cleaned)) {
      setPinResult('Please enter a valid 6-digit Indian PIN code.');
      return;
    }
    if (cleaned.startsWith('576') || cleaned.startsWith('575')) {
      setPinResult(`PIN ${cleaned}: Coastal Karnataka zone (estimated 1–2 business days · COD eligible). Live Shiprocket API verification happens at checkout.`);
    } else if (cleaned.startsWith('560')) {
      setPinResult(`PIN ${cleaned}: Bengaluru metro zone (estimated 2–3 business days · COD eligible). Live Shiprocket API verification happens at checkout.`);
    } else {
      setPinResult(`PIN ${cleaned}: Pan-India courier zone (estimated 4–6 business days). Live Shiprocket API verification happens at checkout.`);
    }
  };

  const handleTouchStart = (e: React.TouchEvent) => {
    touchStartX.current = e.touches[0]?.clientX ?? null;
  };

  const handleTouchEnd = (e: React.TouchEvent) => {
    if (touchStartX.current === null || !hasMultipleSlides) return;
    const endX = e.changedTouches[0]?.clientX ?? touchStartX.current;
    const delta = endX - touchStartX.current;
    if (Math.abs(delta) > 40) {
      if (delta < 0) goToNext();
      else goToPrev();
    }
    touchStartX.current = null;
  };

  const specRows = [
    ['Product Name', product.name],
    ['SKU', variant.sku],
    ['Price (INR)', formatINR(variant.price)],
    ['Net Qty', product.netQty || ''],
    ['Weight (kg)', product.weightKg || ''],
    ['Dosage Form', product.dosageForm || ''],
    ['Type', product.medicineType || ''],
    ['Manufacturer Name', product.manufacturer || ''],
    ['Expiry Date', product.expiryDate || ''],
  ].filter(([, val]) => val !== '');

  const currentSlideLabel = totalSlides > 0 ? `${activeIndex + 1} / ${totalSlides}` : '';

  return (
    <div className="nl-container px-3.5 sm:px-5 py-6 sm:py-10 lg:py-12 pb-24 lg:pb-16">
      {/* Breadcrumb + Back */}
      <div className="flex flex-wrap items-center justify-between gap-3 mb-6 sm:mb-8">
        <nav aria-label="Breadcrumb" className="flex flex-wrap items-center gap-1.5 text-xs text-[var(--nl-muted)]">
          <button type="button" onClick={() => onNavigate('home')} className="hover:text-[var(--nl-emerald)] transition-colors">
            Home
          </button>
          <span aria-hidden="true">/</span>
          <button type="button" onClick={() => onNavigate('shop')} className="hover:text-[var(--nl-emerald)] transition-colors">
            Shop
          </button>
          {product.medicineType && (
            <>
              <span aria-hidden="true">/</span>
              <span className="text-[var(--nl-deep)]">{product.medicineType}</span>
            </>
          )}
          <span aria-hidden="true">/</span>
          <span className="font-semibold text-[var(--nl-deep)] truncate max-w-[200px] sm:max-w-xs">{product.name}</span>
        </nav>

        <button
          type="button"
          onClick={() => onNavigate('shop')}
          className="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--nl-forest)] hover:text-[var(--nl-emerald)] transition-colors"
        >
          <ArrowLeft className="w-3.5 h-3.5" />
          <span>Back to Catalog</span>
        </button>
      </div>

      {/* Main Split Showcase: Moving Gallery Left + Luxury Buy Box Right */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-7 lg:gap-12 items-start">
        {/* Moving Product Image Gallery */}
        <div className="lg:col-span-6 space-y-3.5 nl-pdp-gallery-in">
          <div
            className="group relative aspect-square bg-gradient-to-br from-[#F4F0E5] via-[#FAF8F0] to-[#E9E4D5] rounded-2xl overflow-hidden border border-[var(--nl-border)] shadow-[0_18px_45px_rgba(7,59,43,0.1)]"
            onMouseEnter={() => setIsPausedByHover(true)}
            onMouseLeave={() => setIsPausedByHover(false)}
            onTouchStart={handleTouchStart}
            onTouchEnd={handleTouchEnd}
          >
            {/* Crossfading Moving Slides */}
            {totalSlides > 0 ? (
              gallery.map((imgSrc, idx) => {
                const isActive = idx === activeIndex;
                return (
                  <div
                    key={`${imgSrc}-${idx}`}
                    aria-hidden={!isActive}
                    className={`absolute inset-0 transition-all duration-700 ease-out ${
                      isActive ? 'opacity-100 scale-100 z-10' : 'opacity-0 scale-105 z-0 pointer-events-none'
                    }`}
                  >
                    <SafeImage
                      src={imgSrc}
                      alt={`${product.name} view ${idx + 1}`}
                      className={`w-full h-full object-cover ${isActive ? 'nl-pdp-ken-burns' : ''}`}
                    />
                  </div>
                );
              })
            ) : (
              <SafeImage src="" alt={product.name} className="w-full h-full object-cover" />
            )}

            {/* Subtle top badges (only real metadata) */}
            <div className="absolute top-3.5 left-3.5 right-3.5 z-20 flex items-center justify-between gap-2 pointer-events-none">
              <div className="flex flex-wrap items-center gap-2">
                {product.medicineType && (
                  <span className="px-2.5 py-1 rounded-full bg-[var(--nl-deep)]/88 backdrop-blur-sm text-[var(--nl-gold)] text-[11px] font-semibold tracking-wide border border-[var(--nl-gold)]/40">
                    {product.medicineType}
                  </span>
                )}
                {product.netQty && (
                  <span className="px-2.5 py-1 rounded-full bg-white/92 backdrop-blur-sm text-[var(--nl-deep)] text-[11px] font-semibold border border-[var(--nl-border)]">
                    {product.netQty}
                  </span>
                )}
              </div>

              {totalSlides > 0 && (
                <button
                  type="button"
                  onClick={() => setLightboxOpen(true)}
                  aria-label="Open fullscreen image preview"
                  className="pointer-events-auto w-9 h-9 rounded-full bg-white/92 backdrop-blur-sm text-[var(--nl-deep)] border border-[var(--nl-border)] shadow-sm flex items-center justify-center hover:bg-[var(--nl-emerald)] hover:border-[var(--nl-emerald)] hover:text-white transition-all"
                >
                  <Expand className="w-4 h-4" />
                </button>
              )}
            </div>

            {/* Prev / Next Floating Controls */}
            {hasMultipleSlides && (
              <>
                <button
                  type="button"
                  onClick={goToPrev}
                  aria-label="Previous product image"
                  className="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm text-[var(--nl-deep)] border border-[var(--nl-border)] shadow-md flex items-center justify-center hover:bg-[var(--nl-emerald)] hover:border-[var(--nl-emerald)] hover:text-white active:scale-95 transition-all sm:opacity-85 sm:group-hover:opacity-100"
                >
                  <ChevronLeft className="w-5 h-5" />
                </button>
                <button
                  type="button"
                  onClick={goToNext}
                  aria-label="Next product image"
                  className="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-white/90 backdrop-blur-sm text-[var(--nl-deep)] border border-[var(--nl-border)] shadow-md flex items-center justify-center hover:bg-[var(--nl-emerald)] hover:border-[var(--nl-emerald)] hover:text-white active:scale-95 transition-all sm:opacity-85 sm:group-hover:opacity-100"
                >
                  <ChevronRight className="w-5 h-5" />
                </button>
              </>
            )}

            {/* Bottom Controls Bar: Slide Counter + Dots + Autoplay Toggle */}
            {hasMultipleSlides && (
              <div className="absolute bottom-3.5 left-3.5 right-3.5 z-20 flex items-center justify-between gap-3">
                <div className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[var(--nl-deep)]/80 backdrop-blur-sm text-white text-[11px] font-semibold tabular-nums">
                  <span>{currentSlideLabel}</span>
                </div>

                <div className="flex items-center gap-1.5 px-2.5 py-1.5 rounded-full bg-white/85 backdrop-blur-sm border border-[var(--nl-border)]/70">
                  {gallery.map((_, idx) => (
                    <button
                      key={`dot-${idx}`}
                      type="button"
                      onClick={() => setActiveIndex(idx)}
                      aria-label={`View image ${idx + 1}`}
                      className={`h-2 rounded-full transition-all duration-300 ${
                        idx === activeIndex
                          ? 'w-6 bg-[var(--nl-forest)]'
                          : 'w-2 bg-[var(--nl-forest)]/30 hover:bg-[var(--nl-forest)]/60'
                      }`}
                    />
                  ))}
                </div>

                <button
                  type="button"
                  onClick={() => setIsPlaying((p) => !p)}
                  aria-label={isPlaying ? 'Pause slideshow' : 'Play slideshow'}
                  className="inline-flex items-center justify-center w-8 h-8 rounded-full bg-[var(--nl-deep)]/85 backdrop-blur-sm text-[var(--nl-gold)] border border-[var(--nl-gold)]/40 hover:bg-[var(--nl-emerald)] hover:text-white transition-all"
                >
                  {isPlaying && !isPausedByHover ? <Pause className="w-3.5 h-3.5" /> : <Play className="w-3.5 h-3.5 ml-0.5" />}
                </button>
              </div>
            )}

            {/* Slim Auto-Advance Progress Line */}
            {hasMultipleSlides && isPlaying && !isPausedByHover && !lightboxOpen && (
              <div className="absolute bottom-0 left-0 right-0 h-1 bg-black/15 z-20 overflow-hidden">
                <div
                  key={`progress-${activeIndex}`}
                  className="h-full bg-gradient-to-r from-[var(--nl-emerald)] via-[var(--nl-jade)] to-[var(--nl-gold)] nl-pdp-progress"
                  style={{ animationDuration: `${SLIDE_INTERVAL_MS}ms` }}
                />
              </div>
            )}
          </div>

          {/* Clickable Thumbnail Strip */}
          {hasMultipleSlides && (
            <div className="grid grid-cols-4 gap-2.5 sm:gap-3">
              {gallery.map((img, i) => {
                const isActive = i === activeIndex;
                return (
                  <button
                    key={`thumb-${img}-${i}`}
                    type="button"
                    onClick={() => setActiveIndex(i)}
                    aria-label={`Select view ${i + 1}`}
                    className={`relative aspect-square rounded-xl overflow-hidden border-2 transition-all duration-300 ${
                      isActive
                        ? 'border-[var(--nl-emerald)] shadow-[0_6px_18px_rgba(15,106,72,0.25)] -translate-y-0.5'
                        : 'border-[var(--nl-border)] opacity-70 hover:opacity-100 hover:border-[var(--nl-gold)]'
                    }`}
                  >
                    <SafeImage src={img} alt={`${product.name} thumbnail ${i + 1}`} className="w-full h-full object-cover" />
                  </button>
                );
              })}
            </div>
          )}
        </div>

        {/* Luxury Purchase Module Right */}
        <div className="lg:col-span-6 bg-white border border-[var(--nl-border)] rounded-2xl p-5 sm:p-7 lg:p-8 shadow-[0_14px_40px_rgba(7,59,43,0.06)] space-y-5 nl-pdp-box-in">
          {/* Category, Manufacturer & SKU Header */}
          <div className="space-y-2">
            <div className="flex flex-wrap items-center gap-2 text-xs text-[var(--nl-muted)]">
              <span className="font-semibold text-[var(--nl-emerald)]">{product.categoryLabel}</span>
              <span aria-hidden="true">·</span>
              <span className="font-mono text-[var(--nl-deep)]">SKU {variant.sku}</span>
              {product.manufacturer && (
                <>
                  <span aria-hidden="true">·</span>
                  <span>By <strong className="text-[var(--nl-deep)] font-semibold">{product.manufacturer}</strong></span>
                </>
              )}
              {product.requiresPrescription && (
                <>
                  <span aria-hidden="true">·</span>
                  <span className="font-semibold text-[#8C5B19]">Prescription Required</span>
                </>
              )}
            </div>

            <h1 className="font-heading text-2xl sm:text-3xl lg:text-[2.15rem] font-semibold text-[var(--nl-deep)] leading-tight">
              {store.language === 'kn' ? product.nameKn : product.name}
            </h1>

            {product.subtitle && (
              <p className="text-sm text-[var(--nl-muted)] leading-relaxed">{product.subtitle}</p>
            )}
          </div>

          {/* Price Strip */}
          <div className="flex flex-wrap items-baseline justify-between gap-3 py-4 border-y border-[var(--nl-border)] bg-[var(--nl-ivory)]/55 -mx-5 sm:-mx-7 lg:-mx-8 px-5 sm:px-7 lg:px-8">
            <div className="flex items-baseline gap-3">
              <span className="text-3xl font-bold text-[var(--nl-deep)] tabular-nums">{formatINR(variant.price)}</span>
              {variant.mrp > variant.price && (
                <span className="text-sm text-[var(--nl-muted)] line-through tabular-nums">{formatINR(variant.mrp)}</span>
              )}
            </div>
            <div className="flex flex-col sm:items-end text-xs">
              <span className="font-semibold text-[#1F6B45]">
                {product.isCsvCatalog || variant.stock > 0 ? 'In stock · Ready to dispatch' : 'Out of stock'}
              </span>
              <span className="text-[var(--nl-muted)]">Inclusive of applicable taxes</span>
            </div>
          </div>

          {/* Variant / Pack Size */}
          <div className="space-y-2.5">
            <div className="text-xs font-semibold uppercase tracking-wider text-[var(--nl-muted)]">Pack Size</div>
            <div className="flex flex-wrap gap-2.5">
              {product.variants.map((v) => (
                <button
                  key={v.id}
                  type="button"
                  onClick={() => setSelectedVariantId(v.id)}
                  className={`px-4 py-2 text-sm font-semibold rounded-lg border transition-all ${
                    v.id === variant.id
                      ? 'bg-[var(--nl-forest)] text-white border-[var(--nl-forest)] shadow-sm'
                      : 'bg-[var(--nl-ivory)] text-[var(--nl-text)] border-[var(--nl-border)] hover:border-[var(--nl-emerald)] hover:bg-[var(--nl-leaf-wash)]'
                  }`}
                >
                  {v.label}
                </button>
              ))}
            </div>
          </div>

          {product.requiresPrescription && (
            <div className="p-4 bg-[#FBF6E9] border border-[#E5D2A2] rounded-lg text-xs text-[#6B4A14] leading-relaxed">
              This classical preparation is dispensed under NeoLife Medicine Compliance review. You will be prompted to upload a valid practitioner prescription during checkout before fulfillment can proceed.
            </div>
          )}

          {/* Quantity & Primary Purchase Actions (Add to Cart + Buy Now) */}
          <div className="space-y-3 pt-1">
            <div className="grid grid-cols-[120px_1fr_48px] sm:grid-cols-[124px_minmax(140px,1fr)_minmax(150px,1fr)_48px] gap-2.5 items-stretch">
              <div className="h-[50px] grid grid-cols-[36px_1fr_36px] items-stretch border-[1.5px] border-[#D3C9B2] rounded-xl bg-gradient-to-b from-white to-[#F7F4EC] shadow-[inset_0_1px_2px_rgba(7,59,43,0.05)] focus-within:border-[#0C5138] focus-within:ring-2 focus-within:ring-[#0C5138]/15 overflow-hidden transition-all">
                <button
                  type="button"
                  onClick={() => setQty((q) => Math.max(1, q - 1))}
                  aria-label="Decrease quantity"
                  className="flex items-center justify-center border-r border-[#073B2B]/10 text-[#073B2B] hover:bg-[#0C5138]/10 active:bg-[#0C5138]/15 transition-colors"
                >
                  <Minus className="w-4 h-4" />
                </button>
                <span className="flex items-center justify-center text-[15px] font-bold tabular-nums text-[#073B2B]">{qty}</span>
                <button
                  type="button"
                  onClick={() =>
                    setQty((q) => (product.isCsvCatalog ? q + 1 : Math.min(Math.max(1, variant.stock), q + 1)))
                  }
                  aria-label="Increase quantity"
                  className="flex items-center justify-center border-l border-[#073B2B]/10 text-[#073B2B] hover:bg-[#0C5138]/10 active:bg-[#0C5138]/15 transition-colors"
                >
                  <Plus className="w-4 h-4" />
                </button>
              </div>

              <button
                type="button"
                onClick={() => store.addToCart(product.id, variant.id, qty)}
                className="h-[50px] px-4 inline-flex items-center justify-center gap-2 text-sm font-bold text-white bg-gradient-to-br from-[#05291E] via-[#0C5138] to-[#11704C] border border-[#C6A45B]/50 rounded-xl shadow-[0_8px_20px_rgba(7,59,43,0.24),inset_0_1px_0_rgba(255,255,255,0.16)] hover:brightness-105 active:scale-[0.985] nl-btn-sheen transition-all whitespace-nowrap"
              >
                <ShoppingBag className="w-4 h-4 shrink-0" />
                <span>Add to Cart</span>
              </button>

              <button
                type="button"
                onClick={() => store.toggleWishlist(product.id)}
                aria-label="Save to wishlist"
                className="h-[50px] w-12 sm:order-4 border-[1.5px] border-[#D3C9B2] bg-white rounded-xl flex items-center justify-center hover:bg-[var(--nl-leaf-wash)] hover:border-[var(--nl-emerald)] transition-all shadow-sm"
              >
                <Heart className={`w-4 h-4 ${isWishlisted ? 'fill-[var(--nl-forest)] text-[var(--nl-forest)]' : 'text-[var(--nl-deep)]'}`} />
              </button>

              <button
                type="button"
                onClick={() => {
                  store.addToCart(product.id, variant.id, qty);
                  onNavigate('checkout');
                }}
                className="col-span-3 sm:col-span-1 sm:order-3 h-[50px] px-5 inline-flex items-center justify-center gap-2 text-sm font-bold text-[#05291E] bg-gradient-to-br from-[#C4A052] via-[#E7CE8A] to-[#BA9340] border border-[#9A772C]/65 rounded-xl shadow-[0_6px_18px_rgba(196,160,82,0.32),inset_0_1px_0_rgba(255,255,255,0.58)] hover:brightness-105 active:scale-[0.985] nl-btn-sheen transition-all whitespace-nowrap"
              >
                <Zap className="w-4 h-4 shrink-0" />
                <span>Buy Now · {formatINR(variant.price * qty)}</span>
              </button>
            </div>

            {/* Live ₹999 Free Pan-India Shipping Qualifier & Share Action */}
            {(() => {
              const goal = 999;
              const combined = Math.max(variant.price * qty, store.cartSubtotal);
              const pct = Math.min(100, Math.round((combined / goal) * 100));
              const remaining = Math.max(0, goal - combined);
              const unlocked = remaining <= 0;
              return (
                <div
                  className={`rounded-xl border px-3.5 py-2.5 flex flex-wrap items-center justify-between gap-3 ${
                    unlocked
                      ? 'border-[#2E8B57]/45 bg-gradient-to-r from-[#EAF5EE] to-[#FBF8EF]'
                      : 'border-[var(--nl-gold)]/45 bg-gradient-to-r from-[#FBF8EF] to-[#F2F7F3]'
                  }`}
                >
                  <div className="flex-1 min-w-[180px] space-y-1.5">
                    <div className="flex items-center justify-between gap-2 text-xs font-semibold text-[var(--nl-deep)]">
                      <span>
                        {unlocked
                          ? 'Qualifies for Free Pan-India Shipping!'
                          : `Add ${formatINR(remaining)} more for Free Shipping`}
                      </span>
                      <span className="tabular-nums text-[var(--nl-emerald)]">{pct}%</span>
                    </div>
                    <div className="h-1.5 w-full rounded-full bg-[var(--nl-deep)]/12 overflow-hidden">
                      <div
                        className="h-full rounded-full bg-gradient-to-r from-[var(--nl-forest)] via-[var(--nl-emerald)] to-[var(--nl-gold)] transition-all duration-500"
                        style={{ width: `${pct}%` }}
                      />
                    </div>
                  </div>

                  <button
                    type="button"
                    onClick={() => {
                      const shareUrl = window.location.href;
                      if (navigator.share) {
                        navigator.share({ title: product.name, url: shareUrl }).catch(() => {});
                      } else if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard
                          .writeText(shareUrl)
                          .then(() => store.showToast('Product link copied'))
                          .catch(() => store.showToast('Share ready'));
                      } else {
                        store.showToast('Share ready');
                      }
                    }}
                    className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[var(--nl-border)] bg-white text-xs font-semibold text-[var(--nl-deep)] hover:border-[var(--nl-gold)] hover:bg-[var(--nl-leaf-wash)] transition-colors whitespace-nowrap"
                  >
                    <Share2 className="w-3.5 h-3.5 text-[var(--nl-emerald)]" />
                    <span>Share</span>
                  </button>
                </div>
              );
            })()}
          </div>

          {/* 4 Factual Highlight / Assurance Tiles */}
          <div className="grid grid-cols-2 gap-2.5 pt-2">
            <div className="nl-green-card rounded-xl border border-[var(--nl-border)] bg-[var(--nl-ivory)]/70 p-3 flex items-start gap-2.5">
              <ShieldCheck className="w-4 h-4 text-[var(--nl-emerald)] shrink-0 mt-0.5" />
              <div className="text-xs leading-snug">
                <div className="font-semibold text-[var(--nl-deep)]">
                  {product.manufacturer || 'Authentic Source'}
                </div>
                <div className="text-[var(--nl-muted)]">Verified catalog listing</div>
              </div>
            </div>
            <div className="nl-green-card rounded-xl border border-[var(--nl-border)] bg-[var(--nl-ivory)]/70 p-3 flex items-start gap-2.5">
              <PackageCheck className="w-4 h-4 text-[var(--nl-emerald)] shrink-0 mt-0.5" />
              <div className="text-xs leading-snug">
                <div className="font-semibold text-[var(--nl-deep)]">
                  {product.netQty || product.dosageForm || 'Sealed Pack'}
                </div>
                <div className="text-[var(--nl-muted)]">
                  {product.expiryDate ? `Exp ${product.expiryDate}` : 'Protective packaging'}
                </div>
              </div>
            </div>
            <div className="nl-green-card rounded-xl border border-[var(--nl-border)] bg-[var(--nl-ivory)]/70 p-3 flex items-start gap-2.5">
              <Truck className="w-4 h-4 text-[var(--nl-emerald)] shrink-0 mt-0.5" />
              <div className="text-xs leading-snug">
                <div className="font-semibold text-[var(--nl-deep)]">Pan-India Delivery</div>
                <div className="text-[var(--nl-muted)]">Free shipping above ₹999</div>
              </div>
            </div>
            <div className="nl-green-card rounded-xl border border-[var(--nl-border)] bg-[var(--nl-ivory)]/70 p-3 flex items-start gap-2.5">
              <CreditCard className="w-4 h-4 text-[var(--nl-emerald)] shrink-0 mt-0.5" />
              <div className="text-xs leading-snug">
                <div className="font-semibold text-[var(--nl-deep)]">Secure Checkout</div>
                <div className="text-[var(--nl-muted)]">UPI, Cards & COD</div>
              </div>
            </div>
          </div>

          {/* Active Batch Info if available */}
          {(activeBatch?.batchCode || product.defaultBatchCode) && (
            <div className="pt-3 border-t border-[var(--nl-border)] flex flex-wrap gap-5 text-xs">
              <div>
                <div className="text-[var(--nl-muted)]">Active Batch</div>
                <div className="font-semibold text-[var(--nl-deep)] font-mono mt-0.5">
                  {activeBatch?.batchCode ?? product.defaultBatchCode}
                </div>
              </div>
              {(activeBatch?.expiryDate || product.expiryDate) && (
                <div>
                  <div className="text-[var(--nl-muted)]">Expiry Date</div>
                  <div className="font-semibold text-[var(--nl-deep)] mt-0.5 tabular-nums">
                    {activeBatch?.expiryDate ?? product.expiryDate}
                  </div>
                </div>
              )}
            </div>
          )}

          {/* Luxury PIN Code Serviceability Card */}
          <form
            onSubmit={checkPincode}
            className="relative overflow-hidden rounded-2xl border border-[#C6A45B]/55 bg-gradient-to-br from-white via-[#FCFBF7] to-[#F7F3E7] p-4 shadow-[0_12px_28px_rgba(7,59,43,0.08)]"
          >
            <div className="absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-[#063325] via-[#0F6A48] to-[#C6A45B]" />
            <div className="flex items-center gap-2.5 mb-3">
              <div className="w-9 h-9 rounded-xl bg-gradient-to-br from-[#063325] to-[#0F6A48] text-[#E2C785] flex items-center justify-center shrink-0 shadow-[0_5px_12px_rgba(7,59,43,0.22)]">
                <MapPin className="w-4 h-4" />
              </div>
              <div className="min-w-0 flex-1">
                <label htmlFor="pin-check" className="block font-serif text-[17px] font-bold leading-tight text-[#073B2B] cursor-pointer">
                  Check Delivery Availability
                </label>
                <p className="text-[11px] text-[#5C6B61] leading-snug">Verify ETA &amp; COD for your PIN code</p>
              </div>
              <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#0F6A48]/10 border border-[#0F6A48]/25 text-[10px] font-bold uppercase tracking-wider text-[#0C5138] shrink-0">
                <span className="w-1.5 h-1.5 rounded-full bg-[#0F6A48] animate-pulse" />
                Live
              </span>
            </div>

            <div className="flex items-stretch gap-2">
              <div className="relative flex-1 min-w-0">
                <input
                  id="pin-check"
                  type="text"
                  inputMode="numeric"
                  maxLength={6}
                  value={pincode}
                  onChange={(e) => setPincode(e.target.value.replace(/\D/g, ''))}
                  placeholder="Enter 6-digit PIN"
                  className="w-full h-[46px] pl-3.5 pr-9 text-sm font-semibold tracking-wider bg-white border-[1.5px] border-[#D4CCB6] rounded-xl tabular-nums text-[#073B2B] placeholder:tracking-normal placeholder:font-normal placeholder:text-[#848577] shadow-[inset_0_1px_2px_rgba(7,59,43,0.05)] focus:outline-none focus:border-[#0C5138] focus:ring-2 focus:ring-[#0C5138]/15 transition-all"
                />
                {pincode && (
                  <button
                    type="button"
                    aria-label="Clear PIN code"
                    onClick={() => {
                      setPincode('');
                      setPinResult(null);
                    }}
                    className="absolute right-2 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-[#073B2B]/10 text-[#073B2B] hover:bg-[#073B2B]/20 flex items-center justify-center transition-colors"
                  >
                    <X className="w-3.5 h-3.5" />
                  </button>
                )}
              </div>
              <button
                type="submit"
                className="h-[46px] px-4 sm:px-5 rounded-xl text-xs sm:text-[13px] font-bold tracking-wide text-white bg-gradient-to-br from-[#063325] via-[#0C5138] to-[#0F6A48] border border-[#C6A45B]/45 shadow-[0_6px_16px_rgba(7,59,43,0.22),inset_0_1px_0_rgba(255,255,255,0.14)] hover:brightness-105 active:scale-[0.985] transition-all whitespace-nowrap shrink-0 nl-btn-sheen"
              >
                Check Pincode
              </button>
            </div>

            {pinResult && (
              <div
                className={`mt-2.5 flex items-start gap-2 rounded-xl border px-3.5 py-2.5 text-xs leading-relaxed ${
                  pinResult.startsWith('Please enter')
                    ? 'bg-[#FDF4EC] border-[#C97B3A]/40 text-[#7A3B12]'
                    : 'bg-[#EAF4EE] border-[#2E8B57]/35 text-[#073B2B]'
                }`}
              >
                {pinResult.startsWith('Please enter') ? (
                  <AlertCircle className="w-4 h-4 shrink-0 mt-0.5 text-[#B45309]" />
                ) : (
                  <CheckCircle2 className="w-4 h-4 shrink-0 mt-0.5 text-[#0F6A48]" />
                )}
                <span>{pinResult}</span>
              </div>
            )}

            <div className="mt-2.5 flex items-center gap-1.5 text-[11px] text-[#5C6B61]">
              <Truck className="w-3.5 h-3.5 text-[#0C5138] shrink-0" />
              <span>Pan-India Shipping · Free delivery on orders above ₹999</span>
            </div>
          </form>
        </div>
      </div>

      {/* Tabbed Specifications & Details Panel */}
      <Reveal direction="up" className="mt-12 sm:mt-14">
        <div className="bg-white border border-[var(--nl-border)] rounded-2xl p-5 sm:p-8 shadow-sm">
          <div className="flex items-center gap-6 border-b border-[var(--nl-border)] mb-6 overflow-x-auto">
            {(
              [
                ['ingredients', product.isCsvCatalog ? 'Product Specifications' : 'Key Ingredients'],
                ['usage', 'Usage & Storage'],
                ['reviews', `Customer Reviews (${product.reviews.length})`],
              ] as const
            ).map(([id, label]) => (
              <button
                key={id}
                type="button"
                onClick={() => setActiveTab(id)}
                className={`pb-3 text-sm font-semibold border-b-2 transition-colors whitespace-nowrap ${
                  activeTab === id
                    ? 'border-[var(--nl-emerald)] text-[var(--nl-deep)]'
                    : 'border-transparent text-[var(--nl-muted)] hover:text-[var(--nl-emerald)]'
                }`}
              >
                {label}
              </button>
            ))}
          </div>

          {activeTab === 'ingredients' &&
            (product.isCsvCatalog ? (
              <div className="overflow-x-auto">
                <table className="w-full max-w-2xl text-sm border border-[var(--nl-border)] rounded-lg overflow-hidden">
                  <tbody>
                    {specRows.map(([label, val]) => (
                      <tr key={label} className="border-b border-[var(--nl-border)] last:border-b-0">
                        <th className="text-left py-3 px-4 bg-[var(--nl-ivory)] font-semibold text-[var(--nl-deep)] w-44 sm:w-52">
                          {label}
                        </th>
                        <td className="py-3 px-4 text-[var(--nl-text)]">{val}</td>
                      </tr>
                    ))}
                  </tbody>
                </table>
              </div>
            ) : (
              <ul className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-sm text-[var(--nl-text)]">
                {product.keyIngredients.map((ing) => (
                  <li key={ing} className="flex items-center gap-2">
                    <Check className="w-4 h-4 text-[var(--nl-herbal)] shrink-0" />
                    <span>{ing}</span>
                  </li>
                ))}
              </ul>
            ))}

          {activeTab === 'usage' && (
            <div className="grid grid-cols-1 md:grid-cols-2 gap-8 text-sm text-[var(--nl-text)] leading-relaxed">
              <div>
                <h3 className="font-heading font-semibold text-[var(--nl-deep)] mb-2">Usage Directions</h3>
                <p className="text-[var(--nl-muted)]">
                  {product.usageGuide ||
                    'Refer to the physical product label or consult a qualified Ayurvedic practitioner for individualized directions.'}
                </p>
              </div>
              <div>
                <h3 className="font-heading font-semibold text-[var(--nl-deep)] mb-2">Storage Instructions</h3>
                <p className="text-[var(--nl-muted)]">
                  {product.storageNote ||
                    'Store in a cool, dry place away from direct sunlight and moisture. Keep tightly closed and out of reach of children.'}
                </p>
              </div>
            </div>
          )}

          {activeTab === 'reviews' && (
            <div className="space-y-4">
              {product.reviews.length === 0 ? (
                <p className="text-sm text-[var(--nl-muted)]">
                  No verified customer reviews yet for this product. Visit the homepage Reviews section to share your experience.
                </p>
              ) : (
                product.reviews.map((rev) => (
                  <div key={rev.id} className="pb-4 border-b border-[var(--nl-border)] last:border-b-0 space-y-1.5">
                    <div className="flex items-center justify-between gap-2 text-xs text-[var(--nl-muted)]">
                      <span className="font-semibold text-[var(--nl-deep)]">
                        {rev.author} · {rev.city}
                      </span>
                      <span>{rev.date}</span>
                    </div>
                    <div className="flex items-center gap-0.5 text-[#C5A45B]">
                      {Array.from({ length: rev.rating }).map((_, i) => (
                        <Star key={i} className="w-3.5 h-3.5 fill-current" />
                      ))}
                    </div>
                    <p className="text-sm text-[var(--nl-text)] leading-relaxed">{rev.comment}</p>
                  </div>
                ))
              )}
            </div>
          )}
        </div>
      </Reveal>

      {/* Related Products Showcase */}
      {relatedProducts.length > 0 && (
        <section className="mt-14 sm:mt-16">
          <Reveal direction="left">
            <div className="flex items-end justify-between gap-4 mb-6">
              <div>
                <div className="text-xs font-semibold uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
                  You May Also Like
                </div>
                <h2 className="font-heading text-2xl sm:text-3xl font-semibold text-[var(--nl-deep)]">
                  Related Formulations
                </h2>
              </div>
              <button
                type="button"
                onClick={() => onNavigate('shop')}
                className="px-4 py-2 text-xs font-semibold text-[var(--nl-deep)] bg-white border border-[var(--nl-border)] rounded-lg nl-green-outline-btn whitespace-nowrap"
              >
                View All
              </button>
            </div>
          </Reveal>

          <div className="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            {relatedProducts.map((rel, idx) => (
              <Reveal key={rel.id} direction={idx % 2 === 0 ? 'left' : 'right'} delay={idx * 70}>
                <ProductCard
                  product={rel}
                  language={store.language}
                  isWishlisted={store.wishlist.includes(rel.id)}
                  onSelect={(slug) => onNavigate('product', slug)}
                  onAddToCart={store.addToCart}
                  onBuyNow={(pid, vid) => {
                    store.addToCart(pid, vid, 1);
                    onNavigate('checkout');
                  }}
                  onToggleWishlist={store.toggleWishlist}
                />
              </Reveal>
            ))}
          </div>
        </section>
      )}

      {/* Sticky Mobile Add to Cart + Buy Now Bar */}
      <div className="lg:hidden fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-[var(--nl-border-strong)] shadow-[0_-10px_28px_rgba(7,59,43,0.14)] px-3 py-2.5 flex items-center justify-between gap-2.5">
        <div className="flex items-center gap-2 min-w-0">
          {gallery[activeIndex] && (
            <div className="w-9 h-9 rounded-lg overflow-hidden border border-[var(--nl-border)] shrink-0">
              <SafeImage src={gallery[activeIndex]} alt={product.name} className="w-full h-full object-cover" />
            </div>
          )}
          <div className="min-w-0">
            <div className="text-[11px] font-semibold text-[var(--nl-deep)] truncate max-w-[110px]">{product.name}</div>
            <div className="text-xs font-bold text-[var(--nl-forest)] tabular-nums">{formatINR(variant.price * qty)}</div>
          </div>
        </div>
        <div className="flex items-center gap-1.5 shrink-0">
          <button
            type="button"
            onClick={() => store.addToCart(product.id, variant.id, qty)}
            className="px-3 py-2 rounded-lg bg-[var(--nl-forest)] text-white text-[11px] font-semibold nl-green-btn whitespace-nowrap"
          >
            Add to Cart
          </button>
          <button
            type="button"
            onClick={() => {
              store.addToCart(product.id, variant.id, qty);
              onNavigate('checkout');
            }}
            className="px-3 py-2 rounded-lg bg-[var(--nl-gold)] text-[#073B2B] text-[11px] font-semibold border border-[#B08D42]/60 whitespace-nowrap"
          >
            Buy Now
          </button>
        </div>
      </div>

      {/* Fullscreen Lightbox Zoom Modal */}
      {lightboxOpen && totalSlides > 0 && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/88 backdrop-blur-sm"
          onClick={() => setLightboxOpen(false)}
          role="dialog"
          aria-modal="true"
          aria-label={`${product.name} image gallery`}
        >
          <div
            className="relative max-w-3xl w-full bg-[var(--nl-deep)] rounded-2xl overflow-hidden border border-[var(--nl-gold)]/45 shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setLightboxOpen(false)}
              aria-label="Close image preview"
              className="absolute top-3 right-3 z-20 w-9 h-9 rounded-full bg-black/60 text-white hover:bg-[var(--nl-gold)] hover:text-[#073B2B] flex items-center justify-center transition-colors"
            >
              <X className="w-4 h-4" />
            </button>

            {hasMultipleSlides && (
              <>
                <button
                  type="button"
                  onClick={goToPrev}
                  aria-label="Previous image"
                  className="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/60 text-white hover:bg-[var(--nl-gold)] hover:text-[#073B2B] flex items-center justify-center transition-colors"
                >
                  <ChevronLeft className="w-5 h-5" />
                </button>
                <button
                  type="button"
                  onClick={goToNext}
                  aria-label="Next image"
                  className="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-10 h-10 rounded-full bg-black/60 text-white hover:bg-[var(--nl-gold)] hover:text-[#073B2B] flex items-center justify-center transition-colors"
                >
                  <ChevronRight className="w-5 h-5" />
                </button>
              </>
            )}

            <div className="aspect-square bg-[#10251C]">
              <SafeImage
                src={gallery[activeIndex]}
                alt={`${product.name} enlarged view ${activeIndex + 1}`}
                className="w-full h-full object-contain"
              />
            </div>

            <div className="px-5 py-3.5 flex items-center justify-between text-xs text-[#DCE4DC]">
              <span className="font-semibold text-white truncate pr-4">{product.name}</span>
              <span className="tabular-nums shrink-0">{currentSlideLabel}</span>
            </div>
          </div>
        </div>
      )}
    </div>
  );
};
