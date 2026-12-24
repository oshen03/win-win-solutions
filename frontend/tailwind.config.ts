import type { Config } from "tailwindcss";

const config: Config = {
  content: [
    "./src/pages/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/components/**/*.{js,ts,jsx,tsx,mdx}",
    "./src/app/**/*.{js,ts,jsx,tsx,mdx}",
  ],
  theme: {
    extend: {
      colors: {
        canvas: {
          DEFAULT: "#06080f",
          surface: "#0d1117",
          elevated: "#161b22",
          card: "#111827",
        },
        brand: {
          red: "#CB2C2D",
          redDark: "#AD2223",
          redDeep: "#8F1B1C",
          gold: "#FFB300",
        },
        surface: {
          light: "#FFFFFF",
          muted: "#F6F6F5",
        },
        ink: {
          primary: "#f0f4f8",
          secondary: "#c9d1d9",
          muted: "#8b949e",
          dark: "#0B0B0B",
          charcoal: "#525252",
        },
        line: {
          DEFAULT: "#30363d",
          subtle: "rgba(255, 255, 255, 0.08)",
        },
      },
      fontFamily: {
        sans: ["var(--font-plus-jakarta)", "system-ui", "sans-serif"],
        heading: ["var(--font-montserrat)", "system-ui", "sans-serif"],
        serif: ["var(--font-instrument-serif)", "Georgia", "serif"],
      },
      boxShadow: {
        card: "0 8px 32px rgba(0, 0, 0, 0.45)",
        glow: "0 0 40px rgba(229, 57, 53, 0.25)",
      },
      keyframes: {
        spinSlow: {
          to: { transform: "rotate(360deg)" },
        },
        floatOrb: {
          "0%, 100%": { transform: "translate(0, 0) scale(1)" },
          "50%": { transform: "translate(24px, -28px) scale(1.06)" },
        },
      },
      animation: {
        "spin-slow": "spinSlow 30s linear infinite",
        "spin-reverse": "spinSlow 24s linear infinite reverse",
        "float-orb": "floatOrb 12s ease-in-out infinite",
      },
    },
  },
  plugins: [],
};

export default config;
