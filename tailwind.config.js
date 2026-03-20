/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'espresso':    '#2C1810',
        'caramel':     '#C8956C',
        'cream':       '#F5E6D3',
        'warm-white':  '#FDFAF7',
        'warm-muted':  '#F0E8DF',
        'warm-gray':   '#7A6358',
        'coffee-light':'#D4A574',
      },
      fontFamily: {
        'sans': ['Noto Sans Thai', 'DM Sans', 'sans-serif'],
        'display': ['DM Sans', 'Noto Sans Thai', 'sans-serif'],
      },
      borderRadius: {
        'xl':  '16px',
        '2xl': '24px',
      },
      boxShadow: {
        'card': '0 2px 12px rgba(44, 24, 16, 0.08)',
        'card-hover': '0 8px 24px rgba(44, 24, 16, 0.12)',
        'btn':  '0 4px 16px rgba(200, 149, 108, 0.35)',
      },
    },
  },
  plugins: [],
}
