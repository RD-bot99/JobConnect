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

export function EditForm({ fields, initial, target, create = false, label = 'Enregistrer' }) {
    const form = useForm(Object.fromEntries(fields.map(([name]) => [name, initial[name] ?? ''])))
    function submit(event) {
        event.preventDefault()
        form.submit(create ? 'post' : 'put', target, {
            onError: () => document.querySelector('[aria-invalid=true]')?.focus(),
        })
    }
    return (
        <form className="sheet editor" onSubmit={submit}>
            {fields.map(([name, text, kind = 'text', optional = false]) => {
                const Tag = Array.isArray(kind) ? 'select' : kind === 'textarea' ? 'textarea' : 'input'
                return (
                    <label key={name} className={Tag === 'textarea' ? 'wide' : ''}>
                        {text}
                        {optional ? ' (facultatif)' : ''}
                        <Tag
                            name={name}
                            required={!optional}
                            value={form.data[name]}
                            aria-invalid={!!form.errors[name]}
                            type={Tag === 'input' ? kind : undefined}
                            onChange={(event) => form.setData(name, event.target.value)}
                        >
                            {Tag === 'select'
                                ? kind.map((option) => <option key={option}>{option}</option>)
                                : undefined}
                        </Tag>
                        {form.errors[name] && <span role="alert">{form.errors[name]}</span>}
                    </label>
                )
            })}
            <div className="actions wide">
                <Button type="submit" disabled={form.processing}>
                    {form.processing ? 'Enregistrement…' : label}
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
