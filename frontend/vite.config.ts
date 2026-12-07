import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

// The public site is rendered by Yii2; Vite only builds the assets.
// Entries are resolved on the PHP side through the generated manifest.
export default defineConfig({
  plugins: [vue()],
  base: '/dist/',
  build: {
    outDir: '../backend/web/dist',
    emptyOutDir: true,
    manifest: true,
    rollupOptions: {
      input: {
        site: 'src/site/main.ts',
      },
    },
  },
})
