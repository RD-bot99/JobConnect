import { useRef, useId, useEffect } from 'react'
import { X } from 'lucide-react'

export function Brand({ href }) {
    return (
        <a className="wordmark" href={href}>
            <svg width="38" height="38" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                <rect width="40" height="40" rx="13" fill="var(--color-action)" />
                <path
                    d="M9 22a9 9 0 0 0 18 0v-9m-9 6 9-9 5 5"
                    stroke="white"
                    strokeWidth="4.2"
                    strokeLinecap="round"
                    strokeLinejoin="round"
                />
                <circle cx="10" cy="13" r="3" fill="#c4bdff" />
            </svg>
            Job<span>Connect</span>
        </a>
    )
}

export function Button({ href, variant = 'primary', ...props }) {
    const Element = href ? 'a' : 'button'
    return <Element href={href} className={'btn ' + variant} {...props} />
}

export function Badge({ children }) {
    return <span className="badge">{children}</span>
}

export function Card({ children }) {
    return <article className="panel">{children}</article>
}

export function Modal({ title, open, close, children, drawer = false }) {
    const ref = useRef(null)
    const id = useId()
    useEffect(() => {
        if (open) ref.current.showModal()
        else ref.current.close()
    }, [open])
    return (
        <dialog
            ref={ref}
            aria-labelledby={id}
            onClose={close}
            className={drawer ? 'drawer' : ''}
            onClick={(e) => {
                if (e.target === ref.current) close()
            }}
        >
            <div>
                <div className="row">
                    <strong id={id}>{title}</strong>
                    <Button variant="quiet" aria-label="Fermer" onClick={close}>
                        <X />
                    </Button>
                </div>
                {children}
            </div>
        </dialog>
    )
}

export function Sidebar({ children }) {
    return (
        <nav aria-label="Navigation mobile" className="sidebar">
            {children}
        </nav>
    )
}
