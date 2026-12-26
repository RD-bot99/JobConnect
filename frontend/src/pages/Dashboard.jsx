import Workspace from '../components/Workspace'
import { Completion } from '../components/Profiles'
import { ApplicationRows, JobRows, UserRows } from '../components/Management'
import { Button } from '../components/UI'
import { ArrowUpRight } from 'lucide-react'

import StatCard from '../components/StatCard'
import Aurora from '../components/Aurora'
import RecentApplications from '../components/RecentApplications'

function Section({ title, url, children }) {
    return (
        <section>
            <div className="heading">
                <h2>{title}</h2>
                <a href={url}>Tout voir →</a>
            </div>
            {children}
        </section>
    )
}

export default function Dashboard({
    auth,
    profile,
    companyProfile,
    counts,
    stats,
    recentJobs,
    recentUsers,
    recentApplications,
}) {
    const user = auth.user
    const base = '/' + user.role
    return (
        <Workspace title="Tableau de bord">
            <section className="welcome">
                <Aurora />
                <div>
                    <small>
                        {companyProfile?.company_name ||
                            (user.role === 'admin' ? 'Administration' : 'Mon parcours')}
                    </small>
                    <h2>Bonjour, {user.name}</h2>
                    {companyProfile && <a href="/recruiter/entreprise">Gérer la fiche entreprise →</a>}
                </div>
                <Button
                    variant="light"
                    href={
                        base +
                        (user.role === 'recruiter'
                            ? '/offres/nouvelle'
                            : user.role === 'admin'
                              ? '/utilisateurs'
                              : '/offres')
                    }
                >
                    {user.role === 'recruiter'
                        ? 'Publier une offre'
                        : user.role === 'admin'
                          ? 'Gérer les comptes'
                          : 'Explorer les offres'}
                    <ArrowUpRight />
                </Button>
            </section>
            <div className="metrics">
                {Object.entries(stats || counts).map(([key, value]) => (
                    <StatCard key={key} metric={key} value={value} />
                ))}
            </div>
            {profile && <Completion values={{ ...profile, name: user.name }} />}
            {companyProfile && (
                <Section title="Dernières candidatures reçues" url="/recruiter/candidatures">
                    <RecentApplications />
                </Section>
            )}
            {recentApplications && (
                <Section title="Dernières candidatures" url={base + '/candidatures'}>
                    <ApplicationRows applications={recentApplications} />
                </Section>
            )}
            {recentJobs && (
                <Section title="Offres récentes" url={base + '/offres'}>
                    <JobRows jobs={recentJobs} />
                </Section>
            )}
            {recentUsers && (
                <Section title="Nouveaux comptes" url={base + '/utilisateurs'}>
                    <UserRows users={recentUsers} />
                </Section>
            )}
        </Workspace>
    )
}
