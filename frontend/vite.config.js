import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'

export default defineConfig({
    plugins: [
        laravel({
            input: ['src/app.jsx'],
            publicDirectory: '../backend/public',
            refresh: ['../backend/resources/views/**/*.blade.php', '../backend/routes/**/*.php'],
        }),
        react(),
        tailwindcss(),
    ],
    build: { emptyOutDir: true },
})
