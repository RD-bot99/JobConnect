import { useForm } from '@inertiajs/react'
import { UploadCloud } from 'lucide-react'
import { Button } from './UI'

export default function Apply({ job }) {
    const form = useForm({ cv: null, motivation: '' })
    const tooLarge = form.data.cv?.size > 5 * 1024 * 1024
    function submit(event) {
        event.preventDefault()
        if (!tooLarge)
            form.post('/candidate/offres/' + job.id + '/postuler', {
                forceFormData: true,
                preserveScroll: true,
            })
    }
    return (
        <form className="apply" onSubmit={submit}>
            <h2>Ma candidature</h2>
            <label className="upload">
                <UploadCloud />
                CV au format PDF · 5 Mo maximum
                <input
                    name="cv"
                    type="file"
                    required
                    aria-invalid={!!(tooLarge || form.errors.cv)}
                    accept=".pdf,application/pdf"
                    onChange={(e) => {
                        form.clearErrors('cv')
                        form.setData('cv', e.target.files[0] || null)
                    }}
                />
                {form.data.cv && (
                    <small>
                        {form.data.cv.name} · {Math.ceil(form.data.cv.size / 1024)} Ko
                    </small>
                )}
            </label>
            {(tooLarge || form.errors.cv) && (
                <p role="alert">{tooLarge ? 'Le PDF dépasse 5 Mo.' : form.errors.cv}</p>
            )}
            <label>
                Motivation (facultatif)
                <textarea
                    name="motivation"
                    maxLength={3000}
                    value={form.data.motivation}
                    onChange={(e) => form.setData('motivation', e.target.value)}
                />
            </label>
            {form.errors.motivation && <p role="alert">{form.errors.motivation}</p>}
            {form.progress && (
                <progress aria-label="Envoi du CV" max="100" value={form.progress.percentage} />
            )}
            <Button disabled={tooLarge || form.processing} type="submit">
                {form.processing ? 'Envoi…' : 'Envoyer ma candidature'}
            </Button>
        </form>
    )
}
