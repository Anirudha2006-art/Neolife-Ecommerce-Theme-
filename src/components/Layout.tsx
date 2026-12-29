import React, { useEffect, useState } from 'react';
import {
  Heart,
  Menu,
  Minus,
  Plus,
  Search,
  ShoppingBag,
  Trash2,
  User,
  X,
} from 'lucide-react';
import { AppRoute } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR, NEOLIVES_LOGO_URL, SafeImage } from './Shared';
import { BackToTopRing, ScrollProgressBar } from './Motion';
import { TrustBadges } from './TrustBadges';
import { useKannadaAutoTranslate } from '../i18n/kn';

interface LayoutProps {
  store: NeoLifeStore;
  route: AppRoute;
  onNavigate: (route: AppRoute, slug?: string) => void;
  onOpenCategory: (categoryId: string) => void;
  onSearchProducts: (query: string) => void;
  children: React.ReactNode;
}

export const Layout: React.FC<LayoutProps> = ({
  store,
  route,
  onNavigate,
  onOpenCategory,
  onSearchProducts,
  children,
}) => {
  const [bagOpen, setBagOpen] = useState(false);
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [desktopSearchOpen, setDesktopSearchOpen] = useState(false);
  const [searchTerm, setSearchTerm] = useState('');
  const [scrolled, setScrolled] = useState(false);

  useKannadaAutoTranslate(store.language);

  useEffect(() => {
    const onScroll = () => setScrolled(window.scrollY > 36);
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    return () => window.removeEventListener('scroll', onScroll);
  }, []);

  useEffect(() => {
    document.body.style.overflow = mobileMenuOpen ? 'hidden' : '';
    return () => {
      document.body.style.overflow = '';
    };
  }, [mobileMenuOpen]);

  const navItems: { label: string; target: AppRoute; slug?: string }[] = [
    { label: 'Home', target: 'home' },
    { label: 'Shop', target: 'shop' },
    { label: 'Legal & Policies', target: 'legal-centre' },
    { label: 'Track Order', target: 'tracking' },
    { label: 'Contact', target: 'legal', slug: 'contact-us' },
  ];

  const handleNav = (target: AppRoute, slug?: string) => {
    setMobileMenuOpen(false);
    setDesktopSearchOpen(false);
    onNavigate(target, slug);
  };

  const handleSearchSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setDesktopSearchOpen(false);
    setMobileMenuOpen(false);
    onSearchProducts(searchTerm);
  };

  return (
    <div className="min-h-screen flex flex-col bg-[var(--nl-ivory)] text-[var(--nl-text)]">
      {/* 1. Announcement Bar with EN / ಕನ್ನಡ Switcher */}
      {store.theme.announcementEnabled && (
        <div className="bg-[var(--nl-deep)] text-[#f3eedf] text-xs py-1.5 border-b border-[var(--nl-gold)]/20">
          <div className="nl-container px-4 sm:px-5 flex flex-col sm:flex-row items-center justify-between gap-1.5 text-center sm:text-left">
            <p className="font-normal tracking-wide leading-snug">
              Complimentary standard shipping across India on orders above ₹999 · Secure UPI, Cards & COD
            </p>
            <div className="inline-flex items-center gap-1 shrink-0" role="group" aria-label="Select language" data-no-kn>
              <button
                type="button"
                onClick={() => store.setLanguage('en')}
                className={`px-1.5 py-0.5 rounded text-[11px] font-semibold transition-colors ${
                  store.language === 'en' ? 'text-[var(--nl-gold)]' : 'text-[#c7d1c8] hover:text-white'
                }`}
              >
                EN
              </button>
              <span aria-hidden="true" className="text-white/30 text-[11px]">/</span>
              <button
                type="button"
                onClick={() => store.setLanguage('kn')}
                className={`px-1.5 py-0.5 rounded text-[11px] font-semibold transition-colors ${
                  store.language === 'kn' ? 'text-[var(--nl-gold)]' : 'text-[#c7d1c8] hover:text-white'
                }`}
              >
                ಕನ್ನಡ
              </button>
            </div>
          </div>
        </div>
      )}

      {/* 2. Premium Sticky Header with NeoLives Emblem & Visible Mobile Search */}
      <header
        className={`sticky top-0 z-40 bg-white/97 backdrop-blur-md border-b border-[var(--nl-border)] transition-shadow duration-300 ${
          scrolled ? 'shadow-[0_10px_30px_rgba(7,59,43,0.12)]' : 'shadow-[0_8px_24px_rgba(16,59,43,0.04)]'
        }`}
      >
        <ScrollProgressBar />
        <div className="nl-container px-3 sm:px-5 h-[62px] sm:h-[68px] lg:h-[76px] flex items-center justify-between gap-2 sm:gap-3">
          {/* Left: Hamburger (mobile) + Logo Mark + Brand */}
          <div className="flex items-center gap-2 sm:gap-2.5 flex-1 min-w-0">
            <button
              type="button"
              onClick={() => setMobileMenuOpen((v) => !v)}
              aria-label="Toggle menu"
              className="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-md border border-[var(--nl-border)] text-[var(--nl-deep)] shrink-0"
            >
              {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
            </button>

            <button
              type="button"
              onClick={() => handleNav('home')}
              className="inline-flex items-center gap-2 sm:gap-2.5 text-left min-w-0 max-w-full group"
            >
              <img
                src={NEOLIVES_LOGO_URL}
                alt={store.theme.brandName}
                className="w-9 h-9 sm:w-10 sm:h-10 lg:w-12 lg:h-12 rounded-full object-cover bg-[var(--nl-ivory)] border border-[var(--nl-gold)]/60 shadow-sm shrink-0 transition-transform duration-300 group-hover:scale-105"
              />
              <span className="nl-brand-wordmark text-[15px] sm:text-lg lg:text-xl font-semibold tracking-[0.02em] sm:tracking-[0.04em] text-[var(--nl-deep)] truncate">
                {store.theme.brandName}
              </span>
            </button>
          </div>

          {/* Center: Desktop Primary Nav */}
          <nav className="hidden lg:flex items-center gap-6 text-sm font-medium text-[var(--nl-text)]" aria-label="Main navigation">
            {navItems.map((item) => {
              const active =
                route === item.target ||
                (item.target === 'shop' && route === 'product') ||
                (item.target === 'legal-centre' && route === 'legal');
              return (
                <button
                  key={`${item.target}-${item.label}`}
                  type="button"
                  onClick={() => handleNav(item.target, item.slug)}
                  className={`nl-link-underline whitespace-nowrap shrink-0 py-1 transition-colors ${
                    active
                      ? 'text-[var(--nl-emerald)] font-semibold'
                      : 'hover:text-[var(--nl-emerald)] active:text-[var(--nl-jade)]'
                  }`}
                >
                  {item.label}
                </button>
              );
            })}
          </nav>

          {/* Right: Crisp SVG Actions (Search, Wishlist, Account, Live Cart) */}
          <div className="flex items-center gap-1 sm:gap-2 shrink-0">
            <button
              type="button"
              onClick={() => setDesktopSearchOpen((v) => !v)}
              aria-label="Search products"
              className="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-md text-[var(--nl-deep)] hover:bg-[var(--nl-leaf-wash)] hover:text-[var(--nl-emerald)] active:bg-[var(--nl-leaf-tint)] active:scale-95 transition-all"
            >
              <Search className="w-[18px] h-[18px]" strokeWidth={1.8} />
            </button>

            <button
              type="button"
              onClick={() => handleNav('wishlist')}
              aria-label="Wishlist"
              className="hidden sm:inline-flex relative items-center justify-center w-9 h-9 rounded-md text-[var(--nl-deep)] hover:bg-[var(--nl-leaf-wash)] hover:text-[var(--nl-emerald)] active:bg-[var(--nl-leaf-tint)] active:scale-95 transition-all"
            >
              <Heart className="w-[18px] h-[18px]" strokeWidth={1.8} />
              {store.wishlist.length > 0 && (
                <span className="absolute top-1 right-1 w-2 h-2 rounded-full bg-[var(--nl-gold)]" />
              )}
            </button>

            <button
              type="button"
              onClick={() => handleNav('account')}
              aria-label="My Account"
              className="inline-flex items-center justify-center gap-1.5 w-9 xl:w-auto xl:px-2 h-9 rounded-md text-[var(--nl-deep)] hover:bg-[var(--nl-leaf-wash)] hover:text-[var(--nl-emerald)] active:bg-[var(--nl-leaf-tint)] active:scale-95 text-sm font-medium transition-all"
            >
              <User className="w-[18px] h-[18px]" strokeWidth={1.8} />
              <span className="hidden xl:inline">{store.user ? 'Account' : 'Login'}</span>
            </button>

            {!store.user && (
              <button
                type="button"
                onClick={() => handleNav('account')}
                className="hidden xl:inline-flex items-center px-3 py-1.5 rounded-full border border-[var(--nl-gold)] bg-[var(--nl-ivory)] text-[var(--nl-deep)] hover:bg-[var(--nl-forest)] hover:border-[var(--nl-forest)] hover:text-white text-xs font-semibold transition-colors whitespace-nowrap"
              >
                Sign Up
              </button>
            )}

            <button
              type="button"
              onClick={() => setBagOpen(true)}
              aria-label={`Shopping cart with ${store.cartCount} items`}
              className="nl-green-btn inline-flex items-center gap-1.5 px-2.5 sm:px-3 py-1.5 rounded-full bg-[var(--nl-deep)] border border-[var(--nl-gold)]/45 text-white text-xs font-semibold shadow-sm shrink-0"
            >
              <ShoppingBag className="w-3.5 h-3.5" />
              <span className="hidden sm:inline">Cart</span>
              <span className="inline-flex items-center justify-center min-w-[20px] h-5 px-1 rounded-full bg-[var(--nl-gold)] text-[#073B2B] text-[11px] font-bold tabular-nums">
                {store.cartCount}
              </span>
            </button>
          </div>
        </div>

        {/* Always-Visible Mobile/Tablet Search Strip */}
        <div className="lg:hidden px-3 sm:px-4 pb-2.5 pt-1 border-t border-[var(--nl-forest)]/5 bg-white">
          <form onSubmit={handleSearchSubmit} className="relative">
            <input
              type="search"
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              placeholder="Search Ayurvedic products, herbs..."
              aria-label="Search products"
              className="w-full rounded-full py-2 pl-4 pr-11 text-sm bg-[var(--nl-ivory)] border border-[var(--nl-border)] text-[var(--nl-deep)] focus:outline-none focus:border-[var(--nl-forest)]"
            />
            <button
              type="submit"
              aria-label="Submit search"
              className="absolute right-1 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-[var(--nl-forest)] text-white flex items-center justify-center"
            >
              <Search className="w-4 h-4" />
            </button>
          </form>
        </div>

        {/* Expandable Desktop Search Bar */}
        {desktopSearchOpen && (
          <div className="hidden lg:block border-t border-[var(--nl-border)] bg-[var(--nl-ivory)] py-3">
            <div className="nl-container px-5">
              <form onSubmit={handleSearchSubmit} className="flex items-center gap-3 max-w-2xl mx-auto">
                <input
                  type="search"
                  autoFocus
                  value={searchTerm}
                  onChange={(e) => setSearchTerm(e.target.value)}
                  placeholder="Search Ayurvedic formulations, herbs, or SKU..."
                  className="flex-1 px-4 py-2 text-sm bg-white border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
                />
                <button
                  type="submit"
                  className="px-5 py-2 text-sm font-semibold bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
                >
                  Search
                </button>
              </form>
            </div>
          </div>
        )}

        {/* Organized Mobile Drawer with Categories & Quick Links */}
        {mobileMenuOpen && (
          <div className="lg:hidden bg-white border-t border-[var(--nl-border)] max-h-[calc(100vh-140px)] overflow-y-auto px-4 py-5 space-y-5 shadow-2xl">
            <div className="grid grid-cols-3 gap-2">
              <button
                type="button"
                onClick={() => handleNav('account')}
                className="py-2.5 text-xs font-semibold rounded-md bg-[var(--nl-ivory)] border border-[var(--nl-border)] text-[var(--nl-deep)]"
              >
                Account
              </button>
              <button
                type="button"
                onClick={() => handleNav('wishlist')}
                className="py-2.5 text-xs font-semibold rounded-md bg-[var(--nl-ivory)] border border-[var(--nl-border)] text-[var(--nl-deep)]"
              >
                Wishlist ({store.wishlist.length})
              </button>
              <button
                type="button"
                onClick={() => {
                  setMobileMenuOpen(false);
                  setBagOpen(true);
                }}
                className="py-2.5 text-xs font-semibold rounded-md bg-[var(--nl-ivory)] border border-[var(--nl-border)] text-[var(--nl-deep)]"
              >
                Cart ({store.cartCount})
              </button>
            </div>

            <div>
              <div className="text-[11px] font-bold uppercase tracking-wider text-[var(--nl-herbal)] mb-2">
                Shop by Category
              </div>
              {store.categories.length > 0 ? (
                <ul className="border border-[var(--nl-border)] rounded-md divide-y divide-[var(--nl-border)] overflow-hidden">
                  {store.categories.map((cat) => (
                    <li key={cat.id}>
                      <button
                        type="button"
                        onClick={() => {
                          setMobileMenuOpen(false);
                          onOpenCategory(cat.id);
                        }}
                        className="w-full px-4 py-3 text-left text-sm font-medium text-[var(--nl-deep)] flex items-center justify-between hover:bg-[var(--nl-ivory)]"
                      >
                        <span>{cat.name}</span>
                        <span className="text-xs text-[var(--nl-muted)] tabular-nums">
                          {cat.count}
                        </span>
                      </button>
                    </li>
                  ))}
                </ul>
              ) : (
                <p className="text-xs text-[var(--nl-muted)] px-1">
                  Categories load live from WooCommerce.
                </p>
              )}
            </div>

            <div>
              <div className="text-[11px] font-bold uppercase tracking-wider text-[var(--nl-herbal)] mb-2">
                Explore
              </div>
              <ul className="border border-[var(--nl-border)] rounded-md divide-y divide-[var(--nl-border)] overflow-hidden">
                {navItems.map((item) => (
                  <li key={`${item.target}-${item.label}`}>
                    <button
                      type="button"
                      onClick={() => handleNav(item.target, item.slug)}
                      className="w-full px-4 py-3 text-left text-sm font-medium text-[var(--nl-deep)] hover:bg-[var(--nl-ivory)]"
                    >
                      {item.label}
                    </button>
                  </li>
                ))}
              </ul>
            </div>

            <div className="pt-3 border-t border-[var(--nl-border)] flex items-center justify-between">
              <span className="text-[11px] font-bold uppercase tracking-wider text-[var(--nl-herbal)]">
                Language
              </span>
              <div className="inline-flex items-center gap-1.5" data-no-kn>
                <button
                  type="button"
                  onClick={() => store.setLanguage('en')}
                  className={`px-2.5 py-1 text-xs rounded ${
                    store.language === 'en'
                      ? 'bg-[var(--nl-ivory)] text-[var(--nl-forest)] font-semibold'
                      : 'text-[var(--nl-muted)]'
                  }`}
                >
                  English
                </button>
                <span className="text-[var(--nl-border)]">/</span>
                <button
                  type="button"
                  onClick={() => store.setLanguage('kn')}
                  className={`px-2.5 py-1 text-xs rounded ${
                    store.language === 'kn'
                      ? 'bg-[var(--nl-ivory)] text-[var(--nl-forest)] font-semibold'
                      : 'text-[var(--nl-muted)]'
                  }`}
                >
                  ಕನ್ನಡ
                </button>
              </div>
            </div>
          </div>
        )}
      </header>

      {/* Main Content */}
      <main className="flex-1">{children}</main>

      {/* 3. Multi-Column Legal Footer (Matches footer.php) */}
      <footer className="relative bg-[var(--nl-deep)] text-[#E9E6DA]">
        <div
          aria-hidden="true"
          className="h-[2px] w-full"
          style={{
            background:
              'linear-gradient(90deg, rgba(198,164,91,0.12) 0%, rgba(198,164,91,0.75) 50%, rgba(198,164,91,0.12) 100%)',
          }}
        />
        <div className="nl-container px-5 py-14 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-[1.4fr_repeat(5,minmax(0,1fr))] gap-8">
          {/* Brand Column */}
          <div className="space-y-3.5">
            <div className="flex items-center gap-3">
              <img
                src={NEOLIVES_LOGO_URL}
                alt={store.theme.brandName}
                className="w-14 h-14 rounded-full object-cover bg-[var(--nl-ivory)] border-2 border-[var(--nl-gold)] shadow-md"
              />
              <div className="nl-brand-wordmark text-lg font-semibold tracking-[0.03em] text-white">{store.theme.brandName}</div>
            </div>
            <p className="text-xs text-[#CFD6CE] leading-relaxed">
              Traditional Healing. Modern Wellness. Customer-facing online store of Neolives Wellness Center Private Limited serving customers across India (INR ₹).
            </p>
            <p className="text-xs text-[var(--nl-gold)]">
              UPI · Cards · Net Banking · COD (where enabled)
            </p>
            <div className="text-[11px] text-[#B6C0B5] leading-relaxed space-y-0.5 pt-1 border-t border-white/10">
              <div>CIN: U21003KA2026PTC227457</div>
              <div>GSTIN: 29AAMCN0647B1ZI</div>
              <div>Udyam: UDYAM-KR-26-0065761</div>
              <div>PAN: AAMCN0647B</div>
              <div>
                <a href="tel:+917353969969" className="hover:text-[var(--nl-gold)] transition-colors">Tel: +91 7353969969</a>
              </div>
              <div>
                <a href="mailto:neolivesprivatelimited@gmail.com" className="hover:text-[var(--nl-gold)] transition-colors">neolivesprivatelimited@gmail.com</a>
              </div>
            </div>
          </div>

          {/* ABOUT */}
          <div className="space-y-2.5">
            <h4 className="font-heading text-xs font-semibold uppercase tracking-wider text-white">About</h4>
            <ul className="space-y-2 text-xs text-[#CFD6CE]">
              <li><button type="button" onClick={() => onNavigate('legal', 'about-us')} className="hover:text-[var(--nl-gold)] transition-colors">About Us</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'contact-us')} className="hover:text-[var(--nl-gold)] transition-colors">Contact Us</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'our-brand')} className="hover:text-[var(--nl-gold)] transition-colors">Our Brand</button></li>
            </ul>
          </div>

          {/* CUSTOMER SERVICE */}
          <div className="space-y-2.5">
            <h4 className="font-heading text-xs font-semibold uppercase tracking-wider text-white">Customer Service</h4>
            <ul className="space-y-2 text-xs text-[#CFD6CE]">
              <li><button type="button" onClick={() => onNavigate('legal', 'faq')} className="hover:text-[var(--nl-gold)] transition-colors">FAQ</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'shipping-delivery-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Shipping & Delivery</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'return-refund-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Returns & Refunds</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'order-cancellation-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Order Cancellation</button></li>
            </ul>
          </div>

          {/* LEGAL */}
          <div className="space-y-2.5">
            <h4 className="font-heading text-xs font-semibold uppercase tracking-wider text-white">Legal</h4>
            <ul className="space-y-2 text-xs text-[#CFD6CE]">
              <li><button type="button" onClick={() => onNavigate('legal', 'privacy-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Privacy Policy</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'terms-and-conditions')} className="hover:text-[var(--nl-gold)] transition-colors">Terms & Conditions</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'terms-of-sale')} className="hover:text-[var(--nl-gold)] transition-colors">Terms of Sale</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'cookie-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Cookie Policy</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'website-disclaimer')} className="hover:text-[var(--nl-gold)] transition-colors">Disclaimer</button></li>
            </ul>
          </div>

          {/* AYURVEDIC INFORMATION */}
          <div className="space-y-2.5">
            <h4 className="font-heading text-xs font-semibold uppercase tracking-wider text-white">Ayurvedic Information</h4>
            <ul className="space-y-2 text-xs text-[#CFD6CE]">
              <li><button type="button" onClick={() => onNavigate('legal', 'product-usage-safety')} className="hover:text-[var(--nl-gold)] transition-colors">Product Safety</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'ayurvedic-product-disclaimer')} className="hover:text-[var(--nl-gold)] transition-colors">Product Disclaimer</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'prescription-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Prescription Policy</button></li>
            </ul>
          </div>

          {/* GRIEVANCE */}
          <div className="space-y-2.5">
            <h4 className="font-heading text-xs font-semibold uppercase tracking-wider text-white">Grievance</h4>
            <ul className="space-y-2 text-xs text-[#CFD6CE]">
              <li><button type="button" onClick={() => onNavigate('legal', 'grievance-redressal-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Grievance Redressal</button></li>
              <li><button type="button" onClick={() => onNavigate('legal', 'customer-support-policy')} className="hover:text-[var(--nl-gold)] transition-colors">Customer Support</button></li>
              <li>
                <button
                  type="button"
                  onClick={() => onNavigate('legal-centre')}
                  className="text-[var(--nl-gold)] font-semibold hover:underline"
                >
                  All Legal & Policies
                </button>
              </li>
            </ul>
          </div>
        </div>

        <TrustBadges variant="footer" />

        <div className="border-t border-white/10">
          <div className="nl-container px-5 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#B6C0B5]">
            <span>© {new Date().getFullYear()} Neolives Wellness Center Private Limited. All rights reserved.</span>
            <span>neolivesmart.store · Traditional Healing. Modern Wellness.</span>
            <span className="nl-theme-sig" title="Exclusive proprietary storefront for Neolives Wellness Center Private Limited">
              Proprietary Storefront · Neolives Wellness Center Pvt. Ltd.
            </span>
          </div>
        </div>
      </footer>

      {/* Slide-over Shopping Bag Drawer */}
      {bagOpen && (
        <div className="fixed inset-0 z-50 flex justify-end">
          <div className="fixed inset-0 bg-black/40 backdrop-blur-[1px]" onClick={() => setBagOpen(false)} />
          <aside className="relative z-10 w-full max-w-md bg-white h-full flex flex-col shadow-2xl" aria-label="Shopping cart">
            <div className="h-[3px] w-full bg-gradient-to-r from-[#073B2B] via-[#C6A45B] to-[#073B2B]" />
            <div className="px-6 py-4 border-b border-[var(--nl-border)] flex items-center justify-between">
              <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)]">
                Your Cart <span className="text-sm font-sans font-normal text-[var(--nl-muted)] tabular-nums">({store.cartCount})</span>
              </h2>
              <button
                type="button"
                onClick={() => setBagOpen(false)}
                aria-label="Close cart"
                className="p-1.5 text-[var(--nl-muted)] hover:text-[var(--nl-deep)]"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {store.cartDetailed.length > 0 && (() => {
              const goal = 999;
              const pct = Math.min(100, Math.round((store.cartSubtotal / goal) * 100));
              const remaining = Math.max(0, goal - store.cartSubtotal);
              const unlocked = remaining === 0;
              return (
                <div className="px-6 py-3 bg-[var(--nl-leaf-wash)]/75 border-b border-[var(--nl-border)] space-y-1.5">
                  <div className="flex items-center justify-between text-xs font-medium">
                    <span className={unlocked ? 'text-[var(--nl-forest)] font-semibold' : 'text-[var(--nl-deep)]'}>
                      {unlocked
                        ? 'Complimentary Pan-India Shipping Unlocked!'
                        : `Add ${formatINR(remaining)} more for Free Shipping`}
                    </span>
                    <span className="font-mono text-[11px] text-[var(--nl-forest)] tabular-nums">{pct}%</span>
                  </div>
                  <div className="h-1.5 w-full rounded-full bg-white border border-[var(--nl-border)] overflow-hidden">
                    <div
                      className="h-full rounded-full transition-all duration-500 ease-out"
                      style={{
                        width: `${pct}%`,
                        background: unlocked
                          ? 'linear-gradient(90deg, #073B2B 0%, #0F6A48 65%, #C6A45B 100%)'
                          : 'linear-gradient(90deg, #0C5138 0%, #1B7D54 100%)',
                      }}
                    />
                  </div>
                </div>
              );
            })()}

            <div className="flex-1 overflow-y-auto px-6 py-5 space-y-5">
              {store.cartDetailed.length === 0 ? (
                <div className="h-full flex flex-col items-center justify-center text-center py-16">
                  <ShoppingBag className="w-10 h-10 text-[var(--nl-border)] mb-3" strokeWidth={1.5} />
                  <p className="font-heading text-lg font-medium text-[var(--nl-deep)]">Your cart is empty</p>
                  <p className="text-sm text-[var(--nl-muted)] mt-1 max-w-xs">
                    Explore authentic Neolives &amp; Neolife Ayurvedic formulations crafted for daily wellness routines.
                  </p>
                  <button
                    type="button"
                    onClick={() => {
                      setBagOpen(false);
                      onNavigate('shop');
                    }}
                    className="mt-6 px-5 py-2.5 text-sm font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn transition-colors"
                  >
                    Browse Formulations
                  </button>
                </div>
              ) : (
                store.cartDetailed.map((item) => (
                  <div key={`${item.productId}-${item.variantId}`} className="flex gap-4 pb-5 border-b border-[var(--nl-border)]">
                    <div className="w-20 h-20 rounded bg-[#F4F0E5] overflow-hidden shrink-0">
                      <SafeImage src={item.product.image} alt={item.product.name} className="w-full h-full object-cover" />
                    </div>
                    <div className="flex-1 min-w-0">
                      <div className="flex items-start justify-between gap-2">
                        <h3 className="text-sm font-semibold text-[var(--nl-deep)] leading-snug">{item.product.name}</h3>
                        <button
                          type="button"
                          onClick={() => store.removeFromCart(item.productId, item.variantId)}
                          aria-label={`Remove ${item.product.name}`}
                          className="text-[var(--nl-muted)] hover:text-red-700"
                        >
                          <Trash2 className="w-4 h-4" />
                        </button>
                      </div>
                      <p className="text-xs text-[var(--nl-muted)] mt-0.5">
                        {item.variant.label}
                        {item.product.requiresPrescription ? ' · Rx Required' : ''}
                      </p>
                      <div className="mt-3 flex items-center justify-between">
                        <div className="inline-flex items-center border border-[var(--nl-border)] nl-btn">
                          <button
                            type="button"
                            onClick={() => store.updateCartQty(item.productId, item.variantId, -1)}
                            aria-label="Decrease quantity"
                            className="w-8 h-8 flex items-center justify-center hover:bg-[var(--nl-ivory)]"
                          >
                            <Minus className="w-3.5 h-3.5" />
                          </button>
                          <span className="w-8 text-center text-xs font-medium tabular-nums">{item.quantity}</span>
                          <button
                            type="button"
                            onClick={() => store.updateCartQty(item.productId, item.variantId, 1)}
                            aria-label="Increase quantity"
                            className="w-8 h-8 flex items-center justify-center hover:bg-[var(--nl-ivory)]"
                          >
                            <Plus className="w-3.5 h-3.5" />
                          </button>
                        </div>
                        <span className="text-sm font-semibold text-[var(--nl-deep)] tabular-nums">
                          {formatINR(item.lineTotal)}
                        </span>
                      </div>
                    </div>
                  </div>
                ))
              )}
            </div>

            {store.cartDetailed.length > 0 && (
              <div className="p-6 border-t border-[var(--nl-border)] bg-[var(--nl-ivory)] space-y-3">
                <div className="flex items-center justify-between text-sm">
                  <span className="text-[var(--nl-muted)]">Subtotal</span>
                  <span className="font-heading text-xl font-semibold text-[var(--nl-deep)] tabular-nums">{formatINR(store.cartSubtotal)}</span>
                </div>
                <p className="text-xs text-[var(--nl-muted)]">
                  Branded Neolives Wellness Center Pvt. Ltd. payment bill generated with every order.
                </p>
                <button
                  type="button"
                  onClick={() => {
                    setBagOpen(false);
                    onNavigate('checkout');
                  }}
                  className="w-full py-3 text-sm font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn transition-colors nl-btn-sheen"
                >
                  Proceed to Checkout
                </button>
              </div>
            )}
          </aside>
        </div>
      )}

      {/* Floating Return to Top button with live SVG progress ring */}
      <BackToTopRing />

      {/* Toast Notification */}
      {store.toast && (
        <div
          role="status"
          aria-live="polite"
          className="fixed bottom-5 left-1/2 -translate-x-1/2 z-50 px-5 py-2.5 bg-[var(--nl-deep)] text-white text-sm nl-btn shadow-lg border border-white/10 whitespace-nowrap"
        >
          {store.toast}
        </div>
      )}
    </div>
  );
};
