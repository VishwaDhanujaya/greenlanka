/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./**/*.php"],
  theme: {
    extend: {
      colors: {
        brand: {
          light: '#f4f9f4',
          subtle: '#e7f1e7',
          surface: '#eaefe8',    // Unified alternating section separating background (darker tone)
          cream: '#f5f2e9',      // Header & warm page backdrop
          accent: '#4e9f3d',     // bright green accent
          primary: '#2c5e3b',    // main brand dark green
          dark: '#142d1d',       // deep forest color
          gold: '#e2b13c',       // yellow-gold accent for icons/dividers
        }
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
        display: ['"Cinzel"', 'serif'],
        accent: ['"Playfair Display"', 'serif'],
      },
      animation: {
        'fade-in': 'fadeIn 0.5s ease-out forwards',
        'slide-up': 'slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards',
      },
      keyframes: {
        fadeIn: {
          '0%': { opacity: '0' },
          '100%': { opacity: '1' },
        },
        slideUp: {
          '0%': { transform: 'translateY(20px)', opacity: '0' },
          '100%': { transform: 'translateY(0)', opacity: '1' },
        }
      }
    },
  },
  plugins: [],
}
