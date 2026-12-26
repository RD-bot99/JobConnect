import { useState, useRef } from 'react'
import { ArrowLeft, Bookmark, Search } from 'lucide-react'
import JobCard, { Company } from './JobCard'
import { Button } from './UI'
import { date, Empty, Pager } from './Records'
import Aurora from './Aurora'

function JobPreview({ job, saved, toggle, back }) {
    return (
        <div className="preview sheet">
            <button className="backResults" onClick={back}>
                <ArrowLeft size={18} /> Retour aux offres
            </button>
            <Company name={job.company} />
            <h2>{job.title}</h2>
            <p>
                {job.city} · Publié le {date(job.publication_date)}
            </p>
            <div className="actions">
                <Button href={job.url}>{job.open ? 'Consulter et postuler' : 'Consulter la fiche'}</Button>
                <button className="saveAction" aria-pressed={saved} onClick={toggle}>
                    <Bookmark size={17} fill={saved ? 'currentColor' : 'none'} />
                    {saved ? 'Retirer des favoris' : 'Enregistrer l’offre'}
                </button>
            </div>
            {!job.open && <strong>Candidatures closes</strong>}
            <h3>Détails du poste</h3>
            <dl className="facts">
                <div>
                    <dt>Rémunération</dt>
                    <dd>{job.salary || 'Non précisée'}</dd>
                </div>
                <div>
                    <dt>Type de contrat</dt>
                    <dd>{job.contract_type}</dd>
                </div>
                <div>
                    <dt>Lieu</dt>
                    <dd>{job.city}</dd>
                </div>
                <div>
                    <dt>Date limite</dt>
                    <dd>{date(job.deadline)}</dd>
                </div>
            </dl>
            <h3>Description du poste</h3>
            <p>{job.description}</p>
            <h3>Profil recherché</h3>
            <p>{job.requirements}</p>
        </div>
    )
}

function readSaved(key) {
    try {
        return new Set(JSON.parse(localStorage.getItem(key)))
    } catch {
        return new Set()
    }
}

export default function JobExplorer({ jobs, filters, contracts, auth }) {
    const key = 'jobconnect:offers:' + (auth.user?.id ?? 'guest')
    const [saved, setSaved] = useState(() => readSaved(key))
    const [onlySaved, setOnlySaved] = useState(false)
    const [alphabetical, setAlphabetical] = useState(false)
    const [selected, setSelected] = useState(null)
    const [temporary, setTemporary] = useState(false)
    const previousLink = useRef(null)
    const detail = useRef(null)
    const visible = jobs.data.filter((job) => !onlySaved || saved.has(job.id))
    if (alphabetical) visible.sort((a, b) => a.company.localeCompare(b.company, 'fr'))
    const current = visible.find((job) => job.id === selected) ?? visible[0]

    function toggle(id) {
        const next = new Set(saved)
        if (saved.has(id)) next.delete(id)
        else next.add(id)
        setSaved(next)
        try {
            localStorage.setItem(key, JSON.stringify([...next]))
        } catch {
            setTemporary(true)
        }
    }

    function select(id, link) {
        previousLink.current = link
        setSelected(id)
        requestAnimationFrame(() => {
            detail.current?.focus({ preventScroll: true })
            if (window.matchMedia('(max-width: 960px)').matches) detail.current?.scrollIntoView()
        })
    }

    return (
        <>
            <div className="searchBanner">
                <Aurora />
                <form className="finder" role="search">
                    {filters.sector && <input type="hidden" name="sector" value={filters.sector} />}
                    <input
                        name="query"
                        aria-label="Poste ou entreprise"
                        placeholder="Poste ou entreprise"
                        defaultValue={filters.query}
                    />
                    <input name="city" aria-label="Ville" placeholder="Ville" defaultValue={filters.city} />
                    <select name="contract" aria-label="Contrat" defaultValue={filters.contract}>
                        <option value="">Tous les contrats</option>
                        {contracts.map((item) => (
                            <option key={item}>{item}</option>
                        ))}
                    </select>
                    <Button type="submit">
                        <Search /> Rechercher
                    </Button>
                </form>
            </div>
            <div className="heading">
                <div className="actions">
                    {filters.sector && <strong>{filters.sector}</strong>}
                    <button
                        className="saveAction"
                        aria-pressed={onlySaved}
                        onClick={() => {
                            setOnlySaved(!onlySaved)
                            setSelected(null)
                        }}
                    >
                        <Bookmark size={17} /> Mes favoris{jobs.last_page > 1 && ' sur cette page'}
                    </button>
                    <a href={jobs.path}>Effacer les filtres</a>
                </div>
                <small>
                    {temporary
                        ? 'Stockage indisponible. Favoris temporaires.'
                        : 'Favoris enregistrés sur ce navigateur.'}
                </small>
            </div>
            <div className={'explorer' + (selected && current ? ' reading' : '')}>
                <div className="results">
                    <div className="heading">
                        <h2>
                            {onlySaved
                                ? visible.length + ' en favoris'
                                : jobs.total + (jobs.total === 1 ? ' offre' : ' offres')}
                        </h2>
                        <select
                            aria-label="Trier cette page"
                            value={alphabetical ? 'company' : 'recent'}
                            onChange={(event) => setAlphabetical(event.target.value === 'company')}
                        >
                            <option value="recent">Plus récentes</option>
                            <option value="company">Entreprise A–Z{jobs.last_page > 1 && ' (page)'}</option>
                        </select>
                    </div>
                    {visible.map((job) => (
                        <JobCard
                            key={job.id}
                            job={job}
                            selected={current.id === job.id}
                            onSelect={(link) => select(job.id, link)}
                            saved={saved.has(job.id)}
                            toggle={() => toggle(job.id)}
                        />
                    ))}
                    {!current && (
                        <Empty>
                            {onlySaved
                                ? 'Aucun favori parmi ces offres.'
                                : 'Aucune offre trouvée. Essayez une autre ville.'}
                        </Empty>
                    )}
                    <Pager page={jobs} />
                </div>
                {current && (
                    <div
                        ref={detail}
                        className="detailPane"
                        tabIndex={-1}
                        aria-label="Offre sélectionnée"
                        role="region"
                    >
                        <JobPreview
                            key={current.id}
                            job={current}
                            saved={saved.has(current.id)}
                            toggle={() => toggle(current.id)}
                            back={() => {
                                setSelected(null)
                                requestAnimationFrame(() => previousLink.current?.focus())
                            }}
                        />
                    </div>
                )}
            </div>
        </>
    )
}
