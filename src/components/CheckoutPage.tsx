import React, { useState } from 'react';
import { AlertTriangle, CheckCircle2, CreditCard, FileUp, Lock, Printer, ShieldCheck, Truck } from 'lucide-react';
import { VALID_COUPONS } from '../data/catalog';
import { AppRoute, Order } from '../types';
import { NeoLifeStore } from '../store/useStore';
import { formatINR } from './Shared';
import { PaymentBill } from './PaymentBill';
import { PaymentMethodIcons, TrustBadges } from './TrustBadges';

interface CheckoutPageProps {
  store: NeoLifeStore;
  onNavigate: (route: AppRoute) => void;
}

export const CheckoutPage: React.FC<CheckoutPageProps> = ({ store, onNavigate }) => {
  const [name, setName] = useState(store.user?.name ?? '');
  const [email, setEmail] = useState(store.user?.email ?? '');
  const [phone, setPhone] = useState(store.user?.phone ?? '');
  const [address, setAddress] = useState('');
  const [city, setCity] = useState('Udupi');
  const [stateName, setStateName] = useState('Karnataka');
  const [pincode, setPincode] = useState('');
  const [paymentMethod, setPaymentMethod] = useState<'Razorpay' | 'PayU' | 'COD'>('COD');
  const [couponInput, setCouponInput] = useState('');
  const [appliedCoupon, setAppliedCoupon] = useState<string | null>(null);
  const [couponMsg, setCouponMsg] = useState<string | null>(null);
  const [rxFile, setRxFile] = useState<{ name: string; type: string; notes: string } | null>(null);
  const [error, setError] = useState<string | null>(null);
  const [placedOrder, setPlacedOrder] = useState<Order | null>(null);

  const activeCoupon = appliedCoupon ? VALID_COUPONS[appliedCoupon] : undefined;
  const discount =
    activeCoupon && store.cartSubtotal >= activeCoupon.minCart
      ? activeCoupon.type === 'percent'
        ? Math.round((store.cartSubtotal * activeCoupon.value) / 100)
        : activeCoupon.value
      : 0;
  const shippingFee = store.cartSubtotal - discount >= 999 ? 0 : 75;
  const total = Math.max(0, store.cartSubtotal - discount + shippingFee);

  const applyCoupon = () => {
    const code = couponInput.trim().toUpperCase();
    const spec = VALID_COUPONS[code];
    if (!spec) {
      setCouponMsg('Promo codes are validated directly inside live WooCommerce Checkout.');
      setAppliedCoupon(null);
      return;
    }
    if (store.cartSubtotal < spec.minCart) {
      setCouponMsg(`Minimum order of ${formatINR(spec.minCart)} required for ${code}.`);
      setAppliedCoupon(null);
      return;
    }
    setAppliedCoupon(code);
    setCouponMsg(`Applied ${code}: ${spec.label}.`);
  };

  const handleFileChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (!file) return;
    setRxFile({ name: file.name, type: file.type, notes: rxFile?.notes ?? '' });
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    setError(null);

    if (!name.trim() || !email.trim() || !phone.trim() || !address.trim()) {
      setError('Please complete all required contact and shipping fields.');
      return;
    }
    if (!/^[1-9][0-9]{5}$/.test(pincode.trim())) {
      setError('Please enter a valid 6-digit Indian PIN code.');
      return;
    }
    if (store.cartRequiresRx && !rxFile) {
      setError('A practitioner prescription upload is required for regulated classical items in your bag.');
      return;
    }

    const created = store.placeOrder({
      customerName: name.trim(),
      customerEmail: email.trim(),
      customerPhone: phone.trim(),
      shippingAddress: `${address.trim()}, ${city.trim()}, ${stateName.trim()}`,
      pincode: pincode.trim(),
      paymentMethod,
      couponCode: appliedCoupon ?? undefined,
      prescriptionFile: rxFile ?? undefined,
    });
    setPlacedOrder(created);
  };

  if (placedOrder) {
    return (
      <div className="nl-container px-5 py-10 max-w-4xl space-y-6">
        <div className="bg-[var(--nl-leaf-wash)] border border-[var(--nl-leaf-border)]/35 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
          <div className="flex items-start gap-3">
            <CheckCircle2 className="w-6 h-6 text-[var(--nl-forest)] shrink-0 mt-0.5" />
            <div>
              <h1 className="font-heading text-2xl font-semibold text-[var(--nl-deep)] leading-tight">
                Order {placedOrder.id} Recorded
              </h1>
              <p className="text-xs sm:text-sm text-[var(--nl-muted)] mt-1 leading-relaxed">
                {placedOrder.paymentMethod === 'COD'
                  ? 'Cash on Delivery selected. No online charge has been collected.'
                  : `${placedOrder.paymentMethod} gateway credentials are unconfigured in this preview. No live payment was charged or simulated as paid — connect your merchant keys in WordPress Admin before production launch.`}
              </p>
            </div>
          </div>
          <div className="flex flex-wrap gap-2.5 shrink-0">
            <button
              type="button"
              onClick={() => onNavigate('tracking')}
              className="px-4 py-2 text-xs font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn"
            >
              Track Order
            </button>
            <button
              type="button"
              onClick={() => window.print()}
              className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold border border-[var(--nl-forest)]/40 text-[var(--nl-deep)] bg-white hover:border-[var(--nl-forest)] nl-btn"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>Print / Save Bill PDF</span>
            </button>
          </div>
        </div>

        <PaymentBill order={placedOrder} showActions={false} />
      </div>
    );
  }

  if (store.cartDetailed.length === 0) {
    return (
      <div className="nl-container px-5 py-20 text-center max-w-lg">
        <h1 className="font-heading text-2xl font-semibold text-[var(--nl-deep)]">Your bag is empty</h1>
        <p className="text-sm text-[var(--nl-muted)] mt-2">Add formulations from the catalog to proceed with checkout.</p>
        <button
          type="button"
          onClick={() => onNavigate('shop')}
          className="mt-6 px-6 py-2.5 text-sm font-medium text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn"
        >
          Go to Shop
        </button>
      </div>
    );
  }

  return (
    <div className="nl-container px-5 py-10 sm:py-12">
      {/* Elevated Checkout Header & Progress Steps */}
      <div className="mb-8 flex flex-col md:flex-row md:items-end md:justify-between gap-4 border-b border-[var(--nl-border)] pb-5">
        <div>
          <span className="nl-eyebrow-rule text-[11px] font-bold uppercase tracking-[0.16em] text-[var(--nl-herbal)]">
            Secure Storefront Checkout
          </span>
          <h1 className="font-heading text-3xl sm:text-4xl font-semibold text-[var(--nl-deep)] mt-1">
            Complete Your Order
          </h1>
        </div>
        <ol className="flex items-center gap-2 sm:gap-3 text-[11px] font-semibold" aria-label="Checkout progress">
          <li className="inline-flex items-center gap-1.5 text-[var(--nl-deep)]">
            <span className="w-5 h-5 rounded-full bg-[var(--nl-forest)] text-white inline-flex items-center justify-center text-[10px]">1</span>
            <span>Delivery</span>
          </li>
          <span className="w-5 h-px bg-[var(--nl-gold)]" aria-hidden="true" />
          <li className="inline-flex items-center gap-1.5 text-[var(--nl-deep)]">
            <span className="w-5 h-5 rounded-full bg-[var(--nl-forest)] text-white inline-flex items-center justify-center text-[10px]">2</span>
            <span>Payment</span>
          </li>
          <span className="w-5 h-px bg-[var(--nl-border)]" aria-hidden="true" />
          <li className="inline-flex items-center gap-1.5 text-[var(--nl-muted)]">
            <span className="w-5 h-5 rounded-full border border-[var(--nl-border)] bg-white inline-flex items-center justify-center text-[10px]">3</span>
            <span>Branded Bill</span>
          </li>
        </ol>
      </div>

      <form onSubmit={handleSubmit} className="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">
        <div className="lg:col-span-7 space-y-6">
          {/* Contact & Shipping */}
          <section className="bg-white border border-[var(--nl-border)] nl-card p-6 space-y-4">
            <h2 className="font-heading text-lg font-semibold text-[var(--nl-deep)]">1. Delivery Details</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <input
                type="text"
                required
                value={name}
                onChange={(e) => setName(e.target.value)}
                placeholder="Full Name *"
                className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
              />
              <input
                type="tel"
                required
                value={phone}
                onChange={(e) => setPhone(e.target.value)}
                placeholder="Mobile Number *"
                className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
              />
            </div>
            <input
              type="email"
              required
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              placeholder="Email Address *"
              className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
            />
            <input
              type="text"
              required
              value={address}
              onChange={(e) => setAddress(e.target.value)}
              placeholder="Street Address, House / Flat No. *"
              className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
            />
            <div className="grid grid-cols-1 sm:grid-cols-3 gap-4">
              <input
                type="text"
                required
                value={city}
                onChange={(e) => setCity(e.target.value)}
                placeholder="City"
                className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
              />
              <input
                type="text"
                required
                value={stateName}
                onChange={(e) => setStateName(e.target.value)}
                placeholder="State"
                className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-forest)]"
              />
              <input
                type="text"
                required
                maxLength={6}
                value={pincode}
                onChange={(e) => setPincode(e.target.value.replace(/\D/g, ''))}
                placeholder="PIN Code *"
                className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn tabular-nums focus:outline-none focus:border-[var(--nl-forest)]"
              />
            </div>
          </section>

          {/* Prescription Upload Gate */}
          {store.cartRequiresRx && (
            <section className="bg-[#FBF6E9] border border-[#E5D2A2] nl-card p-6 space-y-4">
              <div>
                <h2 className="font-heading text-lg font-semibold text-[#5C3D0E]">2. Prescription Upload Required</h2>
                <p className="text-xs text-[#6B4A14] mt-1 leading-relaxed">
                  One or more items in your bag are regulated classical formulations. Upload a valid practitioner prescription (PDF, JPG, or PNG). Fulfillment remains locked until compliance review approves it.
                </p>
              </div>
              <label className="flex items-center justify-center gap-2 p-5 bg-white border border-dashed border-[#C5A45B] nl-btn cursor-pointer hover:bg-[#FAF8F0] transition-colors text-sm text-[var(--nl-deep)]">
                <FileUp className="w-4 h-4 text-[#8C5B19]" />
                <span>{rxFile ? `Selected: ${rxFile.name}` : 'Choose prescription file (PDF / JPG / PNG)'}</span>
                <input type="file" accept=".pdf,image/jpeg,image/png" onChange={handleFileChange} className="sr-only" />
              </label>
              <input
                type="text"
                value={rxFile?.notes ?? ''}
                onChange={(e) => setRxFile((prev) => (prev ? { ...prev, notes: e.target.value } : { name: '', type: '', notes: e.target.value }))}
                placeholder="Optional note for reviewer (e.g. doctor name or follow-up date)"
                className="w-full px-3.5 py-2 text-sm bg-white border border-[#E5D2A2] nl-btn focus:outline-none focus:border-[#8C5B19]"
              />
            </section>
          )}

          {/* Payment Selection */}
          <section className="bg-white border border-[var(--nl-border)] nl-card p-6 space-y-4 shadow-[0_6px_22px_rgba(7,59,43,0.05)]">
            <div className="flex flex-wrap items-center justify-between gap-2">
              <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)]">
                {store.cartRequiresRx ? '3. Payment Method' : '2. Payment Method'}
              </h2>
              <span className="inline-flex items-center gap-1 text-[10.5px] font-semibold text-[var(--nl-forest)]">
                <Lock className="w-3 h-3" />
                <span>256-Bit Encrypted</span>
              </span>
            </div>

            {/* Razorpay Temporarily Unavailable Notice Banner */}
            <div
              role="status"
              className="flex items-start gap-3 p-3.5 rounded-[6px] bg-gradient-to-r from-[#FFF8E7] to-[#FAF3DF] border border-[#D8B45B] text-[#5C3D0E]"
            >
              <AlertTriangle className="w-4 h-4 text-[#B57C16] shrink-0 mt-0.5" />
              <div className="text-xs leading-relaxed">
                <strong className="font-bold text-[#4A3009]">Razorpay is temporarily unavailable:</strong>{' '}
                Online checkout via Razorpay is paused for now while merchant verification is being completed. Please choose{' '}
                <strong>Cash on Delivery (COD)</strong> or <strong>PayU</strong> to continue your order smoothly.
              </div>
            </div>

            <div className="space-y-3">
              {/* COD — Recommended / Available Now */}
              <label
                className={`flex items-start gap-3.5 p-4 border rounded-[6px] cursor-pointer transition-all ${
                  paymentMethod === 'COD'
                    ? 'border-[var(--nl-forest)] bg-[var(--nl-leaf-wash)]/75 ring-1 ring-[var(--nl-forest)]/20 shadow-sm'
                    : 'border-[var(--nl-border)] hover:border-[var(--nl-forest)]/45'
                }`}
              >
                <input
                  type="radio"
                  name="payment"
                  checked={paymentMethod === 'COD'}
                  onChange={() => setPaymentMethod('COD')}
                  className="mt-1 accent-[var(--nl-forest)]"
                />
                <div className="flex-1 min-w-0">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <span className="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nl-deep)]">
                      <Truck className="w-4 h-4 text-[var(--nl-forest)]" />
                      <span>Cash on Delivery (COD)</span>
                    </span>
                    <span className="px-2 py-0.5 rounded-[3px] bg-[var(--nl-deep)] text-[#E2C785] border border-[#C6A45B]/50 text-[10px] font-bold uppercase tracking-[0.08em]">
                      Available · Recommended
                    </span>
                  </div>
                  <p className="text-xs text-[var(--nl-muted)] mt-1 leading-relaxed">
                    Pay comfortably in cash or UPI upon delivery at your doorstep (available for serviceable Indian PIN codes).
                  </p>
                </div>
              </label>

              {/* PayU — Alternative Gateway */}
              <label
                className={`flex items-start gap-3.5 p-4 border rounded-[6px] cursor-pointer transition-all ${
                  paymentMethod === 'PayU'
                    ? 'border-[var(--nl-forest)] bg-[var(--nl-ivory)] ring-1 ring-[var(--nl-forest)]/20'
                    : 'border-[var(--nl-border)] hover:border-[var(--nl-forest)]/45'
                }`}
              >
                <input
                  type="radio"
                  name="payment"
                  checked={paymentMethod === 'PayU'}
                  onChange={() => setPaymentMethod('PayU')}
                  className="mt-1 accent-[var(--nl-forest)]"
                />
                <div className="flex-1 min-w-0">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <span className="inline-flex items-center gap-1.5 text-sm font-semibold text-[var(--nl-deep)]">
                      <CreditCard className="w-4 h-4 text-[var(--nl-forest)]" />
                      <span>PayU India</span>
                    </span>
                    <span className="px-2 py-0.5 rounded-[3px] bg-[#EAF4EE] text-[#0C5138] border border-[#2E8B57]/30 text-[10px] font-semibold uppercase tracking-[0.06em]">
                      Alternative Gateway
                    </span>
                  </div>
                  <p className="text-xs text-[var(--nl-muted)] mt-1 leading-relaxed">
                    UPI, Cards &amp; Net Banking (Integration ready — no live charge is processed in this preview).
                  </p>
                </div>
              </label>

              {/* Razorpay — Unavailable for Now (Locked) */}
              <div
                aria-disabled="true"
                className="flex items-start gap-3.5 p-4 border border-dashed border-[#D3C6A3] rounded-[6px] bg-[#FBF9F2] opacity-85 cursor-not-allowed select-none"
              >
                <input
                  type="radio"
                  name="payment"
                  checked={false}
                  disabled
                  aria-label="Razorpay (Not available for now)"
                  className="mt-1 cursor-not-allowed opacity-50"
                />
                <div className="flex-1 min-w-0">
                  <div className="flex flex-wrap items-center justify-between gap-2">
                    <span className="inline-flex items-center gap-1.5 text-sm font-semibold text-[#646A63] line-through decoration-[#B8A474]/70">
                      <CreditCard className="w-4 h-4 text-[#9B8A62]" />
                      <span>Razorpay (UPI / Cards / Wallets)</span>
                    </span>
                    <span className="px-2 py-0.5 rounded-[3px] bg-[#FFF0D1] text-[#8C5B19] border border-[#D8B45B] text-[10px] font-bold uppercase tracking-[0.08em]">
                      Not Available For Now
                    </span>
                  </div>
                  <p className="text-xs text-[#736B58] mt-1 leading-relaxed">
                    Currently paused — Razorpay will be re-enabled as soon as payment gateway activation completes.
                  </p>
                </div>
              </div>
            </div>

            <div className="pt-3 border-t border-[var(--nl-border)]/70">
              <PaymentMethodIcons variant="checkout" />
            </div>
          </section>

          {error && (
            <div className="p-3.5 bg-red-50 border border-red-200 text-red-800 text-sm nl-btn">
              {error}
            </div>
          )}
        </div>

        {/* Summary Column */}
        <aside className="lg:col-span-5 bg-white border border-[var(--nl-border)] border-t-[3px] border-t-[var(--nl-gold)] nl-card p-6 space-y-5 lg:sticky lg:top-24 shadow-[0_12px_32px_rgba(7,59,43,0.08)]">
          <div className="flex items-center justify-between">
            <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)]">Order Summary</h2>
            <span className="inline-flex items-center gap-1 text-[10.5px] font-semibold text-[var(--nl-forest)]">
              <ShieldCheck className="w-3.5 h-3.5" />
              <span>Branded Bill</span>
            </span>
          </div>
          <div className="space-y-3 border-b border-[var(--nl-border)] pb-4">
            {store.cartDetailed.map((item) => (
              <div key={`${item.productId}-${item.variantId}`} className="flex justify-between gap-3 text-sm">
                <span className="text-[var(--nl-text)]">
                  {item.product.name} <span className="text-[var(--nl-muted)]">({item.variant.label}) × {item.quantity}</span>
                </span>
                <span className="font-medium tabular-nums shrink-0">{formatINR(item.lineTotal)}</span>
              </div>
            ))}
          </div>

          <div className="space-y-2">
            <div className="flex gap-2">
              <input
                type="text"
                value={couponInput}
                onChange={(e) => setCouponInput(e.target.value)}
                placeholder="WooCommerce promo code"
                className="flex-1 px-3 py-2 text-xs bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn uppercase"
              />
              <button
                type="button"
                onClick={applyCoupon}
                className="px-4 py-2 text-xs font-medium border border-[var(--nl-forest)] text-[var(--nl-forest)] hover:bg-[var(--nl-forest)] hover:text-white nl-btn"
              >
                Apply
              </button>
            </div>
            {couponMsg && <p className="text-xs text-[var(--nl-muted)]">{couponMsg}</p>}
          </div>

          <div className="space-y-2 text-sm border-t border-[var(--nl-border)] pt-4">
            <div className="flex justify-between"><span className="text-[var(--nl-muted)]">Subtotal</span><span className="tabular-nums">{formatINR(store.cartSubtotal)}</span></div>
            {discount > 0 && (
              <div className="flex justify-between text-[var(--nl-forest)]"><span>Discount</span><span className="tabular-nums">-{formatINR(discount)}</span></div>
            )}
            <div className="flex justify-between"><span className="text-[var(--nl-muted)]">Shipping</span><span className="tabular-nums">{shippingFee === 0 ? 'Free' : formatINR(shippingFee)}</span></div>
            <div className="flex justify-between text-base font-semibold text-[var(--nl-deep)] pt-2 border-t border-[var(--nl-border)]">
              <span>Total Payable</span>
              <span className="tabular-nums">{formatINR(total)}</span>
            </div>
          </div>

          <button
            type="submit"
            className="w-full py-3.5 text-sm font-semibold text-white bg-gradient-to-r from-[#073B2B] via-[#0C5138] to-[#0F6A48] hover:from-[#0C5138] hover:to-[#1B7D54] nl-btn nl-btn-sheen shadow-[0_8px_20px_rgba(7,59,43,0.2)] transition-all"
          >
            {paymentMethod === 'COD'
              ? `Place Order · Cash on Delivery (${formatINR(total)})`
              : `Submit Order (${paymentMethod} Pending Setup)`}
          </button>
          <p className="text-[11px] text-[var(--nl-muted)] text-center leading-relaxed">
            No live payment is processed in this preview. Live orders, fulfillment, and store settings are managed strictly inside WordPress Admin (WooCommerce).
          </p>
          <TrustBadges variant="checkout" compact />
        </aside>
      </form>
    </div>
  );
};
