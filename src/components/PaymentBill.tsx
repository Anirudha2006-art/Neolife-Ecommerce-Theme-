import React from 'react';
import { Calendar, CheckCircle2, Clock, CreditCard, MapPin, Phone, Printer, ShieldCheck, Truck, X } from 'lucide-react';
import { Order } from '../types';
import { formatINR, NEOLIVES_LOGO_URL, SafeImage } from './Shared';

interface PaymentBillProps {
  order: Order;
  compact?: boolean;
  onClose?: () => void;
  showActions?: boolean;
  className?: string;
}

const ONES = [
  '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine',
  'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen',
  'Seventeen', 'Eighteen', 'Nineteen',
];

const TENS = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

function twoDigitWords(n: number): string {
  if (n < 20) return ONES[n];
  const t = Math.floor(n / 10);
  const o = n % 10;
  return `${TENS[t]}${o ? ` ${ONES[o]}` : ''}`;
}

function threeDigitWords(n: number): string {
  const h = Math.floor(n / 100);
  const rem = n % 100;
  if (h === 0) return twoDigitWords(rem);
  return `${ONES[h]} Hundred${rem ? ` ${twoDigitWords(rem)}` : ''}`;
}

export function formatAmountInWordsINR(amount: number): string {
  const safe = Number.isFinite(amount) ? Math.max(0, amount) : 0;
  const rupees = Math.floor(safe);
  const paise = Math.round((safe - rupees) * 100);

  if (rupees === 0 && paise === 0) {
    return 'Zero Rupees Only';
  }

  const parts: string[] = [];
  let rem = rupees;

  const crores = Math.floor(rem / 10000000);
  if (crores > 0) {
    parts.push(`${threeDigitWords(crores)} Crore`);
    rem %= 10000000;
  }

  const lakhs = Math.floor(rem / 100000);
  if (lakhs > 0) {
    parts.push(`${twoDigitWords(lakhs)} Lakh`);
    rem %= 100000;
  }

  const thousands = Math.floor(rem / 1000);
  if (thousands > 0) {
    parts.push(`${twoDigitWords(thousands)} Thousand`);
    rem %= 1000;
  }

  if (rem > 0) {
    parts.push(threeDigitWords(rem));
  }

  const rupeeText = parts.length > 0 ? `${parts.join(' ')} ${rupees === 1 ? 'Rupee' : 'Rupees'}` : '';
  const paiseText = paise > 0 ? `${twoDigitWords(paise)} Paise` : '';

  if (rupeeText && paiseText) return `${rupeeText} and ${paiseText} Only`;
  if (rupeeText) return `${rupeeText} Only`;
  return `${paiseText} Only`;
}

