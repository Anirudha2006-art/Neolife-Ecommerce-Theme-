import React, { useState } from 'react';
import { ChevronDown } from 'lucide-react';
import { BLOG_ARTICLES, FAQS, IMAGES } from '../data/catalog';
import { NeoLifeStore } from '../store/useStore';
import { SafeImage } from './Shared';

export const BlogPage: React.FC = () => {
  const [openId, setOpenId] = useState<string>(BLOG_ARTICLES[0]?.id ?? '');
  const active = BLOG_ARTICLES.find((a) => a.id === openId) ?? BLOG_ARTICLES[0];

  if (!active || BLOG_ARTICLES.length === 0) {
    return (
      <div className="nl-container px-5 py-12 lg:py-16">
        <div className="mb-10">
          <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Wellness Education</div>
          <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">NeoLife Journal</h1>
        </div>
        <div className="bg-white border border-[var(--nl-border)] nl-card p-10 lg:p-14 text-center max-w-2xl">
          <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)]">No published articles yet</h2>
          <p className="text-sm text-[var(--nl-muted)] mt-2 leading-relaxed">
            Journal posts are loaded directly from WordPress Posts in the live NeoLives Mart theme. Publish your first article in WordPress Admin to display it here.
          </p>
        </div>
      </div>
    );
  }

  return (
    <div className="nl-container px-5 py-12 lg:py-16">
      <div className="mb-10">
        <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Wellness Education</div>
        <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">NeoLife Journal</h1>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div className="lg:col-span-4 space-y-4">
          {BLOG_ARTICLES.map((art) => (
            <button
              key={art.id}
              type="button"
              onClick={() => setOpenId(art.id)}
              className={`w-full text-left p-4 border nl-card transition-colors ${
                openId === art.id ? 'bg-white border-[var(--nl-forest)]' : 'bg-[var(--nl-ivory)] border-[var(--nl-border)] hover:bg-white'
              }`}
            >
              <div className="text-xs text-[var(--nl-muted)]">{art.category} · {art.date}</div>
              <h2 className="font-heading text-sm font-semibold text-[var(--nl-deep)] mt-1 leading-snug">{art.title}</h2>
            </button>
          ))}
        </div>

        <article className="lg:col-span-8 bg-white border border-[var(--nl-border)] nl-card overflow-hidden">
          <div className="aspect-[16/9] bg-[#F4F0E5]">
            <SafeImage src={active.image} alt={active.title} className="w-full h-full object-cover" />
          </div>
          <div className="p-6 lg:p-10 space-y-4">
            <div className="text-xs text-[var(--nl-muted)]">{active.category} · {active.author} · {active.date} · {active.readTime}</div>
            <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)] leading-snug">{active.title}</h2>
            {active.content.map((para, i) => (
              <p key={i} className="text-[15px] text-[var(--nl-text)] leading-relaxed">{para}</p>
            ))}
          </div>
        </article>
      </div>
    </div>
  );
};

export const AboutPage: React.FC = () => (
  <div className="nl-container px-5 py-12 lg:py-16 space-y-10 max-w-4xl">
    <div>
      <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Neolives Wellness Center Private Limited</div>
      <h1 className="font-heading text-3xl lg:text-4xl font-semibold text-[var(--nl-deep)]">
        Traditional Healing. Modern Wellness.
      </h1>
      <p className="text-base text-[var(--nl-muted)] mt-3 leading-relaxed">
        NeoLives Mart is the dedicated digital storefront of NeoLife Wellness Center—created to deliver authentic Ayurvedic formulations, daily botanical staples, and practitioner-guided wellness seamlessly across India.
      </p>
    </div>
    <div className="aspect-[16/9] nl-card overflow-hidden border border-[var(--nl-border)]">
      <SafeImage src={IMAGES.center} alt="NeoLife Wellness Center" className="w-full h-full object-cover" />
    </div>
    <div className="grid grid-cols-1 md:grid-cols-2 gap-8 pt-2">
      <div className="p-6 bg-white border border-[var(--nl-border)] nl-card space-y-2">
        <h2 className="font-heading text-lg font-semibold text-[var(--nl-deep)]">Udupi Wellness Center</h2>
        <p className="text-sm text-[var(--nl-muted)] leading-relaxed">Brahmagiri / Ambalpadi, Udupi, Karnataka. Offering Ayurvedic consultations, Panchakarma, Yoga therapy, naturopathy, acupuncture, and chiropractic care.</p>
      </div>
      <div className="p-6 bg-white border border-[var(--nl-border)] nl-card space-y-2">
        <h2 className="font-heading text-lg font-semibold text-[var(--nl-deep)]">Bramavara Wellness Center</h2>
        <p className="text-sm text-[var(--nl-muted)] leading-relaxed">Varambally, Chanthar, Bramavara, Udupi, Karnataka. Integrated natural healing, consultation follow-ups, and apothecary fulfillment support.</p>
      </div>
    </div>
  </div>
);

