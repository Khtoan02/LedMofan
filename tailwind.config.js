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
          cyan: '#2DAFC9',       // Xanh dương kỹ thuật chủ đạo (Logo)
          cyanDark: '#1B7C91',   // Cyan trầm
          cyanLight: '#E6F7FA',  // Nền cyan siêu nhạt
          green: '#8CCA40',      // Xanh lá thương hiệu chủ đạo (Logo)
          greenDark: '#70A630',  // Xanh lá trầm
          greenLight: '#F2F9EC', // Nền xanh lá siêu nhạt
          red: '#C93345',        // Đỏ điểm nhấn phụ (Badge/Tag phụ)
          redLight: '#FDF2F4',   // Nền đỏ phụ siêu nhạt
          surface: '#FFFFFF',    // Nền card/panel sáng tinh khiết
          bg: '#F8FAFC',         // Nền trang sáng dịu
          ink: '#0F172A',        // Chữ tối đậm độ tương phản cao
          dark: '#0F172A',       // Màu tối chuẩn Slate-900
          darker: '#020617',
          muted: '#64748B',      // Chữ phụ Slate-500
          border: '#E2E8F0',     // Viền Slate-200
        },
        primary: {
          light: '#E6F7FA',
          DEFAULT: '#2DAFC9',    // Xanh dương chủ đạo
          dark: '#1B7C91',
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
          red: '#C93345',        // Đỏ điểm nhấn phụ
          dark: '#0F172A',
          text: '#0F172A',       // Chữ tối trên nền sáng
          muted: '#64748B',
          bg: '#F8FAFC',         // Nền giao diện sáng
          surface: '#FFFFFF',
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
