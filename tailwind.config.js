/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./resources/views/**/*.blade.php', './public/assets/js/**/*.js', './app/Livewire/**/*.php', './vendor/livewire/livewire/src/Features/SupportPagination/views/tailwind.blade.php'],
  theme: {
    extend: {
      colors: {
        navy: { DEFAULT: '#001024', 950: '#000A18', 800: '#0A1F3A' },
        gold: { DEFAULT: '#DAAD55', light: '#F1D58E', dark: '#B8893A' },
        light: '#F0F5FA',
        slate: { DEFAULT: '#334155' },
      },
      fontFamily: {
        sans: ['Montserrat', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      maxWidth: { prose: '70ch', site: '1240px', 'site-xl': '1360px' },
      borderRadius: { card: '1.25rem' },
      boxShadow: {
        card: '0 1px 2px rgba(0,16,36,.04), 0 12px 32px -12px rgba(0,16,36,.14)',
        gold: '0 10px 30px -10px rgba(218,173,85,.55)',
      },
      keyframes: {
        marquee: { from: { transform: 'translateX(0)' }, to: { transform: 'translateX(-50%)' } },
        floaty: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-6px)' } },
        ping2: { '0%': { transform: 'scale(1)', opacity: '.6' }, '100%': { transform: 'scale(1.8)', opacity: '0' } },
      },
      animation: {
        marquee: 'marquee 38s linear infinite',
        floaty: 'floaty 5s ease-in-out infinite',
        ping2: 'ping2 2s cubic-bezier(0,0,.2,1) infinite',
      },
    },
  },
  plugins: [require('@tailwindcss/forms')],
};