export const PaymentBill: React.FC<PaymentBillProps> = ({
  order,
  compact = false,
  onClose,
  showActions = true,
  className = '',
}) => {
  const totalQty = order.items.reduce((sum, item) => sum + item.quantity, 0);
  const isRefunded = order.paymentStatus === 'Refunded';
  const isCod = order.paymentMethod === 'COD';

  const statusTone = isRefunded
    ? 'bg-red-50 text-red-800 border-red-200'
    : isCod
      ? 'bg-amber-50 text-amber-900 border-amber-200'
      : 'bg-[#FBF6E9] text-[#5C3D0E] border-[#E5D2A2]';

  return (
    <article
      className={`nl-print-bill bg-white border border-[var(--nl-border)] shadow-xl overflow-hidden text-[var(--nl-text)] ${className}`}
      aria-label={`Payment bill for order ${order.id}`}
    >
      {/* Top Gold Accent Bar */}
      <div className="h-1.5 w-full bg-gradient-to-r from-[#A8863E] via-[#D8BC77] to-[#A8863E]" />

      {/* Branded Deep Emerald Letterhead Header */}
      <header className="relative bg-gradient-to-br from-[#05291E] via-[#073B2B] to-[#0F6A48] text-white px-6 py-6 sm:px-8 sm:py-7 overflow-hidden">
        {/* Subtle decorative corner motif */}
        <div
          aria-hidden="true"
          className="pointer-events-none absolute -right-16 -top-16 w-56 h-56 rounded-full border border-[#C6A45B]/20"
        />
        <div
          aria-hidden="true"
          className="pointer-events-none absolute -right-8 -top-8 w-40 h-40 rounded-full border border-[#C6A45B]/15"
        />

        <div className="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
          {/* Logo & Brand Identity */}
          <div className="flex items-center gap-4">
            <div className="shrink-0 w-16 h-16 sm:w-[72px] sm:h-[72px] rounded-full p-0.5 bg-gradient-to-br from-[#E2C785] via-[#C6A45B] to-[#8F6F2D] shadow-lg">
              <div className="w-full h-full rounded-full overflow-hidden bg-white">
                <SafeImage
                  src={NEOLIVES_LOGO_URL}
                  alt="Neolives Wellness Center Private Limited logo"
                  className="w-full h-full object-cover"
                />
              </div>
            </div>
            <div>
              <p className="text-[10px] uppercase tracking-[0.26em] text-[#E2C785] font-semibold">
                Authentic Ayurveda
              </p>
              <h2 className="nl-brand-wordmark text-xl sm:text-2xl tracking-[0.06em] text-white leading-tight mt-0.5">
                NEOLIVES MART
              </h2>
              <p className="text-xs text-[#DCECE3] mt-0.5 font-medium">
                NEOLIVES WELLNESS CENTER PRIVATE LIMITED
              </p>
              <p className="text-[11px] text-[#B8D7C6] mt-0.5">
                B. No. 4-1-38 (1), Behind Lions Bhavana, Brahmagiri, Bannanje, Udupi - 576101, Karnataka · +91 7353969969
              </p>
            </div>
          </div>

          {/* Document Type & Invoice Meta */}
          <div className="sm:text-right border-t border-white/15 pt-4 sm:border-t-0 sm:pt-0">
            <div className="inline-block px-2.5 py-1 bg-[#C6A45B]/20 border border-[#C6A45B]/50 text-[10px] uppercase tracking-[0.22em] font-semibold text-[#F1DDA8]">
              Order Bill / Receipt
            </div>
            <div className="mt-2 font-mono text-base sm:text-lg font-semibold text-white tracking-wide">
              {order.id}
            </div>
            <div className="mt-1 inline-flex items-center gap-1.5 text-[11px] text-[#DCECE3]">
              <Calendar className="w-3.5 h-3.5 text-[#E2C785]" />
              <span>Date: {order.date}</span>
            </div>
          </div>
        </div>
      </header>

      {/* Gold Hairline Separator */}
      <div className="h-[2px] w-full bg-gradient-to-r from-[#073B2B] via-[#C6A45B] to-[#073B2B]" />

      {/* Body */}
      <div className={compact ? 'p-5 sm:p-6 space-y-5' : 'p-6 sm:p-8 space-y-6'}>
        {/* Verified Statutory Details Strip */}
        <div className="flex flex-wrap gap-x-4 gap-y-1 px-3.5 py-2.5 bg-[#F8F6EF] border border-[var(--nl-border)] text-[11px] text-[var(--nl-deep)]">
          <span><strong>GSTIN:</strong> 29AAMCN0647B1ZI</span>
          <span><strong>CIN:</strong> U21003KA2026PTC227457</span>
          <span><strong>PAN:</strong> AAMCN0647B</span>
          <span><strong>TAN:</strong> BLRN28099B</span>
          <span><strong>Udyam:</strong> UDYAM-KR-26-0065761</span>
        </div>

        {/* Status Banner */}
        <div className={`flex flex-wrap items-center justify-between gap-3 px-4 py-2.5 border text-xs ${statusTone}`}>
          <div className="flex items-center gap-2 font-semibold">
            {isRefunded ? (
              <Clock className="w-4 h-4 shrink-0" />
            ) : isCod ? (
              <CreditCard className="w-4 h-4 shrink-0" />
            ) : (
              <CheckCircle2 className="w-4 h-4 shrink-0" />
            )}
            <span>Payment Status: {order.paymentStatus}</span>
          </div>
          <span className="font-mono text-[11px] uppercase tracking-wider font-semibold">
            Order: {order.status}
          </span>
        </div>

        {/* 2-Column Metadata Grid */}
        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
          {/* Customer / Delivery */}
          <div className="border border-[var(--nl-border)] bg-[var(--nl-ivory)]/60 p-4">
            <h3 className="flex items-center gap-1.5 text-[10px] uppercase tracking-[0.2em] font-semibold text-[var(--nl-forest)] pb-2 mb-2.5 border-b border-[var(--nl-border)]">
              <MapPin className="w-3.5 h-3.5 text-[#A8863E]" />
              <span>Billed To &amp; Delivery Address</span>
            </h3>
            <p className="text-sm font-semibold text-[var(--nl-deep)]">{order.customerName}</p>
            <p className="text-xs text-[var(--nl-muted)] mt-1 leading-relaxed">
              {order.shippingAddress}
              {order.pincode ? ` — PIN ${order.pincode}` : ''}
            </p>
            <div className="mt-2.5 pt-2 border-t border-[var(--nl-border)]/70 space-y-1 text-xs text-[var(--nl-muted)]">
              {order.customerPhone && (
                <p className="flex items-center gap-1.5">
                  <Phone className="w-3 h-3 text-[var(--nl-herbal)]" />
                  <span className="tabular-nums">{order.customerPhone}</span>
                </p>
              )}
              {order.customerEmail && <p className="break-all">{order.customerEmail}</p>}
            </div>
          </div>

          {/* Order & Payment Summary */}
          <div className="border border-[var(--nl-border)] bg-[var(--nl-ivory)]/60 p-4">
            <h3 className="flex items-center gap-1.5 text-[10px] uppercase tracking-[0.2em] font-semibold text-[var(--nl-forest)] pb-2 mb-2.5 border-b border-[var(--nl-border)]">
              <CreditCard className="w-3.5 h-3.5 text-[#A8863E]" />
              <span>Payment &amp; Dispatch Details</span>
            </h3>
            <dl className="space-y-1.5 text-xs">
              <div className="flex justify-between gap-3">
                <dt className="text-[var(--nl-muted)]">Order Reference</dt>
                <dd className="font-mono font-semibold text-[var(--nl-deep)]">{order.id}</dd>
              </div>
              <div className="flex justify-between gap-3">
                <dt className="text-[var(--nl-muted)]">Payment Method</dt>
                <dd className="font-semibold text-[var(--nl-deep)]">{order.paymentMethod}</dd>
              </div>
              <div className="flex justify-between gap-3">
                <dt className="text-[var(--nl-muted)]">Mode</dt>
                <dd className="text-right text-[var(--nl-text)]">{order.paymentMode}</dd>
              </div>
              <div className="flex justify-between gap-3">
                <dt className="text-[var(--nl-muted)]">Currency</dt>
                <dd className="font-semibold text-[var(--nl-deep)]">INR (₹)</dd>
              </div>
              {(order.courier || order.awb) && (
                <div className="flex justify-between gap-3 pt-1.5 border-t border-[var(--nl-border)]/70">
                  <dt className="flex items-center gap-1 text-[var(--nl-muted)]">
                    <Truck className="w-3 h-3 text-[var(--nl-herbal)]" />
                    <span>Courier / AWB</span>
                  </dt>
                  <dd className="font-mono text-[var(--nl-deep)] text-right">
                    {[order.courier, order.awb].filter(Boolean).join(' · ')}
                  </dd>
                </div>
              )}
            </dl>
          </div>
        </div>

        {/* Itemized Billing Table */}
        <div className="border border-[var(--nl-border)] overflow-x-auto">
          <table className="w-full text-left border-collapse min-w-[460px]">
            <thead>
              <tr className="bg-[#073B2B] text-white text-[10px] uppercase tracking-[0.16em]">
                <th className="py-3 px-3.5 w-10 text-center font-semibold">#</th>
                <th className="py-3 px-3.5 font-semibold">Formulation / Variant</th>
                <th className="py-3 px-3 w-16 text-center font-semibold">Qty</th>
                <th className="py-3 px-3.5 w-24 text-right font-semibold">Rate</th>
                <th className="py-3 px-3.5 w-28 text-right font-semibold">Amount</th>
              </tr>
            </thead>
            <tbody>
              {order.items.map((item, idx) => (
                <tr
                  key={`${item.sku}-${item.variantLabel}-${idx}`}
                  className={`border-b border-[var(--nl-border)]/80 last:border-b-0 ${
                    idx % 2 === 1 ? 'bg-[#FAF8F0]' : 'bg-white'
                  }`}
                >
                  <td className="py-3 px-3.5 text-center text-xs text-[var(--nl-muted)] tabular-nums align-top">
                    {idx + 1}
                  </td>
                  <td className="py-3 px-3.5 align-top">
                    <div className="text-sm font-semibold text-[var(--nl-deep)] leading-snug">
                      {item.productName}
                    </div>
                    <div className="text-[11px] text-[var(--nl-muted)] mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-0.5">
                      <span>Pack: {item.variantLabel}</span>
                      {item.sku && <span className="font-mono">· SKU: {item.sku}</span>}
                      {item.batchCode && <span className="font-mono">· Batch: {item.batchCode}</span>}
                    </div>
                  </td>
                  <td className="py-3 px-3 text-center text-xs font-semibold text-[var(--nl-deep)] tabular-nums align-top">
                    {item.quantity}
                  </td>
                  <td className="py-3 px-3.5 text-right text-xs text-[var(--nl-muted)] tabular-nums align-top whitespace-nowrap">
                    {formatINR(item.unitPrice)}
                  </td>
                  <td className="py-3 px-3.5 text-right text-xs font-semibold text-[var(--nl-deep)] tabular-nums align-top whitespace-nowrap">
                    {formatINR(item.unitPrice * item.quantity)}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Totals & Amount in Words */}
        <div className="grid grid-cols-1 sm:grid-cols-12 gap-4 items-stretch">
          <div className="sm:col-span-7 border border-[var(--nl-border)] bg-[var(--nl-ivory)]/50 p-4 flex flex-col justify-between">
            <div>
              <p className="text-[10px] uppercase tracking-[0.2em] font-semibold text-[var(--nl-forest)]">
                Amount Payable in Words
              </p>
              <p className="font-heading text-base font-semibold text-[var(--nl-deep)] mt-1 leading-snug">
                {formatAmountInWordsINR(order.total)}
              </p>
            </div>
            <p className="text-[11px] text-[var(--nl-muted)] mt-3 pt-2.5 border-t border-[var(--nl-border)]/70 leading-relaxed">
              Total Units: <strong className="text-[var(--nl-deep)] tabular-nums">{totalQty}</strong>.{' '}
              {isCod
                ? 'Cash on Delivery selected. No online charge has been collected yet.'
                : 'Preview receipt — live tax invoice with applicable statutory details is generated inside WooCommerce after gateway confirmation.'}
            </p>
          </div>

          <div className="sm:col-span-5 border border-[var(--nl-border)] overflow-hidden flex flex-col justify-between">
            <div className="p-4 space-y-2 text-xs">
              <div className="flex justify-between gap-2">
                <span className="text-[var(--nl-muted)]">Subtotal</span>
                <span className="font-medium text-[var(--nl-deep)] tabular-nums">{formatINR(order.subtotal)}</span>
              </div>
              {order.discount > 0 && (
                <div className="flex justify-between gap-2 text-[var(--nl-forest)]">
                  <span>Discount{order.couponCode ? ` (${order.couponCode})` : ''}</span>
                  <span className="font-semibold tabular-nums">−{formatINR(order.discount)}</span>
                </div>
              )}
              <div className="flex justify-between gap-2">
                <span className="text-[var(--nl-muted)]">Shipping &amp; Handling</span>
                <span className="font-medium text-[var(--nl-deep)] tabular-nums">
                  {order.shippingFee === 0 ? 'Free' : formatINR(order.shippingFee)}
                </span>
              </div>
            </div>
            <div className="bg-gradient-to-r from-[#073B2B] to-[#0C5138] text-white px-4 py-3 flex items-center justify-between gap-3 border-t-2 border-[#C6A45B]">
              <span className="text-[11px] uppercase tracking-[0.18em] font-semibold text-[#E2C785]">
                Grand Total
              </span>
              <span className="font-heading text-xl font-bold tabular-nums text-white">
                {formatINR(order.total)}
              </span>
            </div>
          </div>
        </div>

        {/* Footer Signature & Disclaimer */}
        <footer className="pt-4 border-t border-[var(--nl-border)] flex flex-col sm:flex-row sm:items-end justify-between gap-4 text-[11px] text-[var(--nl-muted)]">
          <div className="space-y-1 max-w-md">
            <p className="inline-flex items-center gap-1.5 font-semibold text-[var(--nl-deep)]">
              <ShieldCheck className="w-3.5 h-3.5 text-[var(--nl-forest)]" />
              <span>Thank you for choosing NeoLives Mart</span>
            </p>
            <p className="leading-relaxed">
              This is a computer-generated order bill / payment summary issued by Neolives Wellness Center Private Limited and does not require a physical signature.
            </p>
          </div>
          <div className="sm:text-right shrink-0">
            <p className="text-[10px] uppercase tracking-[0.18em] text-[#A8863E] font-semibold">
              For Neolives Wellness Center Pvt. Ltd.
            </p>
            <p className="text-[11px] text-[var(--nl-deep)] font-medium mt-0.5">
              Authorized Electronic Receipt
            </p>
          </div>
        </footer>

        {/* Screen-Only Action Buttons */}
        {showActions && (
          <div className="flex flex-wrap items-center justify-end gap-3 pt-3 border-t border-[var(--nl-border)]/70 print:hidden">
            {onClose && (
              <button
                type="button"
                onClick={onClose}
                className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-medium border border-[var(--nl-border)] text-[var(--nl-deep)] hover:border-[var(--nl-forest)] nl-btn"
              >
                <X className="w-3.5 h-3.5" />
                <span>Close</span>
              </button>
            )}
            <button
              type="button"
              onClick={() => window.print()}
              className="inline-flex items-center gap-1.5 px-5 py-2 text-xs font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn shadow-sm"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>Print / Save PDF</span>
            </button>
          </div>
        )}
      </div>

      {/* Bottom Gold Accent Strip */}
      <div className="h-1 w-full bg-gradient-to-r from-[#073B2B] via-[#C6A45B] to-[#073B2B]" />
    </article>
  );
};
