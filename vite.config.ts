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
      outDir: 'public/js',
      emptyOutDir: true,
      rollupOptions: {
        input: 'assets/js/main.tsx',
        output: {
          entryFileNames: 'main.js',
          // assetFileNames: '[name].[ext]',
        },
      },
    },

    server: {
      // Ensures assets resolve to the Vite server rather than the PHP host
      origin: 'http://localhost:5173',
      cors: true,
    },
})
