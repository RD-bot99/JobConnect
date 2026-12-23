import Workspace from '../components/Workspace'
import { Completion } from '../components/Profiles'
import { ApplicationRows, JobRows, UserRows } from '../components/Management'
import { Button } from '../components/UI'
import { ArrowUpRight } from 'lucide-react'

const metrics = {
    total: 'Candidatures',
    pending: 'En attente',
    accepted: 'Acceptées',
    rejected: 'Refusées',
    published: 'Offres publiées',
    closed: 'Offres fermées',
    total_applications: 'Dossiers reçus',
    pending_applications: 'En attente',
    users: 'Utilisateurs',
    candidates: 'Candidats',
    recruiters: 'Recruteurs',
    total_jobs: 'Offres',
    published_jobs: 'Offres publiées',
    applications: 'Candidatures',
}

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
                <div>
                    <small>Vue d’ensemble</small>
                    <h2>Bonjour, {user.name}</h2>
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
                    <div key={key}>
                        <span>{metrics[key]}</span>
                        <strong>{value}</strong>
                    </div>
                ))}
            </div>
            {profile && <Completion values={{ ...profile, name: user.name }} />}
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
