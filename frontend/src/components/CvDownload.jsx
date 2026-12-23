import { useState } from 'react'
import { Download } from 'lucide-react'
import { Button } from './UI'

export default function CvDownload({ url }) {
    const [busy, setBusy] = useState(false)
    const [error, setError] = useState('')

    async function download(event) {
        event.preventDefault()
        if (busy) return
        setBusy(true)
        setError('')
        try {
            const response = await fetch(url, {
                credentials: 'same-origin',
                cache: 'no-store',
                headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/pdf' },
            })
            if (!response.ok || !response.headers.get('content-type')?.startsWith('application/pdf')) {
                setError(response.status === 404 ? 'Le CV est introuvable.' : 'Accès au CV indisponible. Vérifiez votre connexion au compte.')
                return
            }
            const file = URL.createObjectURL(await response.blob())
            const link = document.createElement('a')
            link.href = file
            link.download = response.headers.get('content-disposition')?.match(/filename="?([\w-]+\.pdf)/i)?.[1] || 'CV.pdf'
            document.body.append(link)
            link.click()
            link.remove()
            setTimeout(() => URL.revokeObjectURL(file), 30000)
        } catch {
            setError('Le téléchargement a échoué. Réessayez dans un instant.')
        } finally {
            setBusy(false)
        }
    }

    return <>
        <Button href={url} onClick={download} aria-disabled={busy} download>
            <Download />{busy ? 'Téléchargement…' : 'Télécharger le CV'}
        </Button>
        {error && <p role="alert">{error}</p>}
    </>
}
