"use client";

import { useEffect, useRef } from "react";

export function CursorGlow() {
  const glowRef = useRef<HTMLDivElement>(null);

  useEffect(() => {
    if (typeof window === "undefined") return;
    if (!window.matchMedia("(pointer: fine)").matches) return;

    const handleMove = (event: MouseEvent) => {
      if (!glowRef.current) return;
      glowRef.current.style.transform = `translate3d(${event.clientX - 240}px, ${event.clientY - 240}px, 0)`;
    };

    window.addEventListener("mousemove", handleMove, { passive: true });
    return () => window.removeEventListener("mousemove", handleMove);
  }, []);

  return (
    <div
      ref={glowRef}
      aria-hidden="true"
      className="pointer-events-none fixed left-0 top-0 z-40 hidden h-[480px] w-[480px] rounded-full opacity-60 transition-transform duration-150 ease-out md:block"
      style={{
        background:
          "radial-gradient(circle, rgba(229, 57, 53, 0.08) 0%, transparent 70%)",
        willChange: "transform",
      }}
    />
  );
}
