import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  plugins: [vue()],
  // Залишаємо відносний шлях для GitHub Pages.
  base: './',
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
