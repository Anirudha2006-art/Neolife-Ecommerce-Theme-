import React from 'react';
import { AlertCircle, Award, CheckCircle2, Landmark, Leaf, Lock, ShieldCheck, Truck } from 'lucide-react';

export interface VerifiedCertification {
  id: 'ayush' | 'gmp' | 'fssai' | 'iso' | 'organic' | 'lab';
  label: string;
  number: string;
}

interface TrustBadgesProps {
  variant: 'footer' | 'checkout';
  verifiedCertifications?: VerifiedCertification[];
  showCod?: boolean;
  compact?: boolean;
  razorpayUnavailable?: boolean;
}

interface PaymentIconProps {
  isDark: boolean;
}

const UpiBadge: React.FC<PaymentIconProps> = ({ isDark }) => (
  <span
    className={`inline-flex items-center gap-1 px-2.5 h-7 rounded-[4px] border text-[10px] font-bold tracking-[0.06em] ${
      isDark
        ? 'bg-white/95 border-[#C6A45B]/50 text-[#1A1A1A]'
        : 'bg-white border-[#D6D0C0] text-[#1A1A1A]'
    }`}
    aria-label="UPI"
    title="UPI (GPay, PhonePe, Paytm, BHIM)"
  >
    <svg width="12" height="12" viewBox="0 0 16 16" aria-hidden="true" className="shrink-0">
      <path d="M2 13L7.5 2L9.5 6.5L5.5 13H2Z" fill="#097939" />
      <path d="M6.5 13L11 3.5L13.5 8L10 13H6.5Z" fill="#ED752E" />
    </svg>
    <span>UPI</span>
  </span>
);

const VisaBadge: React.FC<PaymentIconProps> = ({ isDark }) => (
  <span
    className={`inline-flex items-center justify-center px-2.5 h-7 rounded-[4px] border ${
      isDark
        ? 'bg-white/95 border-[#C6A45B]/50'
        : 'bg-white border-[#D6D0C0]'
    }`}
    aria-label="Visa"
    title="Visa Cards"
  >
    <svg width="30" height="11" viewBox="0 0 40 14" aria-hidden="true">
      <text
        x="1"
        y="12"
        fontFamily="Arial, Helvetica, sans-serif"
        fontWeight="900"
        fontStyle="italic"
        fontSize="13.5"
        letterSpacing="0.5"
        fill="#1434CB"
      >
        VISA
      </text>
    </svg>
  </span>
);

const MastercardBadge: React.FC<PaymentIconProps> = ({ isDark }) => (
  <span
    className={`inline-flex items-center gap-1 px-2 h-7 rounded-[4px] border ${
      isDark
        ? 'bg-white/95 border-[#C6A45B]/50 text-[#1F2421]'
        : 'bg-white border-[#D6D0C0] text-[#1F2421]'
    }`}
    aria-label="Mastercard"
    title="Mastercard"
  >
    <svg width="22" height="14" viewBox="0 0 24 15" aria-hidden="true">
      <circle cx="8.5" cy="7.5" r="6" fill="#EB001B" />
      <circle cx="15.5" cy="7.5" r="6" fill="#F79E1B" fillOpacity="0.92" />
    </svg>
    <span className="text-[9.5px] font-semibold tracking-tight hidden sm:inline">Mastercard</span>
  </span>
);

const RuPayBadge: React.FC<PaymentIconProps> = ({ isDark }) => (
  <span
    className={`inline-flex items-center gap-1 px-2.5 h-7 rounded-[4px] border ${
      isDark
        ? 'bg-white/95 border-[#C6A45B]/50 text-[#09326B]'
        : 'bg-white border-[#D6D0C0] text-[#09326B]'
    }`}
    aria-label="RuPay"
    title="RuPay Debit & Credit Cards"
  >
    <svg width="11" height="11" viewBox="0 0 14 14" aria-hidden="true" className="shrink-0">
      <polygon points="1,12 5.5,2 8.2,2 3.7,12" fill="#E87722" />
      <polygon points="5.2,12 9.7,2 12.4,2 7.9,12" fill="#00843D" />
    </svg>
    <span className="text-[10px] font-extrabold italic tracking-tight">RuPay</span>
  </span>
);

