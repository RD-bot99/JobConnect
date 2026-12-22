import { useState } from 'react'
import { Link, useForm } from '@inertiajs/react'
import { Inbox, ChevronLeft, ChevronRight } from 'lucide-react'
import { Modal, Button } from './UI'

export function date(value) {
    return value
        ? new Date(value + 'T00:00:00').toLocaleDateString('fr-FR', { dateStyle: 'medium' })
        : 'Non précisée'
}

export const statuses = {
    pending: 'En attente',
    accepted: 'Acceptée',
    rejected: 'Refusée',
    published: 'Publiée',
    closed: 'Fermée',
    active: 'Actif',
    suspended: 'Suspendu',
}

export function Status({ value }) {
    return <span className={'state ' + value}>{statuses[value]}</span>
}

export function Empty({ children }) {
    return (
        <div className="empty">
            <Inbox size={34} />
            {children}
        </div>
    )
}

export function Pager({ page }) {
    return (
        page.last_page > 1 && (
            <nav className="pager" aria-label="Pagination">
                {page.prev_page_url && (
                    <Link aria-label="Page précédente" href={page.prev_page_url}>
                        <ChevronLeft />
                    </Link>
                )}
                Page {page.current_page} sur {page.last_page}
                {page.next_page_url && (
                    <Link aria-label="Page suivante" href={page.next_page_url}>
                        <ChevronRight />
                    </Link>
                )}
            </nav>
        )
    )
}

export function Filters({ counts, active, name = 'status', labels = statuses, search }) {
    return (
        <div className="tabs">
            {Object.entries(counts).map(([key, count]) => {
                const value = key === 'total' ? '' : key
                const params = new URLSearchParams()
                if (value) params.set(name, value)
                if (search) params.set('query', search)
                return (
                    <Link
                        key={key}
                        href={location.pathname + '?' + params}
                        aria-current={active === value ? 'page' : undefined}
                    >
                        {labels[key] || 'Tous'} <b>{count}</b>
                    </Link>
                )
            })}
        </div>
    )
}

export function Records({ columns, rows }) {
    if (!rows.length) return <Empty>Aucun résultat pour le moment.</Empty>
    return (
        <div className="records">
            <table>
                <thead>
                    <tr>
                        {columns.map((col) => (
                            <th key={col}>{col}</th>
                        ))}
                    </tr>
                </thead>
                <tbody>
                    {rows.map(([id, ...cells]) => (
                        <tr key={id}>
                            {cells.map((cell, i) => (
                                <td key={columns[i]} data-label={columns[i]}>
                                    {cell}
                                </td>
                            ))}
                        </tr>
                    ))}
                </tbody>
            </table>
        </div>
    )
}

export function Confirm({ children, target, subject, remove = false }) {
    const [open, setOpen] = useState(false)
    const form = useForm({})
    return (
        <>
            <button className={remove ? 'textAction danger' : 'textAction'} onClick={() => setOpen(true)}>
                {children}
            </button>
            <Modal open={open} close={() => setOpen(false)} title={children + ' ?'}>
                <p>{subject}</p>
                <div className="actions">
                    <Button variant="quiet" onClick={() => setOpen(false)}>
                        Annuler
                    </Button>
                    <Button
                        disabled={form.processing}
                        onClick={() =>
                            form.submit(remove ? 'delete' : 'patch', target, {
                                preserveScroll: true,
                                onFinish: () => setOpen(false),
                            })
                        }
                    >
                        {form.processing ? 'En cours…' : 'Confirmer'}
                    </Button>
                </div>
            </Modal>
        </>
    )
}
