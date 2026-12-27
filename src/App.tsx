import { useEffect, useState } from 'react';
import { AppRoute } from './types';
import { useNeoLifeStore } from './store/useStore';
import { Layout } from './components/Layout';
import { HomePage } from './components/HomePage';
import { ShopPage } from './components/ShopPage';
import { ProductDetailPage } from './components/ProductDetailPage';
import { CheckoutPage } from './components/CheckoutPage';
import { AccountPage, TrackingPage } from './components/AccountAndTracking';
import { BlogPage } from './components/ContentPages';
import { LegalCentrePage, LegalPolicyPage } from './components/LegalCentre';
import { ProductCard } from './components/Shared';

export default function App() {
  const store = useNeoLifeStore();
  const [route, setRoute] = useState<AppRoute>('home');
  const [selectedSlug, setSelectedSlug] = useState<string | null>(null);
  const [shopCategory, setShopCategory] = useState<string>('all');
  const [shopQuery, setShopQuery] = useState<string>('');
  const [mapsQuotaExceeded, setMapsQuotaExceeded] = useState<boolean>(false);

  useEffect(() => {
    const onQuota = () => setMapsQuotaExceeded(true);
    window.addEventListener('gmp-quota-exceeded', onQuota);
    return () => window.removeEventListener('gmp-quota-exceeded', onQuota);
  }, []);

  const navigate = (nextRoute: AppRoute, slug?: string) => {
    setRoute(nextRoute);
    if (slug) {
      setSelectedSlug(slug);
    } else if (nextRoute === 'shop') {
      setShopCategory('all');
      setShopQuery('');
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const openCategory = (catId: string) => {
    setShopCategory(catId);
    setShopQuery('');
    setRoute('shop');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const searchProducts = (query: string) => {
    setShopCategory('all');
    setShopQuery(query);
    setRoute('shop');
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  const selectedProduct =
    store.products.find((p) => p.slug === selectedSlug) ?? store.products[0];

  const wishlistedProducts = store.products.filter((p) => store.wishlist.includes(p.id));

  const renderPage = () => {
    switch (route) {
      case 'home':
        return <HomePage store={store} onNavigate={navigate} onOpenCategory={openCategory} />;
      case 'shop':
        return (
          <ShopPage
            key={`${shopCategory}-${shopQuery}`}
            store={store}
            initialCategory={shopCategory}
            initialQuery={shopQuery}
            onNavigate={navigate}
          />
        );
      case 'product':
        return selectedProduct ? (
          <ProductDetailPage store={store} product={selectedProduct} onNavigate={navigate} />
        ) : (
          <div className="nl-container px-5 py-20 text-center space-y-4">
            <h1 className="font-heading text-2xl font-semibold text-[var(--nl-deep)]">
              No live WooCommerce product selected
            </h1>
            <p className="text-sm text-[var(--nl-muted)]">
              Add and publish products inside WordPress Admin (WooCommerce → Products) to display them here.
            </p>
            <button
              type="button"
              onClick={() => navigate('shop')}
              className="px-6 py-2.5 text-sm font-semibold bg-[var(--nl-forest)] text-white nl-btn"
            >
              Back to Shop
            </button>
          </div>
        );
      case 'wishlist':
        return (
          <div className="nl-container px-4 sm:px-5 py-12 lg:py-16">
            <div className="pb-6 border-b border-[var(--nl-border)] mb-8">
              <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Saved Items</div>
              <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">
                Your Wishlist ({wishlistedProducts.length})
              </h1>
            </div>
            {wishlistedProducts.length === 0 ? (
              <div className="bg-white border border-[var(--nl-border)] nl-card p-16 text-center">
                <p className="font-heading text-lg font-medium text-[var(--nl-deep)]">
                  No saved formulations yet
                </p>
                <p className="text-sm text-[var(--nl-muted)] mt-1">
                  Tap the heart icon on any product to keep it here for quick reordering.
                </p>
                <button
                  type="button"
                  onClick={() => navigate('shop')}
                  className="mt-6 px-6 py-2.5 text-sm font-semibold bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
                >
                  Explore Catalog
                </button>
              </div>
            ) : (
              <div className="grid grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                {wishlistedProducts.map((p) => (
                  <ProductCard
                    key={p.id}
                    product={p}
                    language={store.language}
                    isWishlisted
                    onSelect={(slug) => navigate('product', slug)}
                    onAddToCart={store.addToCart}
                    onToggleWishlist={store.toggleWishlist}
                  />
                ))}
              </div>
            )}
          </div>
        );
      case 'checkout':
        return <CheckoutPage store={store} onNavigate={navigate} />;
      case 'account':
        return <AccountPage store={store} onNavigate={navigate} />;
      case 'tracking':
        return <TrackingPage store={store} />;
      case 'blog':
        return <BlogPage />;
      case 'legal-centre':
        return <LegalCentrePage onNavigate={navigate} />;
      case 'legal':
        return <LegalPolicyPage slug={selectedSlug ?? 'privacy-policy'} onNavigate={navigate} />;
      case 'about':
        return <LegalPolicyPage slug="about-us" onNavigate={navigate} />;
      case 'contact':
        return <LegalPolicyPage slug="contact-us" onNavigate={navigate} />;
      case 'faq':
        return <LegalPolicyPage slug="faq" onNavigate={navigate} />;
      case 'policy-shipping':
        return <LegalPolicyPage slug="shipping-delivery-policy" onNavigate={navigate} />;
      case 'policy-returns':
        return <LegalPolicyPage slug="return-refund-policy" onNavigate={navigate} />;
      case 'policy-privacy':
        return <LegalPolicyPage slug="privacy-policy" onNavigate={navigate} />;
      case 'policy-terms':
        return <LegalPolicyPage slug="terms-and-conditions" onNavigate={navigate} />;
      default:
        return <HomePage store={store} onNavigate={navigate} onOpenCategory={openCategory} />;
    }
  };

  return (
    <>
      {mapsQuotaExceeded && (
        <div className="bg-amber-50 border-b border-amber-200 text-amber-900 px-4 py-2.5 text-xs md:text-sm text-center sticky top-0 z-50 shadow-sm">
          <span>
            Google Maps Platform quota reached. If you are the app owner, visit{' '}
            <a
              href="https://developers.google.com/maps/ai/ai-studio?utm_campaign=gmp_mcp_codeassist_v1_aistudio#quota_exceeded_errors"
              target="_blank"
              rel="noopener noreferrer"
              className="underline font-semibold text-amber-950 hover:text-amber-800"
            >
              maps developer site
            </a>{' '}
            for instructions to update your account.
          </span>
        </div>
      )}
      <Layout
        store={store}
        route={route}
        onNavigate={navigate}
        onOpenCategory={openCategory}
        onSearchProducts={searchProducts}
      >
        <div key={`${route}-${selectedSlug ?? ''}`} className="nl-page-enter">
          {renderPage()}
        </div>
      </Layout>
    </>
  );
}
