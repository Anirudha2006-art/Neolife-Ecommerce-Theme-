import React, { useEffect, useMemo, useRef, useState } from 'react';
import {
  APIProvider,
  AdvancedMarker,
  InfoWindow,
  Map as GoogleMap,
  useMapsLibrary,
} from '@vis.gl/react-google-maps';
import {
  ChevronLeft,
  ChevronRight,
  Clock,
  ExternalLink,
  MapPin,
  Navigation,
  Phone,
  RefreshCw,
  Star,
  Camera,
  Maximize2,
  X,
} from 'lucide-react';
import { IMAGES } from '../data/catalog';
import { SafeImage } from './Shared';

interface CenterPhoto {
  uri: string;
  authorName: string;
  authorUri: string;
  isGoogle: boolean;
}

interface CenterPlaceData {
  displayName: string;
  formattedAddress: string;
  location: { lat: number; lng: number } | null;
  rating: number | null;
  userRatingCount: number | null;
  googleMapsUri: string;
  phone: string;
  openNow: boolean | null;
  weekdayDescriptions: string[];
  photos: CenterPhoto[];
}

interface CenterConfig {
  id: 'brahmavara' | 'udupi';
  label: string;
  shortTitle: string;
  query: string;
  fallbackImg: string;
  fallbackAlt: string;
  fallbackArea: string;
}

const CENTERS: CenterConfig[] = [
  {
    id: 'brahmavara',
    label: 'Brahmavara Center',
    shortTitle: 'Neolife Wellness Center — Brahmavara',
    query: 'Neolife Wellness Center Brahmavara Karnataka',
    fallbackImg: IMAGES.center,
    fallbackAlt: 'NeoLife Wellness Center Brahmavara coastal Karnataka sanctuary',
    fallbackArea: 'Varambally, Chanthar, Brahmavara, Udupi, Karnataka',
  },
  {
    id: 'udupi',
    label: 'Udupi Center',
    shortTitle: 'Neolife Wellness Center — Udupi',
    query: 'Neolife Wellness Center Udupi Karnataka',
    fallbackImg: IMAGES.wellnessConsultation,
    fallbackAlt: 'NeoLife Wellness Center Udupi consultation lounge',
    fallbackArea: 'Brahmagiri / Ambalapadi, Udupi, Karnataka',
  },
];

const DEFAULT_FALLBACK_CENTER = { lat: 13.4316, lng: 74.7421 };

function isQuotaError(err: unknown): boolean {
  const s = String(err ?? '');
  return (
    s.includes('RESOURCE_EXHAUSTED') ||
    s.includes('OVER_QUERY_LIMIT') ||
    s.includes('QuotaExceeded') ||
    s.includes('429')
  );
}

