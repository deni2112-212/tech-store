import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  // Репозиторій GitHub Pages: https://deni2112-212.github.io/tech-store/
  base: '/tech-store/',
  server: {
    proxy: {
      // Локально Vite передає API-запити PHP-серверу.
      '/api': {
        target: 'http://127.0.0.1:8000',
        changeOrigin: true
      }
    }
  }
})
