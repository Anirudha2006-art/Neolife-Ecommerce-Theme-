import React, { useState } from 'react';
import { Heart, Leaf, ShoppingBag, Star, Zap } from 'lucide-react';
import { Language, Product } from '../types';

export const NEOLIVES_LOGO_URL =
  '/assets/aistudio/657431433_18070441388337092_8197874021428390373_n_a896268c.jpg';

export function formatINR(amount: number): string {
  const hasDecimals = Math.abs(amount - Math.round(amount)) > 0.001;
  return new Intl.NumberFormat('en-IN', {
    style: 'currency',
    currency: 'INR',
    minimumFractionDigits: hasDecimals ? 2 : 0,
    maximumFractionDigits: hasDecimals ? 2 : 0,
  }).format(amount);
}

interface SafeImageProps {
  src: string;
  alt: string;
  className?: string;
}

export const SafeImage: React.FC<SafeImageProps> = ({ src, alt, className = '' }) => {
  const [failed, setFailed] = useState(false);

  if (!src || failed) {
    return (
      <div
        className={`flex flex-col items-center justify-center bg-gradient-to-br from-[#F3EFE2] to-[#E6E2D3] text-[var(--nl-forest)] p-3 sm:p-5 text-center ${className}`}
        role="img"
        aria-label={alt}
      >
        <Leaf className="w-7 h-7 sm:w-8 sm:h-8 opacity-65 mb-1.5 shrink-0" strokeWidth={1.5} />
        <span className="text-[11px] sm:text-xs font-medium text-[var(--nl-muted)] max-w-[160px] leading-snug line-clamp-2">{alt}</span>
      </div>
    );
  }

  return (
    <img
      key={src}
      src={src}
      alt={alt}
      referrerPolicy="no-referrer"
      onError={() => setFailed(true)}
      className={className}
      loading="lazy"
    />
  );
};

interface ProductCardProps {
  product: Product;
  language: Language;
  isWishlisted: boolean;
  onSelect: (slug: string) => void;
  onAddToCart: (productId: string, variantId: string) => void;
  onBuyNow?: (productId: string, variantId: string) => void;
  onToggleWishlist: (productId: string) => void;
  onQuickView?: (product: Product) => void;
}

