/** @type {import('tailwindcss').Config} */

// LED Mofan design tokens — light UI (2026 redesign).
// One family (Be Vietnam Pro), one accent (Mofan blue), one easing curve.
const font = ['"Be Vietnam Pro"', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'];

module.exports = {
  content: [
    "./*.php",
    "./app/**/*.php",
    "./page-templates/**/*.php",
    "./views/**/*.php",
    "./woocommerce/**/*.php",
    "./src/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        // ── New light UI tokens ─────────────────────────────
        ui: {
          bg: '#F4F6F9',        // page background
          surface: '#FFFFFF',   // cards
          soft: '#EEF2F6',      // image wells, inputs
          line: '#E3E8EF',      // hairlines
          ink: '#0B1220',       // primary text
          body: '#3A4556',      // body text
          muted: '#6B7588',     // secondary text
          night: '#0A0F1A',     // dark showcase sections
        },
        brand: {
          50: '#EEF9FE',
          100: '#E7F7FD',
          200: '#C4ECFA',
          300: '#7FD8F5',
          400: '#3FC5F0',
          500: '#13B5EA',       // Mofan blue (logo)
          600: '#0A9BD0',
          700: '#087CA8',
          DEFAULT: '#13B5EA',
          // legacy aliases still used by inner templates
          cyan: '#13B5EA',
          green: '#8DC63F',
          dark: '#0A192F',
          text: '#0F172A',
          muted: '#64748B',
          bg: '#F8FAFC',
        },
        leaf: '#8DC63F',        // small status accent only

        // ── Legacy tokens (inner templates, kept until migrated) ──
        mofan: {
          dark: '#0A192F',
          darker: '#060F1E',
          light: '#F8FAFC',
          cyan: '#13B5EA',
          cyanDark: '#0E93C0',
          green: '#8DC63F',
          greenDark: '#70A030',
          red: '#EF4444',
          surface: '#FFFFFF',
          ink: '#0F172A',
          muted: '#64748B',
        },
        primary: {
          light: '#42D0F5',
          DEFAULT: '#13B5EA',
          dark: '#0C8BA8',
        },
        accent: {
          cyan: '#13B5EA',
          green: '#8DC63F',
          border: '#13B5EA',
        },
      },
      fontFamily: {
        sans: font,
        body: font,
        heading: font,
        display: font,
        caption: font,
        mono: ['ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
      },
      fontSize: {
        // fluid display sizes: [size, line-height, letter-spacing]
        'display-xl': ['clamp(2.5rem, 1.6rem + 3.6vw, 4.5rem)', { lineHeight: '1.05', letterSpacing: '-0.035em' }],
        'display': ['clamp(2rem, 1.4rem + 2.4vw, 3.25rem)', { lineHeight: '1.1', letterSpacing: '-0.03em' }],
        'title': ['clamp(1.5rem, 1.2rem + 1.1vw, 2.125rem)', { lineHeight: '1.2', letterSpacing: '-0.02em' }],
      },
      maxWidth: {
        site: '1280px',
      },
      borderRadius: {
        '4xl': '2rem',
      },
      boxShadow: {
        soft: '0 1px 2px rgba(11,18,32,.04), 0 8px 24px -12px rgba(11,18,32,.10)',
        lift: '0 2px 4px rgba(11,18,32,.04), 0 24px 48px -20px rgba(11,18,32,.18)',
        glow: '0 12px 32px -12px rgba(19,181,234,.55)',
        'glow-cyan': '0 0 15px rgba(19, 181, 234, 0.4)',
        'glow-green': '0 0 15px rgba(141, 198, 63, 0.4)',
      },
      transitionTimingFunction: {
        out: 'cubic-bezier(.22,1,.36,1)',
      },
      transitionDuration: {
        250: '250ms',
        450: '450ms',
        700: '700ms',
      },
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ],
}
