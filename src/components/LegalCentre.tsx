import React, { useMemo, useState } from 'react';
import { ArrowLeft, ChevronRight, FileText, Search, ShieldAlert } from 'lucide-react';
import { LEGAL_GROUPS, LEGAL_PAGES, LegalPageEntry } from '../data/legal';
import { AppRoute } from '../types';

function renderWithPlaceholders(text: string): React.ReactNode {
  const parts = text.split(/(\[[A-Z0-9_ ]+\])/g);
  return parts.map((part, idx) => {
    if (/^\[[A-Z0-9_ ]+\]$/.test(part)) {
      const label = part
        .slice(1, -1)
        .replace(/_/g, ' ')
        .toLowerCase()
        .replace(/\b\w/g, (c) => c.toUpperCase());
      return (
        <span key={idx} className="nl-placeholder">
          [{label}]
        </span>
      );
    }
    return <React.Fragment key={idx}>{part}</React.Fragment>;
  });
}

export const LegalCentrePage: React.FC<{
  onNavigate: (route: AppRoute, slug?: string) => void;
}> = ({ onNavigate }) => {
  const [query, setQuery] = useState('');

  const filteredGroups = useMemo(() => {
    const q = query.trim().toLowerCase();
    return LEGAL_GROUPS.map((group) => ({
      group,
      items: LEGAL_PAGES.filter(
        (p) =>
          p.group === group.key &&
          (!q ||
            p.title.toLowerCase().includes(q) ||
            p.excerpt.toLowerCase().includes(q) ||
            group.title.toLowerCase().includes(q))
      ),
    })).filter((g) => g.items.length > 0);
  }, [query]);

  return (
    <div>
      {/* Editorial Hero */}
      <section
        className="text-white py-12 lg:py-16 border-b border-[var(--nl-gold)]/25"
        style={{
          background:
            'radial-gradient(circle at 86% 18%, rgba(197,164,91,0.16), transparent 45%), linear-gradient(155deg, #0D3123 0%, #103B2B 60%, #134430 100%)',
        }}
      >
        <div className="nl-container px-5">
          <nav className="text-xs text-[#C2CDC3] mb-4 flex items-center gap-1.5" aria-label="Breadcrumb">
            <button type="button" onClick={() => onNavigate('home')} className="text-[var(--nl-gold)] hover:underline">
              Home
            </button>
            <ChevronRight className="w-3 h-3" />
            <span className="text-white/90">Legal & Policies</span>
          </nav>

          <div className="text-xs font-medium tracking-wider uppercase text-[var(--nl-gold)] mb-1.5">
            NEOLIVES WELLNESS CENTER PRIVATE LIMITED
          </div>
          <h1 className="font-heading text-3xl lg:text-5xl font-semibold text-white">Legal & Policies</h1>
          <p className="text-sm lg:text-base text-[#D3DCD3] max-w-2xl mt-3 leading-relaxed">
            Find company information, shopping terms, legal notices, Ayurvedic product guidance, and customer grievance procedures for NeoLives Mart (neolivesmart.store).
          </p>

          <div className="relative max-w-xl mt-6">
            <Search className="w-4 h-4 text-[var(--nl-forest)] absolute left-4 top-1/2 -translate-y-1/2" />
            <input
              type="search"
              value={query}
              onChange={(e) => setQuery(e.target.value)}
              placeholder="Search policies (e.g., refund, shipping, privacy, grievance, prescription)..."
              aria-label="Search policies"
              className="w-full pl-11 pr-4 py-3 text-sm rounded-full bg-white text-[var(--nl-deep)] border border-[var(--nl-gold)]/50 shadow-lg focus:outline-none focus:ring-2 focus:ring-[var(--nl-gold)]"
            />
          </div>
        </div>
      </section>

      <section className="nl-container px-5 py-12 lg:py-16 space-y-12">
        <div className="p-4 lg:p-5 rounded-md bg-[#FBF6E8] border border-[var(--nl-gold)]/60 border-l-4 border-l-[var(--nl-gold)] text-sm text-[#5B4312] flex items-start gap-3">
          <ShieldAlert className="w-5 h-5 shrink-0 mt-0.5 text-[#9E7519]" />
          <div>
            <strong>Draft Policy Centre Preview:</strong> Mirrors the 22 WordPress policy pages created under{' '}
            <em>Appearance → Legal & Policies</em> in <code>neolife-ayurveda.zip</code>. Replace highlighted placeholders with verified business details and obtain qualified Indian legal review before publishing.
          </div>
        </div>

        {filteredGroups.length === 0 ? (
          <div className="bg-white border border-dashed border-[var(--nl-forest)]/30 nl-card p-10 text-center text-sm text-[var(--nl-muted)]">
            No policies matched “{query}”. Try keywords like “refund”, “shipping”, “privacy”, or “Ayurvedic”.
          </div>
        ) : (
          filteredGroups.map(({ group, items }) => (
            <section key={group.key} className="space-y-5">
              <div>
                <h2 className="font-heading text-2xl font-semibold text-[var(--nl-deep)]">{group.title}</h2>
                <p className="text-sm text-[var(--nl-muted)] mt-1 max-w-2xl">{group.description}</p>
              </div>
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                {items.map((entry) => (
                  <button
                    key={entry.slug}
                    type="button"
                    onClick={() => onNavigate('legal', entry.slug)}
                    className="group text-left bg-white border border-[var(--nl-border)] nl-card p-5 flex flex-col gap-2.5 hover:border-[var(--nl-gold)] hover:shadow-md transition-all"
                  >
                    <div className="flex items-start justify-between gap-2">
                      <span className="font-heading text-[16px] font-semibold text-[var(--nl-deep)] group-hover:text-[var(--nl-forest)] transition-colors">
                        {entry.title}
                      </span>
                      {entry.reviewFlag && (
                        <span className="shrink-0 text-[10px] font-semibold px-2 py-0.5 rounded-full bg-[#FBF3D9] text-[#7C560D] border border-[var(--nl-gold)]/50">
                          Legal Review
                        </span>
                      )}
                    </div>
                    <span className="text-xs text-[var(--nl-muted)] leading-relaxed flex-1">{entry.excerpt}</span>
                    <span className="text-xs font-semibold text-[var(--nl-forest)] inline-flex items-center gap-1 pt-1">
                      Read policy <ChevronRight className="w-3.5 h-3.5" />
                    </span>
                  </button>
                ))}
              </div>
            </section>
          ))
        )}

        {/* Bottom Grievance Strip */}
        <div
          className="rounded-lg p-7 lg:p-9 text-white flex flex-col md:flex-row md:items-center justify-between gap-5 border border-[var(--nl-gold)]/30"
          style={{
            background: 'linear-gradient(155deg, #0D3123 0%, #103B2B 65%, #134430 100%)',
          }}
        >
          <div>
            <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)] mb-1">
              Grievance & Support
            </div>
            <h2 className="font-heading text-2xl font-semibold">Have a Question or Complaint?</h2>
            <p className="text-sm text-[#D2DDD3] mt-1">
              Grievance Officer and customer care particulars are editable in WordPress Admin under Appearance → Legal & Policies.
            </p>
          </div>
          <div className="flex flex-wrap gap-3 shrink-0">
            <button
              type="button"
              onClick={() => onNavigate('legal', 'contact-us')}
              className="px-5 py-2.5 text-sm font-semibold bg-[var(--nl-gold)] text-[#103B2B] hover:bg-[#d4b66e] nl-btn transition-colors"
            >
              Contact Us
            </button>
            <button
              type="button"
              onClick={() => onNavigate('legal', 'grievance-redressal-policy')}
              className="px-5 py-2.5 text-sm font-medium border border-white/35 text-white hover:border-white nl-btn transition-colors"
            >
              Grievance Policy
            </button>
          </div>
        </div>
      </section>
    </div>
  );
};

