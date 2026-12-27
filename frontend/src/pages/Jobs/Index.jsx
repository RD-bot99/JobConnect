import Workspace from '../../components/Workspace'
import JobExplorer from '../../components/JobExplorer'
import { Button } from '../../components/UI'
import { SearchBar } from '../../components/Forms'
import { Filters, Pager } from '../../components/Records'
import { JobRows } from '../../components/Management'
import { Plus } from 'lucide-react'

export default function Jobs({ jobs, filters, contracts, counts, activeStatus, search, auth }) {
    const recruiter = auth.user?.role === 'recruiter'
    if (counts)
        return (
            <Workspace
                caption={recruiter ? 'Recrutement' : 'Administration'}
                title={recruiter ? 'Mes offres' : 'Gestion des offres'}
                action={
                    recruiter && (
                        <Button variant="light" href="/recruiter/offres/nouvelle">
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
            <JobExplorer
                key={location.href}
                jobs={jobs}
                filters={filters}
                contracts={contracts}
                auth={auth}
            />
        </Workspace>
    )
}