export const PaymentMethodIcons: React.FC<{ variant: 'footer' | 'checkout'; showCod?: boolean }> = ({
  variant,
  showCod = true,
}) => {
  const isDark = variant === 'footer';
  const chipClass = isDark
    ? 'inline-flex items-center gap-1 px-2 h-7 rounded-[4px] border border-[#C6A45B]/40 bg-[#05291E]/70 text-[#E7E3D7] text-[10px] font-semibold tracking-[0.04em]'
    : 'inline-flex items-center gap-1 px-2 h-7 rounded-[4px] border border-[#D6D0C0] bg-[#FAF8F0] text-[#073B2B] text-[10px] font-semibold tracking-[0.04em]';

  return (
    <div className="flex flex-wrap items-center gap-1.5" role="list" aria-label="Accepted payment methods">
      <div role="listitem"><UpiBadge isDark={isDark} /></div>
      <div role="listitem"><VisaBadge isDark={isDark} /></div>
      <div role="listitem"><MastercardBadge isDark={isDark} /></div>
      <div role="listitem"><RuPayBadge isDark={isDark} /></div>
      <div role="listitem">
        <span className={chipClass} title="Net Banking (Major Indian Banks)">
          <Landmark className={`w-3 h-3 ${isDark ? 'text-[#E2C785]' : 'text-[#0C5138]'}`} />
          <span>Net Banking</span>
        </span>
      </div>
      {showCod && (
        <div role="listitem">
          <span className={chipClass} title="Cash on Delivery (where PIN is serviceable)">
            <Truck className={`w-3 h-3 ${isDark ? 'text-[#E2C785]' : 'text-[#0C5138]'}`} />
            <span>COD</span>
          </span>
        </div>
      )}
      <div role="listitem">
        <span
          className={`inline-flex items-center gap-1 px-2 h-7 rounded-[4px] border text-[10px] font-semibold tracking-[0.04em] ${
            isDark
              ? 'border-[#7AD1A6]/45 bg-[#0C5138]/80 text-[#DCECE3]'
              : 'border-[#0F6A48]/35 bg-[#EAF4EE] text-[#073B2B]'
          }`}
          title="256-Bit SSL Encrypted Connection"
        >
          <Lock className={`w-3 h-3 ${isDark ? 'text-[#7AD1A6]' : 'text-[#0F6A48]'}`} />
          <span>256-Bit SSL</span>
        </span>
      </div>
    </div>
  );
};

