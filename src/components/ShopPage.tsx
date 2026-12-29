import React, { useEffect, useMemo, useState } from 'react';
import { RefreshCw, Search, SlidersHorizontal, X } from 'lucide-react';
import { AppRoute, Product } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR, ProductCard } from './Shared';
import { QuickViewModal } from './HomePage';

interface ShopPageProps {
  store: NeoLifeStore;
  initialCategory?: string;
  initialQuery?: string;
  onNavigate: (route: AppRoute, slug?: string) => void;
}

const PAGE_SIZE = 24;

function slugify(val: string): string {
  return val
    .toLowerCase()
    .trim()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '');
}

export const ShopPage: React.FC<ShopPageProps> = ({
  store,
  initialCategory = 'all',
  initialQuery = '',
  onNavigate,
}) => {
  const [query, setQuery] = useState(initialQuery);
  const [category, setCategory] = useState<string>(initialCategory);
  const [typeFilter, setTypeFilter] = useState<string>('all');
  const [formFilter, setFormFilter] = useState<string>('all');
  const [manufacturerFilter, setManufacturerFilter] = useState<string>('all');
  const [maxPrice, setMaxPrice] = useState<number>(2500);
  const [inStockOnly, setInStockOnly] = useState(false);
  const [sortBy, setSortBy] = useState<'featured' | 'price-asc' | 'price-desc' | 'name'>('featured');
  const [visibleCount, setVisibleCount] = useState<number>(PAGE_SIZE);
  const [quickViewProduct, setQuickViewProduct] = useState<Product | null>(null);
  const [showMobileFilters, setShowMobileFilters] = useState(false);

  useEffect(() => {
    setCategory(initialCategory);
    setVisibleCount(PAGE_SIZE);
  }, [initialCategory]);

  useEffect(() => {
    setQuery(initialQuery);
    setVisibleCount(PAGE_SIZE);
  }, [initialQuery]);

  const catalogMaxPrice = useMemo(() => {
    if (store.products.length === 0) return 5000;
    const highest = Math.max(...store.products.map((p) => p.variants[0]?.price ?? 0));
    return Math.max(500, Math.ceil(highest / 100) * 100);
  }, [store.products]);

  useEffect(() => {
    setMaxPrice((prev) => (prev < catalogMaxPrice ? catalogMaxPrice : prev));
  }, [catalogMaxPrice]);

  const availableTypes = useMemo(() => {
    const map = new Map<string, number>();
    store.products.forEach((p) => {
      if (p.medicineType) map.set(p.medicineType, (map.get(p.medicineType) ?? 0) + 1);
    });
    return Array.from(map.entries()).sort((a, b) => b[1] - a[1]);
  }, [store.products]);

  const availableForms = useMemo(() => {
    const map = new Map<string, number>();
    store.products.forEach((p) => {
      if (p.dosageForm) map.set(p.dosageForm, (map.get(p.dosageForm) ?? 0) + 1);
    });
    return Array.from(map.entries()).sort((a, b) => b[1] - a[1]);
  }, [store.products]);

  const availableManufacturers = useMemo(() => {
    const map = new Map<string, number>();
    store.products.forEach((p) => {
      if (p.manufacturer) map.set(p.manufacturer, (map.get(p.manufacturer) ?? 0) + 1);
    });
    return Array.from(map.entries()).sort((a, b) => a[0].localeCompare(b[0]));
  }, [store.products]);

  const filtered = useMemo(() => {
    const q = query.trim().toLowerCase();
    return store.products
      .filter((p) => {
        if (category === 'all') return true;
        if (p.category === category) return true;
        if (p.medicineType && slugify(p.medicineType) === category) return true;
        if (p.dosageForm && slugify(p.dosageForm) === category) return true;
        return false;
      })
      .filter((p) => (typeFilter === 'all' ? true : p.medicineType === typeFilter))
      .filter((p) => (formFilter === 'all' ? true : p.dosageForm === formFilter))
      .filter((p) => (manufacturerFilter === 'all' ? true : p.manufacturer === manufacturerFilter))
      .filter((p) => (p.variants[0]?.price ?? 0) <= maxPrice)
      .filter((p) => (inStockOnly ? p.variants.some((v) => v.stock > 0) : true))
      .filter((p) => {
        if (!q) return true;
        return (
          p.name.toLowerCase().includes(q) ||
          p.nameKn.toLowerCase().includes(q) ||
          p.subtitle.toLowerCase().includes(q) ||
          p.categoryLabel.toLowerCase().includes(q) ||
          (p.manufacturer?.toLowerCase().includes(q) ?? false) ||
          (p.dosageForm?.toLowerCase().includes(q) ?? false) ||
          (p.medicineType?.toLowerCase().includes(q) ?? false) ||
          p.variants.some((v) => v.sku.toLowerCase().includes(q)) ||
          p.tags.some((t) => t.toLowerCase().includes(q))
        );
      })
      .sort((a, b) => {
        if (sortBy === 'price-asc') return (a.variants[0]?.price ?? 0) - (b.variants[0]?.price ?? 0);
        if (sortBy === 'price-desc') return (b.variants[0]?.price ?? 0) - (a.variants[0]?.price ?? 0);
        if (sortBy === 'name') return a.name.localeCompare(b.name);
        return Number(b.featured) - Number(a.featured) || a.name.localeCompare(b.name);
      });
  }, [store.products, query, category, typeFilter, formFilter, manufacturerFilter, maxPrice, inStockOnly, sortBy]);

  const paginated = useMemo(() => filtered.slice(0, visibleCount), [filtered, visibleCount]);

  const clearFilters = () => {
    setQuery('');
    setCategory('all');
    setTypeFilter('all');
    setFormFilter('all');
    setManufacturerFilter('all');
    setMaxPrice(catalogMaxPrice);
    setInStockOnly(false);
    setSortBy('featured');
    setVisibleCount(PAGE_SIZE);
  };

  const gridClass =
    store.theme.gridColumns === 4
      ? 'grid-cols-2 sm:grid-cols-2 xl:grid-cols-4'
      : store.theme.gridColumns === 2
      ? 'grid-cols-2 sm:grid-cols-2'
      : 'grid-cols-2 sm:grid-cols-2 xl:grid-cols-3';

  const filterSidebar = (
    <div className="space-y-5 bg-white border border-[var(--nl-border)] nl-card p-5">
      <div className="flex items-center justify-between">
        <h2 className="font-heading text-sm font-semibold text-[var(--nl-deep)]">Filter Catalog</h2>
        <button type="button" onClick={clearFilters} className="text-xs text-[var(--nl-forest)] hover:underline">
          Reset
        </button>
      </div>

      {/* Categories / Types */}
      {availableTypes.length > 0 && (
        <div className="space-y-1.5 border-t border-[var(--nl-border)] pt-4">
          <div className="text-xs font-medium text-[var(--nl-muted)] mb-2">Product Type</div>
          <button
            type="button"
            onClick={() => {
              setTypeFilter('all');
              setCategory('all');
              setVisibleCount(PAGE_SIZE);
            }}
            className={`w-full flex items-center justify-between py-1 text-sm text-left transition-colors ${
              typeFilter === 'all' && category === 'all'
                ? 'font-semibold text-[var(--nl-forest)]'
                : 'text-[var(--nl-text)] hover:text-[var(--nl-forest)]'
            }`}
          >
            <span>All Products</span>
            <span className="text-xs text-[var(--nl-muted)] tabular-nums">{store.products.length}</span>
          </button>
          {availableTypes.map(([tName, count]) => (
            <button
              key={tName}
              type="button"
              onClick={() => {
                setTypeFilter(tName);
                setCategory('all');
                setVisibleCount(PAGE_SIZE);
              }}
              className={`w-full flex items-center justify-between py-1 text-sm text-left transition-colors ${
                typeFilter === tName
                  ? 'font-semibold text-[var(--nl-forest)]'
                  : 'text-[var(--nl-text)] hover:text-[var(--nl-forest)]'
              }`}
            >
              <span className="truncate pr-2">{tName}</span>
              <span className="text-xs text-[var(--nl-muted)] tabular-nums">{count}</span>
            </button>
          ))}
        </div>
      )}

      {/* Dosage Form */}
      {availableForms.length > 0 && (
        <div className="space-y-2 border-t border-[var(--nl-border)] pt-4">
          <label htmlFor="nl-form-filter" className="text-xs font-medium text-[var(--nl-muted)] block">
            Dosage Form
          </label>
          <select
            id="nl-form-filter"
            value={formFilter}
            onChange={(e) => {
              setFormFilter(e.target.value);
              setCategory('all');
              setVisibleCount(PAGE_SIZE);
            }}
            className="w-full px-3 py-2 text-xs bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
          >
            <option value="all">All Dosage Forms ({availableForms.length})</option>
            {availableForms.map(([fName, count]) => (
              <option key={fName} value={fName}>
                {fName} ({count})
              </option>
            ))}
          </select>
        </div>
      )}

      {/* Manufacturer */}
      {availableManufacturers.length > 1 && (
        <div className="space-y-2 border-t border-[var(--nl-border)] pt-4">
          <label htmlFor="nl-mfr-filter" className="text-xs font-medium text-[var(--nl-muted)] block">
            Manufacturer
          </label>
          <select
            id="nl-mfr-filter"
            value={manufacturerFilter}
            onChange={(e) => {
              setManufacturerFilter(e.target.value);
              setVisibleCount(PAGE_SIZE);
            }}
            className="w-full px-3 py-2 text-xs bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
          >
            <option value="all">All Manufacturers ({availableManufacturers.length})</option>
            {availableManufacturers.map(([mName, count]) => (
              <option key={mName} value={mName}>
                {mName} ({count})
              </option>
            ))}
          </select>
        </div>
      )}

      {/* Price Cap */}
      <div className="space-y-2 border-t border-[var(--nl-border)] pt-4">
        <div className="flex items-center justify-between text-xs">
          <span className="font-medium text-[var(--nl-muted)]">Max Price</span>
          <span className="font-semibold text-[var(--nl-deep)] tabular-nums">{formatINR(maxPrice)}</span>
        </div>
        <input
          type="range"
          min={50}
          max={catalogMaxPrice}
          step={50}
          value={Math.min(maxPrice, catalogMaxPrice)}
          onChange={(e) => {
            setMaxPrice(Number(e.target.value));
            setVisibleCount(PAGE_SIZE);
          }}
          className="w-full accent-[var(--nl-forest)]"
        />
      </div>

      {/* Availability */}
      <div className="border-t border-[var(--nl-border)] pt-4">
        <label className="flex items-center gap-2 text-sm cursor-pointer">
          <input
            type="checkbox"
            checked={inStockOnly}
            onChange={(e) => setInStockOnly(e.target.checked)}
            className="accent-[var(--nl-forest)]"
          />
          <span>In stock only</span>
        </label>
      </div>
    </div>
  );

  return (
    <div className="nl-container px-3.5 sm:px-5 py-7 sm:py-12 lg:py-14">
      {/* Header Toolbar */}
      <div className="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-5 sm:pb-6 border-b border-[var(--nl-border)] mb-6 sm:mb-8">
        <div>
          <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">WooCommerce Storefront</div>
          <h1 className="font-heading text-2xl sm:text-3xl font-semibold text-[var(--nl-deep)]">
            {category !== 'all'
              ? store.categories.find((c) => c.id === category)?.name ?? 'Formulations'
              : typeFilter !== 'all'
              ? `${typeFilter} Formulations`
              : formFilter !== 'all'
              ? formFilter
              : 'All Products'}
          </h1>
          <p className="text-xs sm:text-sm text-[var(--nl-muted)] mt-1 tabular-nums">
            Showing {paginated.length} of {filtered.length} matching products ({store.products.length} total)
          </p>
        </div>

        <div className="flex flex-col sm:flex-row sm:items-center gap-2.5 sm:gap-3 w-full md:w-auto">
          <div className="relative w-full sm:w-64">
            <Search className="w-4 h-4 text-[var(--nl-muted)] absolute left-3 top-1/2 -translate-y-1/2" />
            <input
              type="search"
              value={query}
              onChange={(e) => {
                setQuery(e.target.value);
                setVisibleCount(PAGE_SIZE);
              }}
              placeholder="Search name, SKU, brand..."
              aria-label="Search products"
              className="w-full pl-9 pr-8 py-2.5 sm:py-2 text-sm bg-white border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
            />
            {query && (
              <button
                type="button"
                onClick={() => setQuery('')}
                aria-label="Clear search"
                className="absolute right-2.5 top-1/2 -translate-y-1/2 text-[var(--nl-muted)] hover:text-[var(--nl-deep)]"
              >
                <X className="w-3.5 h-3.5" />
              </button>
            )}
          </div>

          <div className="grid grid-cols-2 gap-2.5 sm:flex sm:items-center sm:gap-3 w-full sm:w-auto">
            <button
              type="button"
              onClick={() => setShowMobileFilters((v) => !v)}
              className="lg:hidden w-full inline-flex items-center justify-center gap-1.5 px-3.5 py-2.5 sm:py-2 text-sm font-medium bg-white border border-[var(--nl-border)] nl-btn"
            >
              <SlidersHorizontal className="w-4 h-4 shrink-0" />
              <span>Filters</span>
            </button>

            <select
              value={sortBy}
              onChange={(e) => setSortBy(e.target.value as typeof sortBy)}
              aria-label="Sort products"
              className="w-full sm:w-auto px-3 sm:px-3.5 py-2.5 sm:py-2 text-sm bg-white border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
            >
              <option value="featured">Sort: Featured</option>
              <option value="name">Name: A to Z</option>
              <option value="price-asc">Price: Low to High</option>
              <option value="price-desc">Price: High to Low</option>
            </select>
          </div>
        </div>
      </div>

      {/* Main Split Grid */}
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <aside className={`${showMobileFilters ? 'block' : 'hidden'} lg:block lg:col-span-3 lg:sticky lg:top-24`}>
          {filterSidebar}
        </aside>

        <div className="lg:col-span-9 space-y-8">
          {filtered.length === 0 ? (
            <div className="py-16 px-6 text-center bg-white border border-[var(--nl-border)] nl-card space-y-3">
              <p className="font-heading text-lg font-medium text-[var(--nl-deep)]">
                {store.products.length === 0
                  ? 'No products loaded'
                  : 'No products match your filters'}
              </p>
              <p className="text-sm text-[var(--nl-muted)] max-w-lg mx-auto">
                {store.products.length === 0
                  ? store.syncError || `Connect your WooCommerce store at ${store.storeUrl} and refresh.`
                  : 'Adjust your search term, manufacturer, dosage form, type, or price cap.'}
              </p>
              <div className="flex flex-wrap items-center justify-center gap-3 pt-2">
                {store.products.length === 0 ? (
                  <button
                    type="button"
                    onClick={() => void store.syncLiveCatalog()}
                    className="inline-flex items-center gap-1.5 px-5 py-2 text-sm font-medium bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
                  >
                    <RefreshCw className="w-4 h-4" />
                    <span>Sync WooCommerce</span>
                  </button>
                ) : (
                  <button
                    type="button"
                    onClick={clearFilters}
                    className="px-5 py-2 text-sm font-medium text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn"
                  >
                    Reset Filters
                  </button>
                )}
              </div>
            </div>
          ) : (
            <>
              <div className={`grid ${gridClass} gap-3 sm:gap-6`}>
                {paginated.map((product) => (
                  <ProductCard
                    key={product.id}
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
                ))}
              </div>

              {visibleCount < filtered.length && (
                <div className="text-center pt-2">
                  <button
                    type="button"
                    onClick={() => setVisibleCount((prev) => prev + PAGE_SIZE)}
                    className="px-7 py-3 text-sm font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-emerald)] nl-green-btn nl-btn"
                  >
                    Load More Products ({filtered.length - visibleCount} remaining)
                  </button>
                </div>
              )}
            </>
          )}
        </div>
      </div>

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
    </div>
  );
};
