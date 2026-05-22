/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.{astro,html,js,ts,jsx,tsx}"],
  theme: {
    extend: {
      colors: {
        primary: '#EFEFEF',     
        accent: '#FFEE8C', 
        secondary: '#d5d5d5',
        primary_dark : '#1D1C1A',
        secondary_dark: '#4A4744',
        accent_dark: '#480ead',
        accent_purple: '#8447ee',
        bg2: '#f3f4f7' 
      },
    },
  },
  plugins: [],
};
