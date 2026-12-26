import { ArrowUpRight, Bookmark } from 'lucide-react'
import { Badge, Card } from './UI'
import { date } from './Records'

const marks = {
    netflix: (
        <>
            <rect width="50" height="50" rx="11" />
            <path fill="#ba0815" d="M14 8h7v34h-7zm15 0h7v34h-7z" />
            <path fill="#ff1526" d="M14 8h8l14 34h-8z" />
        </>
    ),
    spotify: (
        <>
            <circle cx="25" cy="25" r="25" fill="#1ed760" />
            <path
                fill="none"
                stroke="#111"
                strokeWidth="3.5"
                strokeLinecap="round"
                d="M9 17Q25 11 41 20M11 25Q25 20 38 28M13 33Q25 29 35 35"
            />
        </>
    ),
    paypal: (
        <>
            <path fill="#003087" d="M10 3h20Q51 4 39 24Q35 30 16 29L14 42H3Z" />
            <path fill="#009cde" d="M20 13H38Q55 15 43 33Q39 39 25 38L23 48H14Z" />
            <path fill="#012169" d="M20 13H42Q44 30 17 29Z" />
        </>
    ),
}

export function Company({ name }) {
    const logo = Object.hasOwn(marks, name.trim().toLowerCase()) && marks[name.trim().toLowerCase()]
    const initials = name
        .trim()
        .split(/\s+/)
        .slice(0, 2)
        .map((word) => word[0])
        .join('')
    return (
        <span className="company">
            <span aria-hidden="true">
                {logo ? <svg viewBox="0 0 50 50">{logo}</svg> : initials.toUpperCase()}
            </span>
            {name}
        </span>
    )
}

export default function JobCard({ job, selected, onSelect, saved, toggle }) {
    const publication = job.publication_date ?? job.date
    return (
        <Card>
            <Company name={job.company} />
            <h3>
                <a
                    href={job.url}
                    aria-current={selected || undefined}
                    onClick={(event) => {
                        if (!onSelect || event.ctrlKey || event.shiftKey || event.metaKey || event.altKey)
                            return
                        event.preventDefault()
                        onSelect(event.currentTarget)
                    }}
                >
                    {job.title}
                    {!onSelect && <ArrowUpRight size={20} />}
                </a>
            </h3>
            <div className="jobMeta">
                {job.city}
                {publication && <time dateTime={publication}> · {date(publication)}</time>}
            </div>
            <div className="tags">
                <Badge>{job.contract_type ?? job.contract}</Badge>
                {job.salary && <Badge>{job.salary}</Badge>}
                {!job.open && <strong>Candidatures closes</strong>}
            </div>
            {toggle && (
                <button
                    className="bookmark"
                    aria-label={'Favori · ' + job.title}
                    aria-pressed={saved}
                    onClick={toggle}
                >
                    <Bookmark size={20} fill={saved ? 'currentColor' : 'none'} />
                </button>
            )}
        </Card>
    )
}
