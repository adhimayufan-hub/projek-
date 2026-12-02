/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        maroon: { DEFAULT: '#6B1D22', hover: '#521518' },
        cream: '#FDF8F0',
        'dark-brown': '#2C1E16',
        'light-brown': '#8B6E5A',
        gold: '#D4AF37',
      },
      fontFamily: {
        'playfair': ['"Playfair Display"', 'serif'],
        'poppins': ['"Poppins"', 'sans-serif'],
      }
    },
  },
  plugins: [],
}