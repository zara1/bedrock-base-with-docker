import { defineConfig } from 'vite';
import tailwindcss from '@tailwindcss/vite';
import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

export default defineConfig({
  base: '/app/themes/toutpourvostravaux/public/build/',
  plugins: [
    tailwindcss(),
    wordpressPlugin(),
    wordpressThemeJson({
      disableTailwindColors: false,
      disableTailwindFonts: false,
      disableTailwindFontSizes: false,
    }),
  ],
  build: {
    outDir: 'public/build',
    manifest: 'manifest.json',
    emptyOutDir: true,
    rollupOptions: {
      input: [
        'resources/js/app.js',
        'resources/css/app.css',
        'resources/css/editor.css',
        'resources/js/editor.js',
      ],
    },
  },
  publicDir: 'public',
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },
});
