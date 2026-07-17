import { defineConfig } from 'vite'
import react from '@vitejs/plugin-react'

export default defineConfig({
  plugins: [react()],
  server: {
    port: 5173,
   // strictPort: true, // Force le port 5173, même s'il est occupé
  },
  build: {
    outDir: 'dist', // Dossier de sortie pour les fichiers construits
    sourcemap: false, // Génère des fichiers source map pour le débogage
  },
})