/** Rebuild CSS after editing views:
 *  npx tailwindcss@3 -c tailwind.config.js -i resources/css/app.css -o public/css/app.css --minify
 */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './public/js/*.js', './app/**/*.php', './config/*.php'],
  safelist: [
    'lg:grid-cols-1', 'lg:grid-cols-2', 'lg:grid-cols-3', 'lg:grid-cols-4', 'lg:grid-cols-5',
    { pattern: /^status-/ },
  ],
  theme: {
    extend: {
      colors: {
        brand: { DEFAULT: 'rgb(var(--brand) / <alpha-value>)', dark: 'rgb(var(--ink) / <alpha-value>)' },
        ink: { DEFAULT: 'rgb(var(--ink) / <alpha-value>)', 2: 'rgb(var(--ink-2) / <alpha-value>)' },
        mint: 'rgb(var(--mint) / <alpha-value>)',
        mist: '#F5F7FC',
        line: '#E2E6F0',
        body: '#0F1530',
        muted: '#5B6380',
      },
      fontFamily: {
        sans: ['"Instrument Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        display: ['"Bricolage Grotesque"', '"Instrument Sans"', 'ui-sans-serif', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 1px 2px rgb(15 21 48 / 0.04), 0 8px 24px -8px rgb(15 21 48 / 0.10)',
        lift: '0 2px 4px rgb(15 21 48 / 0.04), 0 24px 48px -16px rgb(15 21 48 / 0.22)',
        glow: '0 0 0 1px rgb(var(--brand) / 0.35), 0 12px 40px -12px rgb(var(--brand) / 0.55)',
      },
      keyframes: {
        shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
        pulseDot: { '0%,100%': { opacity: 1 }, '50%': { opacity: 0.35 } },
      },
      animation: {
        shimmer: 'shimmer 2.2s linear infinite',
        'pulse-dot': 'pulseDot 1.6s ease-in-out infinite',
      },
    },
  },
  plugins: [],
};
