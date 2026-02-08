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
        brand: {
          red: "#eb1f27",
          yellow: "#fbed1c",
          blue: "#2caae1",
        },
      },
    },
  },
  plugins: [],
};
