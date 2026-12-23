import { createInertiaApp } from '@inertiajs/react'
import { createRoot } from 'react-dom/client'
import '@fontsource-variable/plus-jakarta-sans'
import './styles/app.css'
import './styles/home.css'
import './styles/workspace.css'

const pages = import.meta.glob('./pages/**/*.jsx')

createInertiaApp({
    title: (title) => title + ' · JobConnect',
    resolve: (name) => pages['./pages/' + name + '.jsx'](),
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />)
    },
    progress: { color: '#5146e5' },
})
