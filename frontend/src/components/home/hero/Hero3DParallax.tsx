"use client";

import Image from "next/image";
import { useEffect, useRef, type ReactNode } from "react";

type ParallaxMotion = {
  /** Max mouse offset in % of the layer box (X, Y). */
  mouse: { x: number; y: number };
  /** Max scroll offset in % of the layer box (Y) at full hero scroll. */
  scroll: number;
};

const BACK_MOTION: ParallaxMotion = { mouse: { x: 0.6, y: 0.3 }, scroll: 1.2 };
const WORDMARK_MOTION: ParallaxMotion = {
  mouse: { x: 1.0, y: 0.4 },
  scroll: 1.6,
};
const MIDDLE_MOTION: ParallaxMotion = {
  mouse: { x: 1.4, y: 0.6 },
  scroll: 2.2,
};
const FRONT_MOTION: ParallaxMotion = {
  mouse: { x: 2.4, y: 1.0 },
  scroll: 3.2,
};

const MOTIONS: ParallaxMotion[] = [
  BACK_MOTION,
  WORDMARK_MOTION,
  MIDDLE_MOTION,
  FRONT_MOTION,
];

const BASE_SCALE = 1.1;
const STATIC_SCALE = 1.02;
const MAX_OFFSET = 3.5; // % — stays inside the 5% bleed created by scale(1.10)
const LERP = 0.08;
const SETTLE_EPSILON = 0.001;

const IMAGE_CLASS =
  "select-none object-cover object-[76%_bottom] lg:object-center";

const clamp = (value: number, min: number, max: number) =>
  Math.min(max, Math.max(min, value));

const toTransform = (x: number, y: number, scale: number) =>
  `translate3d(${x.toFixed(3)}%, ${y.toFixed(3)}%, 0) scale(${scale})`;

