import React, { useEffect, useState } from 'react';
import { Check, Clock, Package, Printer, Search } from 'lucide-react';
import { AppRoute, Order } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR, ProductCard } from './Shared';
import { PaymentBill } from './PaymentBill';

export const TrackingPage: React.FC<{ store: NeoLifeStore }> = ({ store }) => {
  const [query, setQuery] = useState('');
  const [searched, setSearched] = useState('');

  const order = store.orders.find(
    (o) =>
      o.id.toLowerCase() === searched.trim().toLowerCase() ||
      (o.awb && o.awb.toLowerCase() === searched.trim().toLowerCase())
  );

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setSearched(query);
  };

  return (
    <div className="nl-container px-5 py-12 max-w-4xl">
      <div className="mb-8">
        <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Shiprocket-Compatible Tracking</div>
        <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">Track Your Order</h1>
        <p className="text-sm text-[var(--nl-muted)] mt-1">
          Enter your NeoLives Mart Order ID or courier AWB number to view fulfillment and batch status.
        </p>
      </div>

      <form onSubmit={handleSubmit} className="flex flex-col sm:flex-row gap-3 mb-10">
        <div className="relative flex-1">
          <Search className="w-4 h-4 text-[var(--nl-muted)] absolute left-3.5 top-1/2 -translate-y-1/2" />
          <input
            type="text"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Order ID or AWB number"
            className="w-full pl-10 pr-4 py-3 text-sm bg-white border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)] font-mono"
          />
        </div>
        <button
          type="submit"
          className="px-6 py-3 text-sm font-medium text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn whitespace-nowrap"
        >
          Track Shipment
        </button>
      </form>

      {!order ? (
        <div className="bg-white border border-[var(--nl-border)] nl-card p-12 text-center">
          <Package className="w-10 h-10 text-[var(--nl-border)] mx-auto mb-3" strokeWidth={1.5} />
          <h2 className="font-heading text-lg font-medium text-[var(--nl-deep)]">
            {searched.trim() ? 'No matching order found' : 'Enter an Order ID to track'}
          </h2>
          <p className="text-sm text-[var(--nl-muted)] mt-1">
            {searched.trim()
              ? 'Check your order confirmation ID or AWB number and try again.'
              : 'Live shipment tracking activates once WooCommerce and Shiprocket are connected.'}
          </p>
        </div>
      ) : (
        <div className="bg-white border border-[var(--nl-border)] nl-card p-6 lg:p-8 space-y-8">
          <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-[var(--nl-border)]">
            <div>
              <div className="text-xs text-[var(--nl-muted)]">Order {order.id} · Placed {order.date}</div>
              <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)] mt-0.5">{order.status}</h2>
              <p className="text-xs text-[var(--nl-muted)] mt-1">
                {order.courier} {order.awb ? `· AWB ${order.awb}` : ''}
              </p>
            </div>
            <div className="text-sm sm:text-right">
              <div className="font-semibold text-[var(--nl-deep)] tabular-nums">{formatINR(order.total)}</div>
              <div className="text-xs text-[var(--nl-muted)]">{order.paymentMethod} · PIN {order.pincode}</div>
            </div>
          </div>

          <div className="space-y-5">
            {order.timeline.map((step, i) => (
              <div key={`${step.label}-${i}`} className="flex items-start gap-4">
                <div
                  className={`w-7 h-7 rounded-full flex items-center justify-center shrink-0 border ${
                    step.completed
                      ? 'bg-[var(--nl-forest)] border-[var(--nl-forest)] text-white'
                      : 'bg-[var(--nl-ivory)] border-[var(--nl-border)] text-[var(--nl-muted)]'
                  }`}
                >
                  {step.completed ? <Check className="w-3.5 h-3.5" /> : <Clock className="w-3.5 h-3.5" />}
                </div>
                <div className="flex-1 pb-4 border-b border-[var(--nl-border)]/60 last:border-b-0">
                  <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                    <span className={`text-sm font-medium ${step.completed ? 'text-[var(--nl-deep)]' : 'text-[var(--nl-muted)]'}`}>
                      {step.label}
                    </span>
                    <span className="text-xs text-[var(--nl-muted)] tabular-nums">{step.time}</span>
                  </div>
                  <div className="text-xs text-[var(--nl-muted)] mt-0.5">{step.location}</div>
                </div>
              </div>
            ))}
          </div>

          <div className="border-t border-[var(--nl-border)] pt-5">
            <h3 className="font-heading text-sm font-semibold text-[var(--nl-deep)] mb-3">Items & Allocated Batches</h3>
            <div className="space-y-2 text-sm">
              {order.items.map((item) => (
                <div key={item.sku} className="flex justify-between gap-3">
                  <span>
                    {item.productName} ({item.variantLabel}) × {item.quantity}
                    <span className="ml-2 text-xs font-mono text-[var(--nl-muted)]">{item.batchCode}</span>
                  </span>
                  <span className="tabular-nums font-medium">{formatINR(item.unitPrice * item.quantity)}</span>
                </div>
              ))}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

interface AccountPageProps {
  store: NeoLifeStore;
  onNavigate: (route: AppRoute, slug?: string) => void;
}

export const AccountPage: React.FC<AccountPageProps> = ({ store, onNavigate }) => {
  const [tab, setTab] = useState<'orders' | 'wishlist' | 'prescriptions' | 'profile'>('orders');
  const [authMode, setAuthMode] = useState<'login' | 'signup'>('login');
  const [authName, setAuthName] = useState('');
  const [authEmail, setAuthEmail] = useState('');
  const [authPhone, setAuthPhone] = useState('');
  const [invoiceOrder, setInvoiceOrder] = useState<Order | null>(null);

  useEffect(() => {
    if (!invoiceOrder) return;
    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setInvoiceOrder(null);
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [invoiceOrder]);

  const wishlistedProducts = store.products.filter((p) => store.wishlist.includes(p.id));
  const cleanStoreOrigin = store.storeUrl.replace(/\/+$/, '');
  const liveAccountUrl = `${cleanStoreOrigin}/my-account/`;
  const liveSignupUrl = `${cleanStoreOrigin}/my-account/?action=register#signup`;

  const handleSignIn = (e: React.FormEvent) => {
    e.preventDefault();
    if (!authEmail.trim() || !authName.trim()) return;
    store.loginCustomer(authName.trim(), authEmail.trim(), authPhone.trim());
  };

  return (
    <div className="nl-container px-5 py-12">
      <div className={invoiceOrder ? 'nl-print-page-content-hidden' : ''}>
      <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[var(--nl-border)] mb-8">
        <div>
          <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">My Account</div>
          <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">
            {store.user ? `Welcome, ${store.user.name}` : 'Customer Account'}
          </h1>
          <p className="text-sm text-[var(--nl-muted)] mt-1">
            {store.user ? store.user.email : 'Manage orders, saved wishlist, prescription uploads, and profile details.'}
          </p>
        </div>
        {store.user && (
          <button
            type="button"
            onClick={store.logoutCustomer}
            className="text-xs font-medium text-[var(--nl-muted)] hover:text-red-700 border border-[var(--nl-border)] px-4 py-2 nl-btn self-start sm:self-auto"
          >
            Sign Out
          </button>
        )}
      </div>

      {/* Tabs */}
      <div className="flex items-center gap-1 p-1 bg-[#EFECE1] nl-btn mb-8 overflow-x-auto w-fit max-w-full">
        {(
          [
            ['orders', `Orders (${store.orders.length})`],
            ['wishlist', `Wishlist (${wishlistedProducts.length})`],
            ['prescriptions', `Prescriptions (${store.prescriptions.length})`],
            ['profile', 'Profile & Login'],
          ] as const
        ).map(([id, label]) => (
          <button
            key={id}
            type="button"
            onClick={() => setTab(id)}
            className={`px-4 py-1.5 text-xs font-medium nl-btn whitespace-nowrap ${
              tab === id ? 'bg-white text-[var(--nl-deep)] shadow-sm' : 'text-[var(--nl-muted)] hover:text-[var(--nl-deep)]'
            }`}
          >
            {label}
          </button>
        ))}
      </div>

      {tab === 'orders' && (
        <div className="space-y-4">
          {store.orders.length === 0 ? (
            <div className="bg-white border border-[var(--nl-border)] nl-card p-12 text-center">
              <p className="font-heading text-base font-medium text-[var(--nl-deep)]">No orders yet</p>
              <p className="text-sm text-[var(--nl-muted)] mt-1">Orders placed through checkout appear here automatically.</p>
            </div>
          ) : (
            store.orders.map((ord) => (
              <div key={ord.id} className="bg-white border border-[var(--nl-border)] nl-card p-6 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div className="space-y-1">
                  <div className="flex flex-wrap items-center gap-2 text-xs text-[var(--nl-muted)]">
                    <span className="font-mono font-semibold text-[var(--nl-deep)]">{ord.id}</span>
                    <span>·</span>
                    <span>{ord.date}</span>
                    <span>·</span>
                    <span className="font-medium text-[var(--nl-forest)]">{ord.status}</span>
                  </div>
                  <div className="text-sm text-[var(--nl-text)]">
                    {ord.items.map((i) => `${i.productName} × ${i.quantity}`).join(', ')}
                  </div>
                </div>
                <div className="flex items-center gap-4 shrink-0">
                  <span className="text-base font-semibold text-[var(--nl-deep)] tabular-nums">{formatINR(ord.total)}</span>
                  <button
                    type="button"
                    onClick={() => setInvoiceOrder(ord)}
                    className="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-medium border border-[var(--nl-border)] hover:border-[var(--nl-forest)] nl-btn"
                  >
                    <Printer className="w-3.5 h-3.5" />
                    <span>Invoice</span>
                  </button>
                  <button
                    type="button"
                    onClick={() => onNavigate('tracking')}
                    className="px-3.5 py-2 text-xs font-medium bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
                  >
                    Track
                  </button>
                </div>
              </div>
            ))
          )}
        </div>
      )}

      {tab === 'wishlist' && (
        wishlistedProducts.length === 0 ? (
          <div className="bg-white border border-[var(--nl-border)] nl-card p-12 text-center">
            <p className="font-heading text-base font-medium text-[var(--nl-deep)]">Your wishlist is empty</p>
            <button
              type="button"
              onClick={() => onNavigate('shop')}
              className="mt-4 px-5 py-2 text-sm font-medium bg-[var(--nl-forest)] text-white nl-btn"
            >
              Browse Catalog
            </button>
          </div>
        ) : (
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {wishlistedProducts.map((p) => (
              <ProductCard
                key={p.id}
                product={p}
                language={store.language}
                isWishlisted
                onSelect={(slug) => onNavigate('product', slug)}
                onAddToCart={store.addToCart}
                onBuyNow={(pid, vid) => {
                  store.addToCart(pid, vid, 1);
                  onNavigate('checkout');
                }}
                onToggleWishlist={store.toggleWishlist}
              />
            ))}
          </div>
        )
      )}

      {tab === 'prescriptions' && (
        <div className="bg-white border border-[var(--nl-border)] nl-card overflow-x-auto">
          <table className="w-full text-sm text-left">
            <thead className="bg-[var(--nl-ivory)] border-b border-[var(--nl-border)] text-xs text-[var(--nl-muted)]">
              <tr>
                <th className="py-3 px-4 font-medium">Reference</th>
                <th className="py-3 px-4 font-medium">Order</th>
                <th className="py-3 px-4 font-medium">File</th>
                <th className="py-3 px-4 font-medium">Uploaded</th>
                <th className="py-3 px-4 font-medium">Status</th>
              </tr>
            </thead>
            <tbody>
              {store.prescriptions.length === 0 ? (
                <tr>
                  <td colSpan={5} className="py-8 px-4 text-center text-sm text-[var(--nl-muted)]">
                    No prescriptions uploaded yet.
                  </td>
                </tr>
              ) : (
                store.prescriptions.map((rx) => (
                  <tr key={rx.id} className="border-b border-[var(--nl-border)] last:border-b-0">
                    <td className="py-3.5 px-4 font-mono text-xs">{rx.id}</td>
                    <td className="py-3.5 px-4 font-mono text-xs">{rx.orderId}</td>
                    <td className="py-3.5 px-4">{rx.fileName}</td>
                    <td className="py-3.5 px-4 text-xs text-[var(--nl-muted)] tabular-nums">{rx.uploadedAt}</td>
                    <td className="py-3.5 px-4 font-medium text-xs">{rx.status}</td>
                  </tr>
                ))
              )}
            </tbody>
          </table>
        </div>
      )}

      {tab === 'profile' && (
        <div className="max-w-lg bg-white border border-[var(--nl-border)] nl-card p-6 space-y-5">
          {store.user ? (
            <div className="space-y-3 text-sm">
              <div><span className="text-[var(--nl-muted)] block text-xs">Full Name</span><span className="font-medium">{store.user.name}</span></div>
              <div><span className="text-[var(--nl-muted)] block text-xs">Email</span><span className="font-medium">{store.user.email}</span></div>
              <div><span className="text-[var(--nl-muted)] block text-xs">Mobile</span><span className="font-medium">{store.user.phone}</span></div>
              <p className="pt-3 border-t border-[var(--nl-border)] text-xs text-[var(--nl-muted)] leading-relaxed">
                Production WooCommerce builds support Google login via Nextend Social Login and mobile/email OTP via miniOrange OTP Verification. No passwords are stored in custom plaintext tables.
              </p>
            </div>
          ) : (
            <form onSubmit={handleSignIn} className="space-y-4">
              <div className="inline-flex gap-1 p-1 bg-[#EFECE1] border border-[var(--nl-border)] nl-btn">
                <button
                  type="button"
                  onClick={() => setAuthMode('login')}
                  className={`px-4 py-1.5 text-xs font-semibold nl-btn transition-colors ${
                    authMode === 'login' ? 'bg-[var(--nl-deep)] text-white' : 'text-[var(--nl-muted)] hover:text-[var(--nl-deep)]'
                  }`}
                >
                  Sign In
                </button>
                <button
                  type="button"
                  onClick={() => setAuthMode('signup')}
                  className={`px-4 py-1.5 text-xs font-semibold nl-btn transition-colors ${
                    authMode === 'signup' ? 'bg-[var(--nl-deep)] text-white' : 'text-[var(--nl-muted)] hover:text-[var(--nl-deep)]'
                  }`}
                >
                  Sign Up / Register
                </button>
              </div>
              <h2 className="font-heading text-lg font-semibold text-[var(--nl-deep)]">
                {authMode === 'signup' ? 'Create Your Customer Account' : 'Sign In to My Account'}
              </h2>
              <p className="text-xs text-[var(--nl-muted)] leading-relaxed">
                This preview stores profile details only in your browser. Real customer registration and passwords run on your live WooCommerce store via <code className="font-mono">[woocommerce_my_account]</code> and <code className="font-mono">[neolife_signup]</code>.
              </p>
              <input
                type="text"
                required
                value={authName}
                onChange={(e) => setAuthName(e.target.value)}
                placeholder="Full Name"
                className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn"
              />
              <input
                type="email"
                required
                value={authEmail}
                onChange={(e) => setAuthEmail(e.target.value)}
                placeholder="Email Address"
                className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn"
              />
              <input
                type="tel"
                value={authPhone}
                onChange={(e) => setAuthPhone(e.target.value)}
                placeholder="Mobile Number (optional)"
                className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn"
              />
              <button
                type="submit"
                className="w-full py-2.5 text-sm font-medium bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
              >
                {authMode === 'signup' ? 'Preview Sign Up Locally' : 'Continue with Local Profile'}
              </button>
              <div className="pt-3 border-t border-[var(--nl-border)] flex flex-wrap gap-3 text-xs">
                <a
                  href={authMode === 'signup' ? liveSignupUrl : liveAccountUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="font-semibold text-[var(--nl-forest)] underline underline-offset-4"
                >
                  {authMode === 'signup' ? 'Open Live WooCommerce Sign Up ↗' : 'Open Live WooCommerce My Account ↗'}
                </a>
              </div>
            </form>
          )}
        </div>
      )}

      </div>

      {/* Branded Printable Payment Bill Modal */}
      {invoiceOrder && (
        <div
          className="nl-print-modal-root fixed inset-0 z-50 flex items-start sm:items-center justify-center p-4 bg-black/60 backdrop-blur-xs overflow-y-auto"
          role="dialog"
          aria-modal="true"
          aria-label={`Payment bill for order ${invoiceOrder.id}`}
          onClick={(e) => {
            if (e.target === e.currentTarget) setInvoiceOrder(null);
          }}
        >
          <div className="w-full max-w-3xl my-4 sm:my-8">
            <PaymentBill
              order={invoiceOrder}
              compact
              onClose={() => setInvoiceOrder(null)}
            />
          </div>
        </div>
      )}
    </div>
  );
};
