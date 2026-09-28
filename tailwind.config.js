/** @type {import('tailwindcss').Config} */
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
        mofan: {
          dark: '#111B24',       // Nền than đậm chủ đạo
          darker: '#0B1219',     // Nền than sâu
          light: '#F6F8F7',      // Nền trắng ngà ứng dụng
          cyan: '#2DAFC9',       // Xanh lam dẫn đường
          cyanDark: '#208A9F',
          green: '#8CCA40',      // Xanh lá nhận diện thương hiệu
          greenDark: '#70A630',
          red: '#C93345',        // Đỏ điểm nhấn vi mô (badge/alert)
          surface: '#F6F8F7',
          ink: '#0F1720',
          muted: '#64748B',
        },
        primary: {
          light: '#38C0DB',      // Cyan sáng
          DEFAULT: '#2DAFC9',    // Xanh lam chủ đạo
          dark: '#1B7C91',       // Cyan trầm
        },
        accent: {
          cyan: '#2DAFC9',
          green: '#8CCA40',
          red: '#C93345',
          border: '#2DAFC9',
        },
        brand: {
          cyan: '#2DAFC9',       // Xanh lam logo
          green: '#8CCA40',      // Xanh lá MOFAN
          red: '#C93345',        // Đỏ tagline LED DISPLAY SOLUTIONS
          dark: '#111B24',       // Than đậm B2B
          text: '#111B24',
          muted: '#64748B',
          bg: '#F6F8F7',
        }
      },
      fontFamily: {
        sans: ['var(--font-body)', 'Be Vietnam Pro', 'sans-serif'],
        body: ['var(--font-body)', 'Be Vietnam Pro', 'sans-serif'],
        heading: ['var(--font-heading)', 'Barlow Condensed', 'Outfit', 'sans-serif'],
        display: ['var(--font-display)', 'Barlow Condensed', 'Outfit', 'sans-serif'],
        caption: ['var(--font-caption)', 'Be Vietnam Pro', 'sans-serif'],
        mono: ['var(--font-mono)', 'ui-monospace', 'monospace'],
      },
      boxShadow: {
        'glow-cyan': '0 0 15px rgba(45, 175, 201, 0.4)',
        'glow-green': '0 0 15px rgba(140, 202, 64, 0.4)',
      }
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ],
}