export function Hero3DParallax({ children }: { children: ReactNode }) {
  const sectionRef = useRef<HTMLElement>(null);
  const backRef = useRef<HTMLDivElement>(null);
  const wordmarkRef = useRef<HTMLDivElement>(null);
  const middleRef = useRef<HTMLDivElement>(null);
  const frontRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    const section = sectionRef.current;
    if (!section) return;

    const layerEls = [
      backRef.current,
      wordmarkRef.current,
      middleRef.current,
      frontRef.current,
    ];

    const reducedMotionQuery = window.matchMedia(
      "(prefers-reduced-motion: reduce)",
    );
    const coarsePointerQuery = window.matchMedia("(pointer: coarse)");

    const target = { mx: 0, my: 0, scroll: 0 };
    const current = MOTIONS.map(() => ({ x: 0, y: 0 }));

    let rafId = 0;
    let inView = true;
    let teardownMotion: (() => void) | null = null;

    const applyStatic = () => {
      layerEls.forEach((el, i) => {
        if (!el) return;
        // Keep wordmark unscaled so typography stays crisp in reduced motion
        el.style.transform =
          i === 1
            ? "translate3d(0, 0, 0)"
            : toTransform(0, 0, STATIC_SCALE);
      });
    };

    const computeTarget = (motion: ParallaxMotion) => ({
      x: clamp(target.mx * motion.mouse.x, -MAX_OFFSET, MAX_OFFSET),
      y: clamp(
        target.my * motion.mouse.y + target.scroll * motion.scroll,
        -MAX_OFFSET,
        MAX_OFFSET,
      ),
    });

    const tick = () => {
      rafId = 0;
      let moving = false;

      MOTIONS.forEach((motion, i) => {
        const el = layerEls[i];
        if (!el) return;
        const goal = computeTarget(motion);
        const pos = current[i];
        pos.x += (goal.x - pos.x) * LERP;
        pos.y += (goal.y - pos.y) * LERP;

        if (
          Math.abs(goal.x - pos.x) > SETTLE_EPSILON ||
          Math.abs(goal.y - pos.y) > SETTLE_EPSILON
        ) {
          moving = true;
        } else {
          pos.x = goal.x;
          pos.y = goal.y;
        }

        el.style.transform =
          i === 1
            ? `translate3d(${pos.x.toFixed(3)}%, ${pos.y.toFixed(3)}%, 0)`
            : toTransform(pos.x, pos.y, BASE_SCALE);
      });

      if (moving && inView) rafId = requestAnimationFrame(tick);
    };

    const requestTick = () => {
      if (!rafId && inView) rafId = requestAnimationFrame(tick);
    };

    const readScroll = () => {
      const rect = section.getBoundingClientRect();
      target.scroll = rect.height > 0 ? clamp(-rect.top / rect.height, 0, 1) : 0;
    };

    const onScroll = () => {
      readScroll();
      requestTick();
    };

    const onPointerMove = (event: PointerEvent) => {
      if (event.pointerType === "touch") return;
      const rect = section.getBoundingClientRect();
      if (rect.width === 0 || rect.height === 0) return;
      target.mx = clamp(((event.clientX - rect.left) / rect.width) * 2 - 1, -1, 1);
      target.my = clamp(((event.clientY - rect.top) / rect.height) * 2 - 1, -1, 1);
      requestTick();
    };

    const onPointerLeave = () => {
      target.mx = 0;
      target.my = 0;
      requestTick();
    };

    const startMotion = () => {
      const usePointer = !coarsePointerQuery.matches;

      readScroll();
      window.addEventListener("scroll", onScroll, { passive: true });
      window.addEventListener("resize", onScroll, { passive: true });
      if (usePointer) {
        window.addEventListener("pointermove", onPointerMove, { passive: true });
        document.documentElement.addEventListener("pointerleave", onPointerLeave);
      }

      const observer = new IntersectionObserver(
        ([entry]) => {
          inView = entry?.isIntersecting ?? true;
          if (inView) requestTick();
        },
        { threshold: 0 },
      );
      observer.observe(section);
      requestTick();

      return () => {
        window.removeEventListener("scroll", onScroll);
        window.removeEventListener("resize", onScroll);
        window.removeEventListener("pointermove", onPointerMove);
        document.documentElement.removeEventListener(
          "pointerleave",
          onPointerLeave,
        );
        observer.disconnect();
        if (rafId) cancelAnimationFrame(rafId);
        rafId = 0;
      };
    };

    const configure = () => {
      teardownMotion?.();
      teardownMotion = null;
      target.mx = 0;
      target.my = 0;

      if (reducedMotionQuery.matches) {
        current.forEach((pos) => {
          pos.x = 0;
          pos.y = 0;
        });
        applyStatic();
        return;
      }
      teardownMotion = startMotion();
    };

    configure();
    reducedMotionQuery.addEventListener("change", configure);
    coarsePointerQuery.addEventListener("change", configure);

    return () => {
      reducedMotionQuery.removeEventListener("change", configure);
      coarsePointerQuery.removeEventListener("change", configure);
      teardownMotion?.();
    };
  }, []);

  return (
    <section
      ref={sectionRef}
      className="relative isolate -mt-20 flex min-h-[max(680px,100svh)] w-full items-end overflow-hidden bg-[#9FC3E4]"
    >
      {/* Layer 0: Back sky, distant palms, paddy field */}
      <div
        ref={backRef}
        aria-hidden="true"
        className="absolute inset-0 z-0 will-change-transform"
        style={{ transform: toTransform(0, 0, BASE_SCALE) }}
      >
        <Image
          src="/images/hero/hero-back.webp"
          alt=""
          fill
          priority
          sizes="100vw"
          draggable={false}
          className={IMAGE_CLASS}
        />
      </div>

      {/* Layer 5: Oversized editorial wordmark layered behind the house roof */}
      <div
        ref={wordmarkRef}
        aria-hidden="true"
        className="pointer-events-none absolute inset-x-0 top-[11%] z-[5] flex flex-col items-center px-4 will-change-transform sm:top-[10%] lg:top-[9.5%]"
      >
        <p className="select-none whitespace-nowrap text-center font-heading text-[clamp(3.9rem,15.5vw,13.5rem)] font-black leading-[0.84] tracking-[-0.045em] text-white/95 drop-shadow-[0_4px_24px_rgba(12,48,88,0.12)]">
          WIN WIN
        </p>
        <div className="mt-2 flex items-center justify-center gap-2.5 sm:mt-2.5 sm:gap-4 lg:mt-3 lg:gap-5">
          <span className="h-[2px] w-7 rounded-full bg-white/95 sm:h-[3px] sm:w-16 lg:w-24" />
          <span className="pl-[0.34em] font-heading text-[clamp(0.75rem,2.6vw,2rem)] font-extrabold leading-none tracking-[0.34em] text-brand-red drop-shadow-[0_1px_12px_rgba(255,255,255,0.85)]">
            SOLUTIONS
          </span>
          <span className="h-[2px] w-7 rounded-full bg-white/95 sm:h-[3px] sm:w-16 lg:w-24" />
        </div>
      </div>

      {/* Layer 10: Middle house, palms behind roof, lawn (transparent WebP) */}
      <div
        ref={middleRef}
        className="absolute inset-0 z-10 will-change-transform"
        style={{ transform: toTransform(0, 0, BASE_SCALE) }}
      >
        <Image
          src="/images/hero/hero-middle.webp"
          alt="Modern two-storey tropical house with a stone-clad veranda, surrounded by coconut palms and a wide green lawn"
          fill
          priority
          sizes="100vw"
          draggable={false}
          className={IMAGE_CLASS}
        />
      </div>

      {/* Layer 20: Very subtle light-tinted readability fade (sky & house stay bright) */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 z-20"
      >
        {/* Desktop+: soft light horizontal fade solely on the left copy side */}
        <div
          className="absolute inset-0 hidden md:block"
          style={{
            background:
              "linear-gradient(90deg, rgba(255,255,255,0.82) 0%, rgba(255,255,255,0.58) 26%, rgba(255,255,255,0.22) 40%, rgba(255,255,255,0) 52%)",
          }}
        />
        {/* Mobile: keep top sky & red SOLUTIONS wordmark vivid, wash only below */}
        <div
          className="absolute inset-0 md:hidden"
          style={{
            background:
              "linear-gradient(180deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0) 28%, rgba(255,255,255,0.52) 52%, rgba(255,255,255,0.88) 78%, rgba(255,255,255,0.96) 100%)",
          }}
        />
        {/* Gentle bottom hairline edge transitioning cleanly into the white page */}
        <div className="absolute inset-x-0 bottom-0 h-16 bg-gradient-to-t from-white/55 to-transparent" />
      </div>

      {/* Layer 30: Front frangipani tree & tropical base foliage (transparent WebP) */}
      <div
        ref={frontRef}
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 z-30 will-change-transform"
        style={{ transform: toTransform(0, 0, BASE_SCALE) }}
      >
        <Image
          src="/images/hero/hero-front.webp"
          alt=""
          fill
          priority
          sizes="100vw"
          draggable={false}
          className={IMAGE_CLASS}
        />
      </div>

      {/* Mobile-only light contrast veil above front foliage so text stays crisp */}
      <div
        aria-hidden="true"
        className="pointer-events-none absolute inset-0 z-[35] md:hidden"
        style={{
          background:
            "linear-gradient(180deg, rgba(255,255,255,0) 32%, rgba(255,255,255,0.68) 66%, rgba(255,255,255,0.88) 100%)",
        }}
      />

      {/* Layer 40: Left-aligned crisp editorial hero content */}
      <div className="relative z-40 mx-auto w-full max-w-7xl px-4 pb-12 pt-44 sm:px-6 sm:pb-16 lg:px-8 lg:pb-16 lg:pt-56 [@media(min-width:1024px)_and_(max-height:800px)]:pb-10 [@media(min-width:1024px)_and_(max-height:800px)]:pt-44">
        <div className="max-w-md lg:max-w-[40%]">{children}</div>
      </div>
    </section>
  );
}
