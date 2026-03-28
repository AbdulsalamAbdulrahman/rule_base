/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php",
    "./**/*.html",
    "./js/**/*.js"
  ],
  // In v4+, colors should be defined in CSS using @theme directive
  // This config is kept minimal for compatibility
  theme: {
    extend: {
      // Legacy fallback colors (v4+ uses @theme in CSS)
      colors: {
        'primary': '#02923D',
        'danger': '#D9241A', 
        'warning': '#F9F50C',
        'dark': '#004026',
        'secondary': '#039343',
      }
    },
  },
  plugins: [],
}