export const ContactPage: React.FC<{ store: NeoLifeStore }> = ({ store }) => {
  const [sent, setSent] = useState(false);
  return (
    <div className="nl-container px-5 py-12 max-w-3xl space-y-8">
      <div>
        <div className="text-xs font-medium text-[var(--nl-herbal)] mb-1">Get in Touch</div>
        <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">Contact NeoLives Mart</h1>
      </div>
      <div className="bg-white border border-[var(--nl-border)] nl-card p-6 lg:p-8">
        {sent ? (
          <p className="text-sm font-medium text-[var(--nl-forest)]">Thank you — your message has been recorded.</p>
        ) : (
          <form
            onSubmit={(e) => {
              e.preventDefault();
              setSent(true);
              store.showToast('Message sent to NeoLife support desk');
            }}
            className="space-y-4"
          >
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <input required placeholder="Full Name" className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn" />
              <input required type="email" placeholder="Email Address" className="px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn" />
            </div>
            <input placeholder="Order ID (optional)" className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn font-mono" />
            <textarea required rows={4} placeholder="How can we assist you?" className="w-full px-3.5 py-2.5 text-sm border border-[var(--nl-border)] nl-btn" />
            <button type="submit" className="px-6 py-2.5 text-sm font-medium text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn">
              Send Message
            </button>
          </form>
        )}
      </div>
    </div>
  );
};

export const FaqPage: React.FC = () => {
  const [openIdx, setOpenIdx] = useState<number | null>(0);
  return (
    <div className="nl-container px-5 py-12 max-w-3xl space-y-6">
      <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">Frequently Asked Questions</h1>
      <div className="bg-white border border-[var(--nl-border)] nl-card divide-y divide-[var(--nl-border)]">
        {FAQS.map((item, idx) => (
          <div key={item.q}>
            <button
              type="button"
              onClick={() => setOpenIdx(openIdx === idx ? null : idx)}
              className="w-full px-6 py-4 flex items-center justify-between gap-4 text-left font-medium text-sm text-[var(--nl-deep)]"
            >
              <span>{item.q}</span>
              <ChevronDown className={`w-4 h-4 shrink-0 transition-transform ${openIdx === idx ? 'rotate-180' : ''}`} />
            </button>
            {openIdx === idx && <p className="px-6 pb-5 text-sm text-[var(--nl-muted)] leading-relaxed">{item.a}</p>}
          </div>
        ))}
      </div>
    </div>
  );
};

export const PolicyPage: React.FC<{ type: 'shipping' | 'returns' | 'privacy' | 'terms' }> = ({ type }) => {
  const map = {
    shipping: {
      title: 'Shipping Policy',
      paragraphs: [
        'Orders are prepared at our Karnataka fulfillment desk using First-Expiry-First-Out (FEFO) batch selection so usable shelf life is prioritized.',
        'Standard pan-India shipping is complimentary above ₹999. Below ₹999, a flat shipping charge of ₹75 applies unless a promotional waiver is active.',
        'Orders containing prescription-required classical formulations enter our Compliance review queue first and are dispatched only after approval.',
        'Live courier AWB generation, label printing, and transit updates are powered by our Shiprocket-compatible integration once API credentials are configured.',
      ],
    },
    returns: {
      title: 'Returns & Refunds',
      paragraphs: [
        'Because wellness consumables and herbal oils require hygiene assurance, unopened sealed items damaged in transit or incorrectly shipped may be reported within 48 hours of delivery.',
        'Please retain the outer carton, amber glass bottle, and printed batch label for verification.',
        'Approved refunds for prepaid orders are issued back to the original Razorpay or PayU payment source per banking settlement timelines.',
      ],
    },
    privacy: {
      title: 'Privacy Policy',
      paragraphs: [
        'Neolives Wellness Center Private Limited follows data minimisation principles—collecting only the information required to fulfill orders, verify prescriptions, or schedule requested consultations.',
        'In the production WordPress deployment, uploaded prescriptions are stored outside public HTTP access paths and protected by Nginx deny rules and WordPress capability checks.',
        'Customers may request data export or erasure using standard WordPress Privacy tools.',
      ],
    },
    terms: {
      title: 'Terms & Conditions',
      paragraphs: [
        'Information on NeoLives Mart is intended for general wellness education and does not constitute automated medical advice, diagnosis, or prescription.',
        'Classical practitioner formulations are supplied subject to valid prescription upload and internal reviewer approval.',
        'We do not fabricate regulatory approvals or certifications; all product labeling reflects the physical packaging dispensed.',
      ],
    },
  };

  const doc = map[type];

  return (
    <div className="nl-container px-5 py-12 max-w-3xl space-y-6">
      <div className="text-xs font-medium text-[var(--nl-herbal)]">NeoLives Mart Policy</div>
      <h1 className="font-heading text-3xl font-semibold text-[var(--nl-deep)]">{doc.title}</h1>
      <div className="bg-white border border-[var(--nl-border)] nl-card p-6 lg:p-8 space-y-4">
        {doc.paragraphs.map((p, i) => (
          <p key={i} className="text-sm text-[var(--nl-text)] leading-relaxed">{p}</p>
        ))}
      </div>
    </div>
  );
};
