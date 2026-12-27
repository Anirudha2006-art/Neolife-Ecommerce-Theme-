import React, { useState } from 'react';
import { ExternalLink, RefreshCw, Star } from 'lucide-react';
import { NeoLifeStore } from '../store/useStore';
import { Reveal } from './Motion';

interface ReviewsSectionProps {
  store: NeoLifeStore;
}

type ReviewFilter = 'all' | 'google' | 'store';

export const ReviewsSection: React.FC<ReviewsSectionProps> = ({ store }) => {
  const [filter, setFilter] = useState<ReviewFilter>('all');
  const [rating, setRating] = useState<number>(5);
  const [hoverRating, setHoverRating] = useState<number>(0);
  const [name, setName] = useState('');
  const [email, setEmail] = useState('');
  const [city, setCity] = useState('');
  const [productId, setProductId] = useState('');
  const [comment, setComment] = useState('');
  const [statusMsg, setStatusMsg] = useState<{ type: 'info' | 'error'; text: string } | null>(null);

  const googleData = store.googleReviews;
  const googleReviews = googleData.reviews;
  const storeReviews = store.storeReviews;
  const hasGoogle = googleReviews.length > 0;
  const hasStore = storeReviews.length > 0;
  const writeGoogleUrl = googleData.writeReviewUri || store.googleReviewUrl;

  const visibleGoogle = filter === 'all' || filter === 'google' ? googleReviews : [];
  const visibleStore = filter === 'all' || filter === 'store' ? storeReviews : [];

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    if (name.trim().length < 2) {
      setStatusMsg({ type: 'error', text: 'Please enter your full name.' });
      return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.trim())) {
      setStatusMsg({ type: 'error', text: 'Please enter a valid email address.' });
      return;
    }
    if (comment.trim().length < 15) {
      setStatusMsg({
        type: 'error',
        text: 'Please write at least 15 characters sharing your genuine experience.',
      });
      return;
    }

    // Do NOT fabricate or locally fake-persist unverified reviews pretending to be real WooCommerce/Google reviews.
    setStatusMsg({
      type: 'info',
      text: writeGoogleUrl
        ? 'Direct review submission runs securely through your live WordPress site (AJAX + moderation queue). You can post immediately on Google using the button on the left.'
        : 'Review submissions are processed securely on your live WordPress + WooCommerce site (Settings → NeoLives Google Reviews). Connect your Google Review URL in Admin to accept Google reviews directly here.',
    });
    store.showToast('Reviews publish through your live WordPress moderation queue');
  };

  return (
    <section id="customer-reviews" className="py-14 lg:py-20 bg-white border-t border-[var(--nl-border)]">
      <div className="nl-container px-4 sm:px-5">
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8">
          <Reveal direction="left">
            <div>
              <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-herbal)] mb-1">
                Verified Customer Feedback
              </div>
              <h2 className="font-heading text-2xl lg:text-3xl font-semibold text-[var(--nl-deep)]">
                Google & Store Reviews
              </h2>
              {googleData.userRatingCount > 0 && googleData.rating > 0 && (
                <div className="mt-3 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[var(--nl-ivory)] border border-[var(--nl-border)] text-sm text-[var(--nl-deep)]">
                  <svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true">
                    <path fill="#4285F4" d="M23.5 12.3c0-.8-.1-1.6-.2-2.3H12v4.4h6.5c-.3 1.5-1.1 2.7-2.4 3.6v3h3.9c2.3-2.1 3.5-5.2 3.5-8.7z" />
                    <path fill="#34A853" d="M12 24c3.2 0 6-1.1 8-2.9l-3.9-3c-1.1.7-2.5 1.2-4.1 1.2-3.2 0-5.8-2.1-6.8-5H1.2v3.1C3.2 21.4 7.3 24 12 24z" />
                    <path fill="#FBBC05" d="M5.2 14.3c-.2-.7-.4-1.5-.4-2.3s.2-1.6.4-2.3V6.6H1.2C.4 8.2 0 10.1 0 12s.4 3.8 1.2 5.4l4-3.1z" />
                    <path fill="#EA4335" d="M12 4.8c1.8 0 3.3.6 4.6 1.8l3.4-3.4C18 1.2 15.2 0 12 0 7.3 0 3.2 2.6 1.2 6.6l4 3.1c1-2.9 3.6-4.9 6.8-4.9z" />
                  </svg>
                  <strong className="tabular-nums">{googleData.rating.toFixed(1)}</strong>
                  <span className="inline-flex text-[var(--nl-gold)]" aria-hidden="true">
                    {Array.from({ length: Math.round(googleData.rating) }).map((_, i) => (
                      <Star key={i} className="w-3.5 h-3.5 fill-current" />
                    ))}
                  </span>
                  <span className="text-xs text-[var(--nl-muted)] tabular-nums">
                    ({googleData.userRatingCount} Google reviews)
                  </span>
                </div>
              )}
            </div>
          </Reveal>

          <Reveal direction="right">
            <div className="flex flex-wrap items-center gap-2.5">
              {writeGoogleUrl && (
                <a
                  href={writeGoogleUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[var(--nl-deep)] bg-white border border-[var(--nl-border)] nl-green-outline-btn nl-btn whitespace-nowrap"
                >
                  <span>Review on Google</span>
                  <ExternalLink className="w-3.5 h-3.5" />
                </a>
              )}
              <button
                type="button"
                onClick={() =>
                  document.getElementById('write-review')?.scrollIntoView({ behavior: 'smooth' })
                }
                className="px-4 py-2 text-xs font-semibold bg-[var(--nl-forest)] text-white nl-green-btn nl-btn whitespace-nowrap"
              >
                Write a Review
              </button>
            </div>
          </Reveal>
        </div>

        {hasGoogle && hasStore && (
          <div
            className="inline-flex flex-wrap gap-1 p-1 mb-6 bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-lg"
            role="tablist"
            aria-label="Filter reviews by source"
          >
            {(
              [
                ['all', 'All Verified'],
                ['google', 'Google Reviews'],
                ['store', 'Store Reviews'],
              ] as const
            ).map(([id, label]) => (
              <button
                key={id}
                type="button"
                role="tab"
                aria-selected={filter === id}
                onClick={() => setFilter(id)}
                className={`px-3.5 py-1.5 text-xs font-semibold rounded-md transition-colors ${
                  filter === id
                    ? 'bg-[var(--nl-emerald)] text-white'
                    : 'text-[var(--nl-muted)] hover:bg-[var(--nl-leaf-wash)] hover:text-[var(--nl-emerald)]'
                }`}
              >
                {label}
              </button>
            ))}
          </div>
        )}

        {hasGoogle || hasStore ? (
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            {visibleGoogle.map((rev, idx) => (
              <Reveal key={rev.id} direction={idx % 2 === 0 ? 'left' : 'right'} delay={idx * 80}>
                <blockquote className="nl-green-card p-6 h-full bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-xl flex flex-col justify-between gap-4">
                  <div className="space-y-3">
                    <div className="flex items-center justify-between gap-2">
                      <div
                        className="flex items-center gap-0.5 text-[var(--nl-gold)]"
                        aria-label={`${rev.rating} out of 5 stars`}
                      >
                        {[1, 2, 3, 4, 5].map((s) => (
                          <Star
                            key={s}
                            className={`w-4 h-4 ${s <= rev.rating ? 'fill-current' : 'opacity-25'}`}
                          />
                        ))}
                      </div>
                      <span className="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700">
                        Google
                      </span>
                    </div>
                    <p className="text-sm text-[var(--nl-text)] leading-relaxed">“{rev.text}”</p>
                  </div>
                  <footer className="flex items-center gap-2.5 text-xs text-[var(--nl-muted)]">
                    {rev.photoUri && (
                      <img
                        src={rev.photoUri}
                        alt=""
                        referrerPolicy="no-referrer"
                        className="w-8 h-8 rounded-full object-cover border border-[var(--nl-border)] shrink-0"
                      />
                    )}
                    <div className="min-w-0">
                      <strong className="text-[var(--nl-deep)] font-semibold">{rev.author}</strong>
                      {rev.relativeTime && <span> · {rev.relativeTime}</span>}
                      {rev.googleUri && (
                        <a
                          href={rev.googleUri}
                          target="_blank"
                          rel="noopener noreferrer"
                          className="block text-[var(--nl-forest)] hover:underline mt-0.5"
                        >
                          View on Google
                        </a>
                      )}
                    </div>
                  </footer>
                </blockquote>
              </Reveal>
            ))}

            {visibleStore.map((rev, idx) => (
              <Reveal key={rev.id} direction={idx % 2 === 0 ? 'up' : 'down'} delay={idx * 80}>
                <blockquote className="nl-green-card p-6 h-full bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-xl flex flex-col justify-between gap-4">
                  <div className="space-y-3">
                    <div className="flex items-center justify-between gap-2">
                      <div
                        className="flex items-center gap-0.5 text-[var(--nl-gold)]"
                        aria-label={`${rev.rating} out of 5 stars`}
                      >
                        {[1, 2, 3, 4, 5].map((s) => (
                          <Star
                            key={s}
                            className={`w-4 h-4 ${s <= rev.rating ? 'fill-current' : 'opacity-25'}`}
                          />
                        ))}
                      </div>
                      <span className="text-[11px] font-bold uppercase tracking-wider px-2.5 py-0.5 rounded-full bg-[var(--nl-leaf-wash)] text-[var(--nl-emerald)]">
                        {rev.verified ? 'Verified Buyer' : 'Store Review'}
                      </span>
                    </div>
                    <p className="text-sm text-[var(--nl-text)] leading-relaxed">“{rev.comment}”</p>
                  </div>
                  <footer className="text-xs text-[var(--nl-muted)]">
                    <strong className="text-[var(--nl-deep)] font-semibold">{rev.author}</strong>
                    {rev.date && <span> · {rev.date}</span>}
                    {rev.productName && <span> · {rev.productName}</span>}
                  </footer>
                </blockquote>
              </Reveal>
            ))}
          </div>
        ) : (
          <div className="bg-[var(--nl-ivory)] border border-dashed border-[var(--nl-forest)]/30 rounded-xl p-8 text-center space-y-3">
            <p className="text-sm font-semibold text-[var(--nl-deep)]">
              No fake or sample reviews displayed
            </p>
            <p className="text-xs text-[var(--nl-muted)] max-w-2xl mx-auto leading-relaxed">
              Live Google Business Reviews and approved WooCommerce product reviews load automatically from{' '}
              <span className="font-mono text-[var(--nl-deep)]">{store.storeUrl}</span> once configured under{' '}
              <strong>Settings → NeoLives Google Reviews</strong> in WordPress.
            </p>
            <div className="flex flex-wrap items-center justify-center gap-3 pt-1">
              <button
                type="button"
                onClick={() => void store.syncLiveCatalog()}
                className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold border border-[var(--nl-border)] bg-white text-[var(--nl-deep)] nl-green-outline-btn nl-btn"
              >
                <RefreshCw className="w-3.5 h-3.5" />
                <span>Refresh Live Reviews</span>
              </button>
            </div>
          </div>
        )}

        {/* Prominent Write a Review Section (Google + Store Review Form) */}
        <Reveal direction="up">
          <div
            id="write-review"
            className="mt-10 grid grid-cols-1 lg:grid-cols-12 rounded-xl overflow-hidden border border-[var(--nl-gold)]/35 shadow-md bg-[var(--nl-ivory)]"
          >
            <div
              className="lg:col-span-5 p-7 sm:p-9 text-white flex flex-col justify-center items-start gap-4"
              style={{
                background:
                  'radial-gradient(circle at 85% 15%, rgba(198,164,91,0.18), transparent 48%), linear-gradient(155deg, #05291E 0%, #073B2B 65%, #0C5138 100%)',
              }}
            >
              <span className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)]">
                Share Your Experience
              </span>
              <h3 className="font-heading text-2xl sm:text-3xl font-semibold text-white">
                Write a Review
              </h3>
              <p className="text-sm text-[#D2DDD3] leading-relaxed">
                Ordered from NeoLives Mart or visited our Udupi & Brahmavara wellness centers? Share genuine feedback on Google or for a WooCommerce product to help fellow customers.
              </p>

              {writeGoogleUrl ? (
                <a
                  href={writeGoogleUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold bg-[var(--nl-gold)] text-[#073B2B] hover:bg-[#D4B66E] nl-btn nl-btn-sheen transition-all"
                >
                  <span>Write a Review on Google</span>
                  <ExternalLink className="w-4 h-4" />
                </a>
              ) : (
                <div className="p-3.5 rounded-lg bg-white/10 border border-[var(--nl-gold)]/30 text-xs text-[#E7DEC6] leading-relaxed">
                  Configure your verified Google Business Review URL inside WordPress Admin (<strong>Settings → NeoLives Google Reviews</strong>) to activate the direct Google review button.
                </div>
              )}

              {googleData.googleMapsUri && (
                <a
                  href={googleData.googleMapsUri}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-xs font-semibold text-[var(--nl-gold)] hover:underline"
                >
                  See all reviews on Google Maps →
                </a>
              )}
            </div>

            <div className="lg:col-span-7 p-7 sm:p-9 bg-white">
              <form onSubmit={handleSubmit} className="space-y-4" noValidate>
                <div className="flex flex-wrap items-center gap-4">
                  <span className="text-xs font-bold text-[var(--nl-deep)]">Your Rating *</span>
                  <div className="inline-flex items-center gap-1" role="radiogroup" aria-label="Select star rating">
                    {[1, 2, 3, 4, 5].map((s) => {
                      const active = s <= (hoverRating || rating);
                      return (
                        <button
                          key={s}
                          type="button"
                          role="radio"
                          aria-checked={rating === s}
                          aria-label={`${s} star`}
                          onMouseEnter={() => setHoverRating(s)}
                          onMouseLeave={() => setHoverRating(0)}
                          onClick={() => setRating(s)}
                          className="p-0.5 transition-transform hover:scale-110"
                        >
                          <Star
                            className={`w-6 h-6 transition-colors ${
                              active ? 'text-[var(--nl-gold)] fill-[var(--nl-gold)]' : 'text-[#D3D7D0]'
                            }`}
                          />
                        </button>
                      );
                    })}
                  </div>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                  <label className="space-y-1 text-xs font-semibold text-[var(--nl-deep)]">
                    <span>Your Name *</span>
                    <input
                      type="text"
                      required
                      value={name}
                      onChange={(e) => setName(e.target.value)}
                      placeholder="Full name"
                      className="w-full px-3.5 py-2.5 text-sm font-normal bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-emerald)] focus:bg-white"
                    />
                  </label>
                  <label className="space-y-1 text-xs font-semibold text-[var(--nl-deep)]">
                    <span>Email Address *</span>
                    <input
                      type="email"
                      required
                      value={email}
                      onChange={(e) => setEmail(e.target.value)}
                      placeholder="Not published publicly"
                      className="w-full px-3.5 py-2.5 text-sm font-normal bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-emerald)] focus:bg-white"
                    />
                  </label>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                  <label className="space-y-1 text-xs font-semibold text-[var(--nl-deep)]">
                    <span>City (Optional)</span>
                    <input
                      type="text"
                      value={city}
                      onChange={(e) => setCity(e.target.value)}
                      placeholder="e.g. Udupi, Bengaluru"
                      className="w-full px-3.5 py-2.5 text-sm font-normal bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-emerald)] focus:bg-white"
                    />
                  </label>
                  <label className="space-y-1 text-xs font-semibold text-[var(--nl-deep)]">
                    <span>Product Reviewed</span>
                    <select
                      value={productId}
                      onChange={(e) => setProductId(e.target.value)}
                      className="w-full px-3.5 py-2.5 text-sm font-normal bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-emerald)] focus:bg-white"
                    >
                      <option value="">
                        {store.products.length > 0
                          ? 'Select a WooCommerce product…'
                          : 'General store experience (sync WC for products)'}
                      </option>
                      {store.products.map((p) => (
                        <option key={p.id} value={p.id}>
                          {p.name}
                        </option>
                      ))}
                    </select>
                  </label>
                </div>

                <label className="block space-y-1 text-xs font-semibold text-[var(--nl-deep)]">
                  <span>Your Review *</span>
                  <textarea
                    required
                    rows={3}
                    minLength={15}
                    value={comment}
                    onChange={(e) => setComment(e.target.value)}
                    placeholder="Share your honest experience (minimum 15 characters)…"
                    className="w-full px-3.5 py-2.5 text-sm font-normal bg-[var(--nl-ivory)] border border-[var(--nl-border)] nl-btn focus:outline-none focus:border-[var(--nl-emerald)] focus:bg-white"
                  />
                </label>

                <div className="flex flex-wrap items-center gap-4 pt-1">
                  <button
                    type="submit"
                    className="px-6 py-2.5 text-sm font-semibold bg-[var(--nl-forest)] text-white nl-green-btn nl-btn"
                  >
                    Submit Review
                  </button>
                  <span className="text-xs text-[var(--nl-muted)]">
                    Published after moderation on WordPress.
                  </span>
                </div>

                {statusMsg && (
                  <p
                    role="status"
                    className={`text-xs font-medium leading-relaxed ${
                      statusMsg.type === 'error' ? 'text-red-700' : 'text-[var(--nl-emerald)]'
                    }`}
                  >
                    {statusMsg.text}
                  </p>
                )}
              </form>
            </div>
          </div>
        </Reveal>
      </div>
    </section>
  );
};