export const ProductCard: React.FC<ProductCardProps> = ({
  product,
  language,
  isWishlisted,
  onSelect,
  onAddToCart,
  onBuyNow,
  onToggleWishlist,
  onQuickView,
}) => {
  const baseVariant = product.variants[0];
  const discountPct =
    baseVariant.mrp > baseVariant.price
      ? Math.round(((baseVariant.mrp - baseVariant.price) / baseVariant.mrp) * 100)
      : 0;
  const avgRating =
    product.reviews.length > 0
      ? product.reviews.reduce((s, r) => s + r.rating, 0) / product.reviews.length
      : 0;
  const stockCount = baseVariant.stock;
  const isOut = stockCount <= 0;
  const isLow = !product.isCsvCatalog && stockCount > 0 && stockCount <= 5;
  const hoverImage =
    product.gallery && product.gallery.length > 1 && product.gallery[1] !== product.image
      ? product.gallery[1]
      : '';

  return (
    <article className="group nl-green-card relative flex flex-col h-full bg-white border border-[var(--nl-border)] rounded-lg overflow-hidden">
      {/* Consistent square image frame with optional studio angle crossfade on hover */}
      <div
        className="nl-shine-media nl-protected-media nl-media-watermark relative aspect-square bg-[#F4F1E8] overflow-hidden cursor-pointer border-b border-[var(--nl-forest)]/8"
        onClick={() => onSelect(product.slug)}
        onContextMenu={(e) => e.preventDefault()}
        onDragStart={(e) => e.preventDefault()}
      >
        <SafeImage
          src={product.image}
          alt={product.name}
          className={`w-full h-full object-cover transition-all duration-500 ${
            hoverImage ? 'group-hover:opacity-0 group-hover:scale-[1.03]' : 'group-hover:scale-[1.04]'
          }`}
        />

        {hoverImage && (
          <SafeImage
            src={hoverImage}
            alt=""
            className="absolute inset-0 w-full h-full object-cover opacity-0 scale-[1.03] transition-all duration-500 group-hover:opacity-100 group-hover:scale-100"
          />
        )}

        {/* Sale Percentage (subtle dark-emerald tag only when actually discounted) */}
        {discountPct > 0 && (
          <span className="absolute top-3 left-3 z-10 px-2.5 py-1 rounded bg-[var(--nl-deep)] text-[var(--nl-gold)] border border-[var(--nl-gold)]/50 text-[11px] font-semibold tracking-wide tabular-nums">
            -{discountPct}%
          </span>
        )}

        {/* Wishlist Overlay Button */}
        <button
          type="button"
          onClick={(e) => {
            e.stopPropagation();
            onToggleWishlist(product.id);
          }}
          aria-label={isWishlisted ? `Remove ${product.name} from wishlist` : `Save ${product.name} to wishlist`}
          className="absolute top-2.5 right-2.5 sm:top-3 sm:right-3 z-10 w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white/95 text-[var(--nl-deep)] flex items-center justify-center border border-[var(--nl-forest)]/15 shadow-sm hover:bg-[var(--nl-emerald)] hover:border-[var(--nl-leaf-border)] hover:text-white active:bg-[var(--nl-jade)] active:scale-95 transition-all"
        >
          <Heart className={`w-3.5 h-3.5 sm:w-4 sm:h-4 ${isWishlisted ? 'fill-current text-[var(--nl-forest)] group-hover:text-white' : ''}`} />
        </button>

        {onQuickView && (
          <button
            type="button"
            onClick={(e) => {
              e.stopPropagation();
              onQuickView(product);
            }}
            className="opacity-0 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 focus:opacity-100 transition-all duration-200 absolute bottom-3 left-3 right-3 z-10 py-2 text-xs font-semibold tracking-wide text-[var(--nl-deep)] bg-white/96 border border-[var(--nl-border)] nl-btn hover:bg-[var(--nl-emerald)] hover:border-[var(--nl-leaf-border)] hover:text-white active:bg-[var(--nl-jade)] shadow-sm whitespace-nowrap"
          >
            Quick View
          </button>
        )}
      </div>

      {/* Details & Full-Width Add to Cart */}
      <div className="flex flex-col flex-1 p-3.5 sm:p-5 gap-1.5">
        <div className="flex items-center justify-between gap-2 text-[11px] text-[var(--nl-muted)]">
          <span className="truncate tracking-wide">
            {product.categoryLabel}
            {product.manufacturer ? ` · ${product.manufacturer}` : ''}
          </span>
          {product.requiresPrescription && (
            <span className="shrink-0 font-semibold text-[#8C5B19]">Rx</span>
          )}
        </div>

        <button type="button" onClick={() => onSelect(product.slug)} className="text-left">
          <h3 className="font-heading text-[16px] sm:text-[19px] font-semibold text-[var(--nl-deep)] leading-[1.24] group-hover:text-[var(--nl-emerald)] transition-colors line-clamp-2">
            {language === 'kn' ? product.nameKn : product.name}
          </h3>
        </button>

        {/* Star Ratings (only when real reviews exist) */}
        {avgRating > 0 && (
          <div className="flex items-center gap-1 text-[var(--nl-gold)]" aria-label={`${avgRating.toFixed(1)} out of 5 stars`}>
            {[1, 2, 3, 4, 5].map((star) => (
              <Star
                key={star}
                className={`w-3.5 h-3.5 ${star <= Math.round(avgRating) ? 'fill-current' : 'text-[#DDD8CA]'}`}
              />
            ))}
            <span className="text-[11px] text-[var(--nl-muted)] ml-1 tabular-nums">
              {avgRating.toFixed(1)} ({product.reviews.length})
            </span>
          </div>
        )}

        {/* Quiet unboxed stock line */}
        <div
          className={`text-[11px] font-medium ${
            isOut ? 'text-[#9F2D2D]' : isLow ? 'text-[#9E6514]' : 'text-[#1F6B45]'
          }`}
        >
          {isOut ? 'Out of stock' : isLow ? `Only ${stockCount} left` : 'In stock'}
        </div>

        {/* Price Hierarchy + Prominent Full-Width Add to Cart */}
        <div className="mt-auto pt-3 border-t border-[var(--nl-border)]/70 space-y-2.5">
          <div className="flex items-baseline justify-between gap-2 flex-wrap">
            <div className="flex items-baseline gap-2">
              <span className="text-[15px] sm:text-base font-bold text-[var(--nl-deep)] tabular-nums">
                {formatINR(baseVariant.price)}
              </span>
              {baseVariant.mrp > baseVariant.price && (
                <span className="text-xs text-[var(--nl-muted)] line-through tabular-nums">
                  {formatINR(baseVariant.mrp)}
                </span>
              )}
            </div>
            <span className="text-[11px] text-[var(--nl-muted)] tabular-nums">{baseVariant.label}</span>
          </div>

          <div className={`grid gap-2 ${onBuyNow && !isOut ? 'grid-cols-1 sm:grid-cols-2' : 'grid-cols-1'}`}>
            <button
              type="button"
              disabled={isOut}
              onClick={() => onAddToCart(product.id, baseVariant.id)}
              className="w-full nl-green-btn inline-flex items-center justify-center gap-1.5 py-2.5 px-2.5 text-xs font-semibold tracking-wide text-white bg-[var(--nl-forest)] border border-[var(--nl-forest)] disabled:opacity-50 disabled:cursor-not-allowed nl-btn shadow-sm whitespace-nowrap"
            >
              <ShoppingBag className="w-3.5 h-3.5 shrink-0" />
              <span>{isOut ? 'Out of Stock' : 'Add to Cart'}</span>
            </button>
            {onBuyNow && !isOut && (
              <button
                type="button"
                onClick={() => onBuyNow(product.id, baseVariant.id)}
                className="w-full inline-flex items-center justify-center gap-1.5 py-2.5 px-2.5 text-xs font-semibold tracking-wide text-[#073B2B] bg-[var(--nl-gold)] hover:bg-[var(--nl-gold-hover)] border border-[#B08D42]/60 nl-btn nl-btn-sheen shadow-sm whitespace-nowrap transition-all"
              >
                <Zap className="w-3.5 h-3.5 shrink-0" />
                <span>Buy Now</span>
              </button>
            )}
          </div>
        </div>
      </div>
    </article>
  );
};
