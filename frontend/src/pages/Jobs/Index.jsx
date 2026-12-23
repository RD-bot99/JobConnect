import Workspace from '../../components/Workspace'
import JobCard from '../../components/JobCard'
import { Button } from '../../components/UI'
import { SearchBar } from '../../components/Forms'
import { Empty, Filters, Pager } from '../../components/Records'
import { JobRows } from '../../components/Management'
import { Search, Plus } from 'lucide-react'

export default function Jobs({ jobs, filters, contracts, counts, activeStatus, search, auth }) {
    const recruiter = auth.user?.role === 'recruiter'
    if (counts)
        return (
            <Workspace
                title={recruiter ? 'Mes offres' : 'Gestion des offres'}
                action={
                    recruiter && (
                        <Button href="/recruiter/offres/nouvelle">
                            <Plus />
                            Publier une offre
                        </Button>
                    )
                }
            >
                <SearchBar
                    placeholder="Poste ou entreprise"
                    search={search}
                    value={activeStatus}
                    name="status"
                />
                <Filters counts={counts} active={activeStatus} search={search} />
                <JobRows jobs={jobs.data} manage />
                <Pager page={jobs} />
            </Workspace>
        )
    return (
        <Workspace guest={!location.pathname.startsWith('/candidate/')} title="Explorer les offres">
            {filters.sector && <strong>Secteur · {filters.sector}</strong>}
            <form className="finder">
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
                    <Search />
                    Rechercher
                </Button>
            </form>
            <div className="heading">
                <strong>
                    {jobs.total} {jobs.total === 1 ? 'offre disponible' : 'offres disponibles'}
                </strong>
                <a href={jobs.path}>Effacer les filtres</a>
            </div>
            {jobs.total ? (
                <div className="grid3">
                    {jobs.data.map((job) => (
                        <JobCard
                            key={job.id}
                            job={{ ...job, contract: job.contract_type, date: job.publication_date }}
                        />
                    ))}
                </div>
            ) : (
                <Empty>Aucune offre trouvée. Essayez une autre ville ou élargissez la recherche.</Empty>
            )}
            <Pager page={jobs} />
        </Workspace>
    )
}