const PlacesCenterPanel: React.FC<{
  center: CenterConfig;
  cacheRef: React.MutableRefObject<Record<string, CenterPlaceData>>;
  onLoaded: (id: string, data: CenterPlaceData) => void;
}> = ({ center, cacheRef, onLoaded }) => {
  const placesLib = useMapsLibrary('places');
  const [data, setData] = useState<CenterPlaceData | null>(() => cacheRef.current[center.id] ?? null);
  const [loading, setLoading] = useState<boolean>(() => !cacheRef.current[center.id]);
  const [error, setError] = useState<string | null>(null);
  const [retryTick, setRetryTick] = useState(0);
  const [photoIdx, setPhotoIdx] = useState(0);
  const [infoOpen, setInfoOpen] = useState(false);
  const [lightboxOpen, setLightboxOpen] = useState(false);

  const inFlightRef = useRef<{ key: string; promise: Promise<void> } | null>(null);
  const lastFetchedKeyRef = useRef<string>('');
  const onLoadedRef = useRef(onLoaded);
  onLoadedRef.current = onLoaded;

  const requestKey = `${center.id}:${center.query}:${retryTick}`;

  useEffect(() => {
    setPhotoIdx(0);
    setInfoOpen(false);
    const cached = cacheRef.current[center.id];
    if (cached && retryTick === 0) {
      setData(cached);
      setLoading(false);
      setError(null);
      return;
    }
    if (!placesLib) return;
    if (lastFetchedKeyRef.current === requestKey) return;

    let cancelled = false;
    setLoading(true);
    setError(null);

    const runFetch = async () => {
      try {
        const { places } = await placesLib.Place.searchByText({
          textQuery: center.query,
          fields: [
            'displayName',
            'formattedAddress',
            'location',
            'rating',
            'userRatingCount',
            'googleMapsURI',
            'photos',
            'regularOpeningHours',
            'nationalPhoneNumber',
          ],
          language: 'en-IN',
          region: 'IN',
          maxResultCount: 1,
        });

        const place = places?.[0];
        if (!place) {
          if (!cancelled) {
            lastFetchedKeyRef.current = requestKey;
            setError('No matching Google Business listing returned for this query.');
            setLoading(false);
          }
          return;
        }

        const extractedPhotos: CenterPhoto[] = ((place.photos ?? []) as Array<{
          authorAttributions?: Array<{ displayName?: string; uri?: string }>;
          getURI: (opts: { maxWidthPx?: number; maxHeightPx?: number }) => string;
        }>)
          .slice(0, 6)
          .map((ph) => {
            const attr = ph.authorAttributions?.[0];
            let uri = '';
            try {
              uri = ph.getURI({ maxWidthPx: 1200, maxHeightPx: 900 });
            } catch {
              uri = '';
            }
            return {
              uri,
              authorName: attr?.displayName ?? 'Google Maps contributor',
              authorUri: attr?.uri ?? '',
              isGoogle: true,
            };
          })
          .filter((p: CenterPhoto) => Boolean(p.uri));

        const loc = place.location
          ? { lat: place.location.lat(), lng: place.location.lng() }
          : null;

        const nextData: CenterPlaceData = {
          displayName: place.displayName ?? center.shortTitle,
          formattedAddress: place.formattedAddress ?? center.fallbackArea,
          location: loc,
          rating: typeof place.rating === 'number' ? place.rating : null,
          userRatingCount: typeof place.userRatingCount === 'number' ? place.userRatingCount : null,
          googleMapsUri:
            place.googleMapsURI ??
            `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(center.query)}`,
          phone: place.nationalPhoneNumber ?? '',
          openNow: null,
          weekdayDescriptions: place.regularOpeningHours?.weekdayDescriptions ?? [],
          photos: extractedPhotos,
        };

        cacheRef.current[center.id] = nextData;
        onLoadedRef.current(center.id, nextData);

        if (!cancelled) {
          lastFetchedKeyRef.current = requestKey;
          setData(nextData);
          setLoading(false);
        }
      } catch (err) {
        if (isQuotaError(err)) {
          window.dispatchEvent(new CustomEvent('gmp-quota-exceeded'));
        }
        if (!cancelled) {
          lastFetchedKeyRef.current = requestKey;
          setError('Unable to load live Google listing right now.');
          setLoading(false);
        }
      }
    };

    if (!inFlightRef.current || inFlightRef.current.key !== requestKey) {
      inFlightRef.current = { key: requestKey, promise: runFetch() };
    }

    return () => {
      cancelled = true;
    };
  }, [center.fallbackArea, center.id, center.query, center.shortTitle, cacheRef, placesLib, requestKey]);

  const photos: CenterPhoto[] = useMemo(() => {
    if (data && data.photos.length > 0) return data.photos;
    return [
      {
        uri: center.fallbackImg,
        authorName: '',
        authorUri: '',
        isGoogle: false,
      },
    ];
  }, [center.fallbackImg, data]);

  const activePhoto = photos[Math.min(photoIdx, photos.length - 1)] ?? photos[0];
  const mapCenter = data?.location ?? DEFAULT_FALLBACK_CENTER;
  const directionsUrl = data?.location
    ? `https://www.google.com/maps/dir/?api=1&destination=${data.location.lat},${data.location.lng}`
    : `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(center.query)}`;

  useEffect(() => {
    if (!lightboxOpen) return;
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') setLightboxOpen(false);
      else if (e.key === 'ArrowRight') setPhotoIdx((i) => (i + 1) % photos.length);
      else if (e.key === 'ArrowLeft') setPhotoIdx((i) => (i - 1 + photos.length) % photos.length);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [lightboxOpen, photos.length]);

  return (
    <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
      {/* Left: Live Google Photo Stage */}
      <div className="lg:col-span-7 flex flex-col gap-3">
        <div className="relative aspect-[16/11] w-full rounded-xl overflow-hidden border border-[var(--nl-border)] bg-[#092C20] shadow-[0_18px_42px_rgba(7,59,43,0.14)] group">
          <SafeImage
            src={activePhoto.uri}
            alt={activePhoto.isGoogle ? `${data?.displayName ?? center.shortTitle} photo from Google Maps` : center.fallbackAlt}
            className="w-full h-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
          />

          {/* Top subtle status & zoom trigger */}
          <div className="absolute inset-x-0 top-0 p-3.5 sm:p-4 flex items-start justify-between gap-2 pointer-events-none">
            <span className="inline-flex items-center gap-1.5 px-2.5 py-1 rounded bg-[#05291E]/80 backdrop-blur-sm border border-[#C6A45B]/45 text-[10px] sm:text-[11px] font-semibold uppercase tracking-[0.14em] text-[#F2DFAA]">
              <Camera className="w-3.5 h-3.5 text-[#E2C785]" />
              <span>{activePhoto.isGoogle ? 'Google Maps Photo' : 'Editorial Sanctuary View'}</span>
            </span>
            <button
              type="button"
              onClick={() => setLightboxOpen(true)}
              aria-label="Expand photo"
              className="pointer-events-auto inline-flex items-center justify-center w-8 h-8 rounded bg-[#05291E]/75 backdrop-blur-sm border border-white/20 text-white hover:bg-[#0C5138] transition-colors"
            >
              <Maximize2 className="w-3.5 h-3.5" />
            </button>
          </div>

          {/* Prev/Next controls when multiple Google photos are available */}
          {photos.length > 1 && (
            <>
              <button
                type="button"
                onClick={() => setPhotoIdx((i) => (i - 1 + photos.length) % photos.length)}
                aria-label="Previous photo"
                className="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-[#05291E]/75 backdrop-blur-sm border border-white/25 text-white flex items-center justify-center hover:bg-[#0C5138] transition-colors"
              >
                <ChevronLeft className="w-4 h-4" />
              </button>
              <button
                type="button"
                onClick={() => setPhotoIdx((i) => (i + 1) % photos.length)}
                aria-label="Next photo"
                className="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-[#05291E]/75 backdrop-blur-sm border border-white/25 text-white flex items-center justify-center hover:bg-[#0C5138] transition-colors"
              >
                <ChevronRight className="w-4 h-4" />
              </button>
            </>
          )}

          {/* Bottom attribution scrim */}
          <div className="absolute inset-x-0 bottom-0 px-4 sm:px-5 pt-12 pb-3.5 bg-gradient-to-t from-[#05291E]/90 via-[#05291E]/45 to-transparent flex flex-wrap items-end justify-between gap-2 text-white">
            <div className="min-w-0">
              <strong className="block font-heading text-lg sm:text-xl font-semibold leading-tight truncate">
                {data?.displayName ?? center.shortTitle}
              </strong>
              {activePhoto.isGoogle && activePhoto.authorName && (
                <p className="text-[11px] text-[#DCECE3] mt-0.5 truncate">
                  Photo by{' '}
                  {activePhoto.authorUri ? (
                    <a
                      href={activePhoto.authorUri}
                      target="_blank"
                      rel="noopener noreferrer"
                      className="underline underline-offset-2 hover:text-[#E2C785]"
                    >
                      {activePhoto.authorName}
                    </a>
                  ) : (
                    activePhoto.authorName
                  )}{' '}
                  via Google Maps
                </p>
              )}
            </div>
            {photos.length > 1 && (
              <span className="text-[11px] font-mono text-[#E2C785] tabular-nums">
                {photoIdx + 1} / {photos.length}
              </span>
            )}
          </div>
        </div>

        {/* Thumbnail Strip */}
        {photos.length > 1 && (
          <div className="grid grid-cols-4 sm:grid-cols-6 gap-2">
            {photos.map((ph, idx) => (
              <button
                key={`${center.id}-ph-${idx}`}
                type="button"
                onClick={() => setPhotoIdx(idx)}
                className={`relative aspect-[4/3] rounded-md overflow-hidden border transition-all ${
                  idx === photoIdx
                    ? 'border-[var(--nl-gold)] ring-2 ring-[var(--nl-gold)]/45 shadow-sm'
                    : 'border-[var(--nl-border)] opacity-75 hover:opacity-100'
                }`}
              >
                <SafeImage src={ph.uri} alt={`Thumbnail ${idx + 1}`} className="w-full h-full object-cover" />
              </button>
            ))}
          </div>
        )}
      </div>

      {/* Right: Live Details + Interactive Google Map */}
      <div className="lg:col-span-5 flex flex-col gap-4">
        {/* Info Card */}
        <div className="bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-xl p-5 space-y-4">
          <div className="flex flex-wrap items-start justify-between gap-2">
            <div className="min-w-0">
              <div className="text-[10px] font-semibold uppercase tracking-[0.2em] text-[var(--nl-herbal)]">
                Wellness Sanctuary
              </div>
              <h3 className="font-heading text-2xl font-semibold text-[var(--nl-deep)] leading-tight mt-0.5">
                {data?.displayName ?? center.shortTitle}
              </h3>
            </div>
            {data?.rating !== null && data?.rating !== undefined && (
              <div className="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#073B2B] text-white rounded text-xs font-semibold tabular-nums shrink-0">
                <Star className="w-3.5 h-3.5 fill-[#E2C785] text-[#E2C785]" />
                <span>{data.rating.toFixed(1)}</span>
                {typeof data.userRatingCount === 'number' && data.userRatingCount > 0 && (
                  <span className="text-[#DCECE3] font-normal">({data.userRatingCount})</span>
                )}
              </div>
            )}
          </div>

          {loading && (
            <p className="text-xs text-[var(--nl-muted)] animate-pulse">
              Fetching live listing &amp; photos from Google Maps…
            </p>
          )}

          {error && (
            <div className="flex items-center justify-between gap-2 px-3 py-2 bg-amber-50 border border-amber-200 rounded text-xs text-amber-900">
              <span className="leading-snug">{error}</span>
              <button
                type="button"
                onClick={() => setRetryTick((t) => t + 1)}
                className="inline-flex items-center gap-1 font-semibold underline shrink-0"
              >
                <RefreshCw className="w-3 h-3" />
                Retry
              </button>
            </div>
          )}

          <div className="space-y-2.5 text-xs sm:text-[13px] text-[var(--nl-text)] border-t border-[var(--nl-border)] pt-3.5">
            <div className="flex items-start gap-2.5">
              <MapPin className="w-4 h-4 text-[var(--nl-forest)] shrink-0 mt-0.5" />
              <span className="leading-relaxed">
                {data?.formattedAddress ?? center.fallbackArea}
              </span>
            </div>
            {data?.phone && (
              <div className="flex items-center gap-2.5">
                <Phone className="w-4 h-4 text-[var(--nl-forest)] shrink-0" />
                <a
                  href={`tel:${data.phone.replace(/[^\d+]/g, '')}`}
                  className="font-medium text-[var(--nl-deep)] hover:underline tabular-nums"
                >
                  {data.phone}
                </a>
              </div>
            )}
            {data?.weekdayDescriptions && data.weekdayDescriptions.length > 0 && (
              <div className="flex items-start gap-2.5">
                <Clock className="w-4 h-4 text-[var(--nl-forest)] shrink-0 mt-0.5" />
                <div className="text-xs text-[var(--nl-muted)] leading-relaxed">
                  {data.weekdayDescriptions[0]}
                  {data.weekdayDescriptions.length > 1 && (
                    <span className="block text-[11px] opacity-80">
                      See full weekly hours on Google Maps
                    </span>
                  )}
                </div>
              </div>
            )}
          </div>

          <div className="flex flex-wrap gap-2.5 pt-1">
            <a
              href={directionsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn"
            >
              <Navigation className="w-3.5 h-3.5" />
              <span>Get Directions</span>
            </a>
            <a
              href={data?.googleMapsUri ?? directionsUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold bg-white border border-[var(--nl-border)] text-[var(--nl-deep)] hover:border-[var(--nl-forest)] nl-btn"
            >
              <ExternalLink className="w-3.5 h-3.5" />
              <span>Open in Google Maps</span>
            </a>
          </div>
        </div>

        {/* Interactive Google Map Card */}
        <div className="flex-1 min-h-[210px] rounded-xl overflow-hidden border border-[var(--nl-border)] shadow-sm relative">
          <GoogleMap
            key={center.id}
            mapId="DEMO_MAP_ID"
            internalUsageAttributionIds={['gmp_mcp_codeassist_v1_aistudio']}
            defaultCenter={mapCenter}
            center={mapCenter}
            defaultZoom={15}
            gestureHandling="cooperative"
            disableDefaultUI={false}
            style={{ width: '100%', height: '100%', minHeight: '210px' }}
          >
            <AdvancedMarker
              position={mapCenter}
              title={data?.displayName ?? center.shortTitle}
              onClick={() => setInfoOpen((v) => !v)}
            >
              <div className="flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#073B2B] text-white border-2 border-[#C6A45B] shadow-lg text-[11px] font-semibold whitespace-nowrap">
                <span className="w-2 h-2 rounded-full bg-[#E2C785]" />
                <span>{center.label}</span>
              </div>
            </AdvancedMarker>
            {infoOpen && (
              <InfoWindow position={mapCenter} onCloseClick={() => setInfoOpen(false)}>
                <div className="p-1 max-w-[210px] text-xs text-[#202720]">
                  <strong className="block font-semibold text-[#073B2B]">
                    {data?.displayName ?? center.shortTitle}
                  </strong>
                  <p className="mt-1 text-[11px] text-[#556157] leading-snug">
                    {data?.formattedAddress ?? center.fallbackArea}
                  </p>
                  <a
                    href={directionsUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-block mt-1.5 text-[11px] font-semibold text-[#0C5138] underline"
                  >
                    Directions →
                  </a>
                </div>
              </InfoWindow>
            )}
          </GoogleMap>
        </div>
      </div>

      {/* Lightbox Modal */}
      {lightboxOpen && (
        <div
          className="fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex items-center justify-center p-4"
          role="dialog"
          aria-modal="true"
          onClick={(e) => {
            if (e.target === e.currentTarget) setLightboxOpen(false);
          }}
        >
          <button
            type="button"
            onClick={() => setLightboxOpen(false)}
            aria-label="Close expanded photo"
            className="absolute top-4 right-4 w-10 h-10 rounded-full bg-white/15 text-white flex items-center justify-center hover:bg-white/25"
          >
            <X className="w-5 h-5" />
          </button>
          <div className="max-w-4xl w-full space-y-3">
            <img
              src={activePhoto.uri}
              alt={data?.displayName ?? center.shortTitle}
              className="w-full max-h-[80vh] object-contain rounded-lg mx-auto"
            />
            <div className="flex flex-wrap items-center justify-between gap-2 text-xs text-[#DCECE3]">
              <span>{data?.displayName ?? center.shortTitle}</span>
              {activePhoto.isGoogle && activePhoto.authorName && (
                <span>Photo by {activePhoto.authorName} · Google Maps</span>
              )}
            </div>
          </div>
        </div>
      )}
    </div>
  );
};

export const WellnessCentersShowcase: React.FC = () => {
  const apiKey = (import.meta.env.VITE_GOOGLE_MAPS_API_KEY as string | undefined) ?? '';
  const [activeId, setActiveId] = useState<'brahmavara' | 'udupi'>('brahmavara');
  const cacheRef = useRef<Record<string, CenterPlaceData>>({});
  const [, forceUpdate] = useState(0);

  const activeCenter = CENTERS.find((c) => c.id === activeId) ?? CENTERS[0];

  return (
    <section
      id="wellness-centers"
      className="bg-white border-t border-[var(--nl-border)] py-14 lg:py-20"
      aria-label="Neolife Wellness Centers"
    >
      <div className="nl-container px-4 sm:px-5 space-y-8">
        <div className="flex flex-col md:flex-row md:items-end justify-between gap-4">
          <div>
            <div className="nl-eyebrow-rule text-xs font-semibold uppercase tracking-[0.14em] text-[var(--nl-herbal)] mb-1.5">
              Visit Our Sanctuaries
            </div>
            <h2 className="font-heading text-3xl lg:text-[2.5rem] font-semibold text-[var(--nl-deep)] leading-tight">
              Neolife Wellness Centers
            </h2>
            <p className="text-sm text-[var(--nl-muted)] mt-1.5 max-w-xl leading-relaxed">
              Live photos, verified listing details, and directions from Google Maps for our coastal Karnataka Ayurveda centers.
            </p>
          </div>

          <div
            role="tablist"
            aria-label="Select wellness center"
            className="inline-flex p-1 bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-lg self-start md:self-auto"
          >
            {CENTERS.map((c) => {
              const selected = c.id === activeId;
              return (
                <button
                  key={c.id}
                  type="button"
                  role="tab"
                  aria-selected={selected}
                  onClick={() => setActiveId(c.id)}
                  className={`px-4 py-2 text-xs font-semibold rounded-md transition-all whitespace-nowrap ${
                    selected
                      ? 'bg-[var(--nl-deep)] text-white shadow-sm'
                      : 'text-[var(--nl-muted)] hover:text-[var(--nl-deep)]'
                  }`}
                >
                  {c.label}
                </button>
              );
            })}
          </div>
        </div>

        {apiKey ? (
          <APIProvider apiKey={apiKey} language="en-IN" region="IN">
            <PlacesCenterPanel
              center={activeCenter}
              cacheRef={cacheRef}
              onLoaded={() => forceUpdate((n) => n + 1)}
            />
          </APIProvider>
        ) : (
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div className="lg:col-span-7 aspect-[16/11] rounded-xl overflow-hidden border border-[var(--nl-border)]">
              <SafeImage
                src={activeCenter.fallbackImg}
                alt={activeCenter.fallbackAlt}
                className="w-full h-full object-cover"
              />
            </div>
            <div className="lg:col-span-5 bg-[var(--nl-ivory)] border border-[var(--nl-border)] rounded-xl p-6 flex flex-col justify-center gap-3">
              <h3 className="font-heading text-2xl font-semibold text-[var(--nl-deep)]">
                {activeCenter.shortTitle}
              </h3>
              <p className="text-sm text-[var(--nl-muted)] leading-relaxed">
                {activeCenter.fallbackArea}
              </p>
              <a
                href={`https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(activeCenter.query)}`}
                target="_blank"
                rel="noopener noreferrer"
                className="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-[var(--nl-forest)] hover:bg-[var(--nl-deep)] nl-btn self-start"
              >
                <ExternalLink className="w-3.5 h-3.5" />
                <span>View Photos on Google Maps</span>
              </a>
            </div>
          </div>
        )}
      </div>
    </section>
  );
};
