import react from '@vitejs/plugin-react';
import { defineConfig } from 'vite';
import liveReload from 'vite-plugin-live-reload';

// https://vite.dev/config/
export default defineConfig({
    plugins: [
        react(),
        liveReload([
            import.meta.dirname + '/templates/**/*.twig',
        ]),],
    publicDir: false,
    build: {
      outDir: 'public/build',
      emptyOutDir: true,
      rollupOptions: {
        input: {
          main: 'assets/js/main.tsx',
          style: 'assets/css/main.scss',
        },
        output: {
          entryFileNames: 'js/main.js',
          assetFileNames: (assetInfo) => {
            if (assetInfo.name && assetInfo.name.endsWith('.css')) {
              // Outputs dist/css/style.css
              return 'css/[name][extname]';
            }
            return 'assets/[name][extname]';
          },
        },
      },
    },

    server: {
      // Ensures assets resolve to the Vite server rather than the PHP host
      origin: 'http://localhost:5173',
      cors: true,
    },
})
