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
          dark: '#0A192F',       // Nền xanh đen sâu (Navy Blue đậm thay vì đen/than)
          darker: '#060F1E',     // Navy sâu hơn
          light: '#F8FAFC',      // Nền trắng sáng
          cyan: '#13B5EA',       // Xanh dương sáng (từ logo)
          cyanDark: '#0E93C0',
          green: '#8DC63F',      // Xanh lá (từ logo)
          greenDark: '#70A030',
          red: '#EF4444',        // Đỏ (chỉ dùng cho alert/lỗi, không dùng làm nhận diện)
          surface: '#FFFFFF',
          ink: '#0F172A',        // Slate 900
          muted: '#64748B',      // Slate 500
        },
        primary: {
          light: '#42D0F5',
          DEFAULT: '#13B5EA',    // Xanh dương
          dark: '#0C8BA8',
        },
        accent: {
          cyan: '#13B5EA',
          green: '#8DC63F',
          border: '#13B5EA',
        },
        brand: {
          cyan: '#13B5EA',       
          green: '#8DC63F',      
          dark: '#0A192F',       
          text: '#0F172A',
          muted: '#64748B',
          bg: '#F8FAFC',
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
        'glow-cyan': '0 0 15px rgba(19, 181, 234, 0.4)',
        'glow-green': '0 0 15px rgba(141, 198, 63, 0.4)',
      }
    },
  },
  plugins: [
    require('@tailwindcss/typography'),
    require('@tailwindcss/aspect-ratio'),
  ],
}
