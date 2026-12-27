import React, { useEffect, useRef, useState } from 'react';
import { ChevronUp } from 'lucide-react';

export type RevealDirection = 'down' | 'up' | 'left' | 'right' | 'zoom' | 'flip';

interface RevealProps {
  children: React.ReactNode;
  direction?: RevealDirection;
  delay?: number;
  className?: string;
}

/**
 * Progressive scroll-reveal wrapper using IntersectionObserver.
 * Animates compositor-only properties (transform & opacity) and respects prefers-reduced-motion.
 */
export const Reveal: React.FC<RevealProps> = ({
  children,
  direction = 'down',
  delay = 0,
  className = '',
}) => {
  const ref = useRef<HTMLDivElement>(null);
  const [visible, setVisible] = useState(false);

  useEffect(() => {
    const el = ref.current;
    if (!el) return;

    const prefersReduced =
      typeof window !== 'undefined' &&
      window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
      setVisible(true);
      return;
    }

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            setVisible(true);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.04, rootMargin: '0px 0px -24px 0px' }
    );

    observer.observe(el);

    const raf = window.requestAnimationFrame(() => {
      const rect = el.getBoundingClientRect();
      if (rect.top < (window.innerHeight || 900) * 0.96 && rect.bottom > 0) {
        setVisible(true);
        observer.unobserve(el);
      }
    });

    return () => {
      window.cancelAnimationFrame(raf);
      observer.disconnect();
    };
  }, []);

  return (
    <div
      ref={ref}
      data-nl-reveal={direction}
      className={`nl-reveal ${visible ? 'is-visible' : ''} ${className}`}
      style={delay > 0 ? { transitionDelay: `${delay}ms` } : undefined}
    >
      {children}
    </div>
  );
};

/**
 * Gold scroll-reading progress bar pinned at the top edge of the sticky header.
 */
export const ScrollProgressBar: React.FC = () => {
  const barRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    let ticking = false;

    const update = () => {
      ticking = false;
      const scrollY = window.scrollY || 0;
      const docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const ratio = Math.min(1, Math.max(0, scrollY / docHeight));
      if (barRef.current) {
        barRef.current.style.transform = `scaleX(${ratio.toFixed(4)})`;
      }
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
    };
  }, []);

  return (
    <div
      ref={barRef}
      aria-hidden="true"
      className="nl-scroll-progress"
    />
  );
};

/**
 * Floating Return-to-Top button with live circular SVG scroll progress indicator.
 */
export const BackToTopRing: React.FC = () => {
  const [visible, setVisible] = useState(false);
  const ringRef = useRef<SVGCircleElement>(null);
  const circumference = 125.66;

  useEffect(() => {
    let ticking = false;

    const update = () => {
      ticking = false;
      const scrollY = window.scrollY || 0;
      const docHeight = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
      const ratio = Math.min(1, Math.max(0, scrollY / docHeight));
      setVisible(scrollY >= 380);
      if (ringRef.current) {
        ringRef.current.style.strokeDashoffset = (circumference * (1 - ratio)).toFixed(2);
      }
    };

    const onScroll = () => {
      if (!ticking) {
        ticking = true;
        window.requestAnimationFrame(update);
      }
    };

    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', onScroll, { passive: true });
    update();
    return () => {
      window.removeEventListener('scroll', onScroll);
      window.removeEventListener('resize', onScroll);
    };
  }, []);

  if (!visible) return null;

  return (
    <button
      type="button"
      onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}
      aria-label="Return to top"
      className="nl-back-to-top"
    >
      <svg className="nl-back-to-top__ring" width="46" height="46" viewBox="0 0 46 46" aria-hidden="true">
        <circle cx="23" cy="23" r="20" fill="none" stroke="rgba(198,164,91,0.25)" strokeWidth="2" />
        <circle
          ref={ringRef}
          cx="23"
          cy="23"
          r="20"
          fill="none"
          stroke="var(--nl-gold)"
          strokeWidth="2"
          strokeLinecap="round"
          strokeDasharray={circumference}
          strokeDashoffset={circumference}
        />
      </svg>
      <ChevronUp className="relative z-10 w-[18px] h-[18px]" strokeWidth={2.2} />
    </button>
  );
};
