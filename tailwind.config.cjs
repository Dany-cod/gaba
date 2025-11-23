module.exports = {
  content: [
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './resources/css/**/*.css',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          50: '#f3f6fb',
          100: '#e8eef8',
          200: '#cddcf0',
          300: '#a9c6e8',
          400: '#6f9fe0',
          500: '#2546a9', // primary
          600: '#1f3a8a',
          700: '#172b67',
          800: '#0f1e45',
          900: '#08142b'
        }
      },
      borderRadius: {
        md: '0.6rem'
      }
    }
  },
  plugins: []
};
