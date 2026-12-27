import { useForm } from '@inertiajs/react'
import { Button } from './UI'
import { Search } from 'lucide-react'

export function SearchBar({ search, name, value, placeholder }) {
    return (
        <form className="finder" key={search + value}>
            {value && <input type="hidden" name={name} value={value} />}
            <input
                type="search"
                aria-label={placeholder}
                name="query"
                placeholder={placeholder}
                defaultValue={search}
            />
            <Button type="submit">
                <Search />
                Rechercher
            </Button>
        </form>
    )
}

function Field({ field, form }) {
    const [name, text, kind = 'text', optional = false, min] = field
    const Tag = Array.isArray(kind) ? 'select' : kind === 'textarea' ? 'textarea' : 'input'
    const error = form.errors[name]
    return (
        <label className={Tag === 'textarea' ? 'wide' : ''}>
            {text}
            {optional && ' (facultatif)'}
            <Tag
                name={name}
                min={min?.(form.data)}
                required={!optional}
                value={form.data[name]}
                aria-invalid={!!error}
                aria-describedby={error ? name + '-error' : undefined}
                type={Tag === 'input' ? kind : undefined}
                onChange={(event) => form.setData(name, event.target.value)}
            >
                {Tag === 'select' ? kind.map((option) => <option key={option}>{option}</option>) : undefined}
            </Tag>
            {error && (
                <span role="alert" id={name + '-error'}>
                    {error}
                </span>
            )}
        </label>
    )
}

export function EditForm({
    groups,
    initial,
    target,
    cancel,
    preview,
    create = false,
    label = 'Enregistrer',
}) {
    const fields = groups.flatMap((group) => group.fields)
    const form = useForm(Object.fromEntries(fields.map(([name]) => [name, initial[name] ?? ''])))
    function submit(event) {
        event.preventDefault()
        form.submit(create ? 'post' : 'put', target, {
            onError: () =>
                requestAnimationFrame(() => document.querySelector('[aria-invalid=true]')?.focus()),
        })
    }
    return (
        <form className="editFlow" onSubmit={submit} aria-busy={form.processing}>
            {preview?.(form.data)}
            {groups.map(({ title, fields }) => (
                <section key={title} className="sheet" aria-label={title}>
                    <h2>{title}</h2>
                    <div className="editor">
                        {fields.map((field) => (
                            <Field key={field[0]} field={field} form={form} />
                        ))}
                    </div>
                </section>
            ))}
            <div className="actions">
                <Button type="submit" disabled={form.processing}>
                    {form.processing ? 'Enregistrement…' : label}
                </Button>
                <Button href={cancel} variant="quiet">
                    Annuler
                </Button>
            </div>
        </form>
    )
}

export function Details({ fields, values }) {
    return (
        <dl>
            {fields.map(([key, label]) => (
                <div key={key}>
                    <dt>{label}</dt>
                    <dd>{values?.[key] || 'Non renseigné'}</dd>
                </div>
            ))}
        </dl>
    )
}