export const TrustBadges: React.FC<TrustBadgesProps> = ({
  variant,
  verifiedCertifications = [],
  showCod = true,
  compact = false,
  razorpayUnavailable = true,
}) => {
  const isDark = variant === 'footer';
  const hasVerifiedRecords = verifiedCertifications.length > 0;

  const fallbackStandards = [
    {
      id: 'authentic',
      label: 'Authentic Ayurveda',
      sub: 'Neolives & Neolife Only',
      icon: Leaf,
    },
    {
      id: 'quality',
      label: 'Batch-Tracked Quality',
      sub: 'Direct From Source',
      icon: ShieldCheck,
    },
    {
      id: 'standards',
      label: 'GMP-Aligned Care',
      sub: 'Standardised Packing',
      icon: Award,
    },
    {
      id: 'verified',
      label: 'Transparent Records',
      sub: 'Branded Payment Bills',
      icon: CheckCircle2,
    },
  ];

  const cardSurface = isDark
    ? 'border-[#C6A45B]/35 bg-[#05291E]/65 text-[#F3EFE2]'
    : 'border-[#E4DFD2] bg-[#FAF8F0] text-[#073B2B]';

  const headingColor = isDark ? 'text-[#E2C785]' : 'text-[#0C5138]';
  const subColor = isDark ? 'text-[#B9C6BA]' : 'text-[#556157]';

  if (variant === 'checkout') {
    return (
      <div className="pt-4 border-t border-[var(--nl-border)] space-y-3.5">
        <div>
          <div className="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[var(--nl-herbal)] mb-2">
            <ShieldCheck className="w-3.5 h-3.5 text-[var(--nl-forest)]" />
            <span>{hasVerifiedRecords ? 'Verified Ayurvedic Certifications' : 'Quality & Authenticity Standards'}</span>
          </div>
          <div className={`grid ${compact ? 'grid-cols-2' : 'grid-cols-2'} gap-2`}>
            {hasVerifiedRecords
              ? verifiedCertifications.map((cert) => (
                  <div
                    key={cert.id}
                    className={`flex items-start gap-2 px-2.5 py-2 rounded-[4px] border ${cardSurface}`}
                  >
                    <CheckCircle2 className="w-3.5 h-3.5 text-[var(--nl-forest)] shrink-0 mt-0.5" />
                    <div className="min-w-0">
                      <div className="text-[11px] font-semibold leading-tight truncate">{cert.label}</div>
                      <div className="text-[9.5px] font-mono text-[var(--nl-muted)] mt-0.5 truncate">{cert.number}</div>
                    </div>
                  </div>
                ))
              : fallbackStandards.map((item) => {
                  const Icon = item.icon;
                  return (
                    <div
                      key={item.id}
                      className={`flex items-start gap-2 px-2.5 py-2 rounded-[4px] border ${cardSurface}`}
                    >
                      <Icon className="w-3.5 h-3.5 text-[var(--nl-gold)] shrink-0 mt-0.5" />
                      <div className="min-w-0">
                        <div className="text-[10.5px] font-semibold leading-tight">{item.label}</div>
                        <div className={`text-[9.5px] mt-0.5 leading-tight ${subColor}`}>{item.sub}</div>
                      </div>
                    </div>
                  );
                })}
          </div>
        </div>

        <div>
          <div className="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-[var(--nl-herbal)] mb-2">
            <Lock className="w-3.5 h-3.5 text-[var(--nl-forest)]" />
            <span>Secure Payment Methods</span>
          </div>
          <PaymentMethodIcons variant="checkout" showCod={showCod} />
          {razorpayUnavailable && (
            <p className="mt-2 inline-flex items-center gap-1.5 text-[10.5px] font-medium text-[#8C5B19]">
              <AlertCircle className="w-3.5 h-3.5 shrink-0 text-[#B98F31]" />
              <span>Razorpay is temporarily unavailable. Use COD or PayU for now.</span>
            </p>
          )}
        </div>
      </div>
    );
  }

  return (
    <div className="border-t border-[#C6A45B]/25 bg-[#042419]/65">
      <div className="nl-container px-5 py-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
        {/* Left: Ayurvedic Certification / Quality Standards */}
        <div className="space-y-2.5">
          <div className={`flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.16em] ${headingColor}`}>
            <ShieldCheck className="w-3.5 h-3.5" />
            <span>{hasVerifiedRecords ? 'Verified Ayurvedic Certifications' : 'Ayurvedic Quality & Authenticity Standards'}</span>
          </div>
          <div className="flex flex-wrap items-center gap-2.5">
            {hasVerifiedRecords
              ? verifiedCertifications.map((cert) => (
                  <div
                    key={cert.id}
                    className={`inline-flex items-center gap-2 px-3 py-1.5 rounded-[4px] border ${cardSurface}`}
                  >
                    <CheckCircle2 className="w-4 h-4 text-[#7AD1A6] shrink-0" />
                    <div className="leading-tight">
                      <div className="text-[11px] font-semibold text-white">{cert.label}</div>
                      <div className="text-[9.5px] font-mono text-[#E2C785]">{cert.number}</div>
                    </div>
                  </div>
                ))
              : fallbackStandards.map((item) => {
                  const Icon = item.icon;
                  return (
                    <div
                      key={item.id}
                      className={`inline-flex items-center gap-2 px-3 py-1.5 rounded-[4px] border ${cardSurface}`}
                    >
                      <Icon className="w-3.5 h-3.5 text-[#E2C785] shrink-0" />
                      <div className="leading-tight">
                        <div className="text-[11px] font-semibold text-white">{item.label}</div>
                        <div className={`text-[9.5px] ${subColor}`}>{item.sub}</div>
                      </div>
                    </div>
                  );
                })}
          </div>
        </div>

        {/* Right: Secure Payment Method Icons */}
        <div className="space-y-2.5 lg:text-right">
          <div className={`inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.16em] ${headingColor}`}>
            <Lock className="w-3.5 h-3.5" />
            <span>Secure Payments</span>
          </div>
          <div className="flex lg:justify-end">
            <PaymentMethodIcons variant="footer" showCod={showCod} />
          </div>
          {razorpayUnavailable && (
            <p className="inline-flex items-center gap-1.5 text-[10.5px] font-medium text-[#E2C785]/90">
              <AlertCircle className="w-3.5 h-3.5 shrink-0 text-[#E2C785]" />
              <span>Razorpay temporarily unavailable · COD &amp; standard options active</span>
            </p>
          )}
        </div>
      </div>
    </div>
  );
};
