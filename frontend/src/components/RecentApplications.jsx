import { usePage } from '@inertiajs/react'
import { useEffect, useState } from 'react'
import { ApplicationRows } from './Management'

export default function RecentApplications() {
    const { version } = usePage()
    const [items, setItems] = useState(null)
    const [failed, setFailed] = useState(false)

    useEffect(() => {
        const controller = new AbortController()
        // Réutilise la liste autorisée par Laravel sans charger les CV.
        async function load() {
            try {
                const response = await fetch('/recruiter/candidatures', {
                    headers: {
                        'X-Inertia': 'true',
                        'X-Inertia-Version': version ?? '',
                        'X-Inertia-Partial-Component': 'Applications/Index',
                        'X-Inertia-Partial-Data': 'applications',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                    cache: 'no-store',
                })
                if (!response.ok) throw new Error('Réponse inattendue')
                const page = await response.json()
                setItems(page.props.applications.data.slice(0, 3))
            } catch {
                if (!controller.signal.aborted) setFailed(true)
            }
        }
        load()
        return () => controller.abort()
    }, [version])

    if (failed) return <p role="alert">Aperçu indisponible. Ouvrez la liste des candidatures.</p>
    if (!items) return <p role="status">Chargement des candidatures…</p>
    return <ApplicationRows applications={items} />
}