export const LegalPolicyPage: React.FC<{
  slug: string;
  onNavigate: (route: AppRoute, slug?: string) => void;
}> = ({ slug, onNavigate }) => {
  const entry: LegalPageEntry = LEGAL_PAGES.find((p) => p.slug === slug) ?? LEGAL_PAGES[0];
  const group = LEGAL_GROUPS.find((g) => g.key === entry.group) ?? LEGAL_GROUPS[0];
  const related = LEGAL_PAGES.filter((p) => p.group === entry.group && p.slug !== entry.slug).slice(0, 4);

  const sectionId = (heading: string, index: number) =>
    `sec-${heading
      .toLowerCase()
      .replace(/[^a-z0-9\s-]/g, '')
      .trim()
      .replace(/\s+/g, '-')
      .slice(0, 48) || index + 1}`;

  const jumpTo = (id: string) => {
    document.getElementById(id)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
  };

  return (
    <div>
      {/* Policy Hero Banner */}
      <section
        className="text-white py-12 lg:py-14 border-b border-[var(--nl-gold)]/25"
        style={{
          background:
            'radial-gradient(circle at 86% 18%, rgba(197,164,91,0.16), transparent 45%), linear-gradient(155deg, #0D3123 0%, #103B2B 60%, #134430 100%)',
        }}
      >
        <div className="nl-container px-5">
          <nav className="text-xs text-[#C2CDC3] mb-4 flex flex-wrap items-center gap-1.5" aria-label="Breadcrumb">
            <button type="button" onClick={() => onNavigate('home')} className="text-[var(--nl-gold)] hover:underline">
              Home
            </button>
            <ChevronRight className="w-3 h-3" />
            <button type="button" onClick={() => onNavigate('legal-centre')} className="text-[var(--nl-gold)] hover:underline">
              Legal & Policies
            </button>
            <ChevronRight className="w-3 h-3" />
            <span className="text-white/90">{entry.title}</span>
          </nav>

          <div className="text-xs font-medium uppercase tracking-wider text-[var(--nl-gold)] mb-1.5">
            {group.title}
          </div>
          <h1 className="font-heading text-3xl lg:text-4xl font-semibold text-white">{entry.title}</h1>
          <p className="text-sm lg:text-base text-[#D3DCD3] max-w-2xl mt-2.5 leading-relaxed">{entry.excerpt}</p>

          <div className="mt-4 flex flex-wrap items-center gap-2 text-xs text-[#CBD5CB]">
            <span>Last updated: Draft Preview</span>
            <span aria-hidden="true">·</span>
            <span>NEOLIVES WELLNESS CENTER PRIVATE LIMITED</span>
          </div>
        </div>
      </section>

      <section className="nl-container px-5 py-10 lg:py-14 space-y-8">
        <div className="p-4 rounded-md bg-[#FBF6E8] border border-[var(--nl-gold)]/60 border-l-4 border-l-[var(--nl-gold)] text-sm text-[#5B4312] flex items-start gap-3">
          <FileText className="w-4 h-4 shrink-0 mt-0.5 text-[#9E7519]" />
          <div>
            <strong>
              {entry.reviewFlag
                ? 'Draft Document — Professional Legal Review Required: '
                : 'Draft Document — Verification Required: '}
            </strong>
            Replace all highlighted placeholders with verified company details in WordPress Admin and have qualified Indian legal counsel review before publishing.
          </div>
        </div>

        {/* Mobile Collapsible TOC */}
        <details className="lg:hidden bg-white border border-[var(--nl-border)] nl-card p-4">
          <summary className="text-sm font-semibold text-[var(--nl-deep)] cursor-pointer">
            On this page (Table of Contents)
          </summary>
          <ul className="mt-3 space-y-2">
            {entry.sections.map((sec, idx) => (
              <li key={sec.heading}>
                <button
                  type="button"
                  onClick={() => jumpTo(sectionId(sec.heading, idx))}
                  className="text-left text-xs text-[var(--nl-forest)] hover:underline"
                >
                  {sec.heading}
                </button>
              </li>
            ))}
          </ul>
        </details>

        <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          {/* Sticky Desktop Sidebar */}
          <aside className="hidden lg:flex lg:col-span-3 lg:sticky lg:top-24 flex-col gap-5">
            <div className="bg-white border border-[var(--nl-border)] nl-card p-5">
              <div className="font-heading text-xs font-semibold uppercase tracking-wider text-[var(--nl-deep)] pb-2.5 mb-3 border-b border-[var(--nl-border)]">
                Contents
              </div>
              <ul className="space-y-2">
                {entry.sections.map((sec, idx) => (
                  <li key={sec.heading}>
                    <button
                      type="button"
                      onClick={() => jumpTo(sectionId(sec.heading, idx))}
                      className="text-left text-xs text-[var(--nl-muted)] hover:text-[var(--nl-forest)] border-l-2 border-transparent hover:border-[var(--nl-gold)] pl-2.5 py-0.5 transition-colors"
                    >
                      {sec.heading}
                    </button>
                  </li>
                ))}
              </ul>
            </div>

            <div className="bg-white border border-[var(--nl-border)] nl-card p-5 space-y-3">
              <div className="font-heading text-sm font-semibold text-[var(--nl-deep)]">Need Assistance?</div>
              <p className="text-xs text-[var(--nl-muted)] leading-relaxed">
                Questions about this policy or an active order? Reach our support team.
              </p>
              <button
                type="button"
                onClick={() => onNavigate('legal', 'contact-us')}
                className="w-full py-2 text-xs font-semibold bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
              >
                Contact Support
              </button>
              <button
                type="button"
                onClick={() => onNavigate('legal', 'grievance-redressal-policy')}
                className="w-full py-2 text-xs font-medium border border-[var(--nl-border)] text-[var(--nl-deep)] hover:border-[var(--nl-forest)] nl-btn"
              >
                Grievance Redressal
              </button>
            </div>
          </aside>

          {/* Policy Body */}
          <article className="lg:col-span-9 bg-white border border-[var(--nl-border)] nl-card p-6 lg:p-10 space-y-8">
            {entry.sections.map((sec, idx) => (
              <section key={sec.heading} id={sectionId(sec.heading, idx)} className="scroll-mt-24 space-y-3 max-w-[74ch]">
                <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)] pb-2 border-b border-[var(--nl-gold)]/30">
                  {sec.heading}
                </h2>
                {sec.paragraphs?.map((para, pIdx) => (
                  <p key={pIdx} className="text-[15px] text-[var(--nl-text)] leading-[1.75]">
                    {renderWithPlaceholders(para)}
                  </p>
                ))}
                {sec.bullets && (
                  <ul className="list-disc pl-5 space-y-2 text-[15px] text-[var(--nl-text)] leading-[1.7]">
                    {sec.bullets.map((b, bIdx) => (
                      <li key={bIdx}>{renderWithPlaceholders(b)}</li>
                    ))}
                  </ul>
                )}
              </section>
            ))}

            <footer className="pt-6 border-t border-[var(--nl-border)] flex flex-wrap items-center justify-between gap-3">
              <button
                type="button"
                onClick={() => onNavigate('legal-centre')}
                className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-medium border border-[var(--nl-border)] text-[var(--nl-deep)] hover:border-[var(--nl-forest)] nl-btn"
              >
                <ArrowLeft className="w-3.5 h-3.5" />
                <span>All Legal & Policies</span>
              </button>
              <button
                type="button"
                onClick={() => onNavigate('legal', 'contact-us')}
                className="px-4 py-2 text-xs font-semibold bg-[var(--nl-forest)] text-white hover:bg-[var(--nl-deep)] nl-btn"
              >
                Contact Support
              </button>
            </footer>
          </article>
        </div>

        {/* Related Policies */}
        {related.length > 0 && (
          <section className="pt-6 space-y-4">
            <h2 className="font-heading text-xl font-semibold text-[var(--nl-deep)]">More in {group.title}</h2>
            <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
              {related.map((r) => (
                <button
                  key={r.slug}
                  type="button"
                  onClick={() => onNavigate('legal', r.slug)}
                  className="text-left bg-white border border-[var(--nl-border)] nl-card p-4 hover:border-[var(--nl-gold)] transition-colors"
                >
                  <div className="font-heading text-sm font-semibold text-[var(--nl-deep)]">{r.title}</div>
                  <div className="text-xs text-[var(--nl-muted)] mt-1 line-clamp-2">{r.excerpt}</div>
                </button>
              ))}
            </div>
          </section>
        )}
      </section>
    </div>
  );
};
