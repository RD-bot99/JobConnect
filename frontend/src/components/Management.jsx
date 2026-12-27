import { ArrowUpRight, BriefcaseBusiness, UserRound } from 'lucide-react'
import { Link, usePage } from '@inertiajs/react'
import { Confirm, Records, Status, date } from './Records'
import { roles } from './Workspace'

export function JobActions({ job }) {
    const { role } = usePage().props.auth.user
    const base = '/' + role + '/offres/' + job.id
    const published = job.status === 'published'
    const change = role === 'admin' ? '/statut' : published ? '/fermer' : '/rouvrir'
    return (
        <div className="actions">
            {role === 'recruiter' && <Link href={base + '/modifier'}>Modifier</Link>}
            <Confirm subject={job.title} target={base + change}>
                {published ? 'Fermer' : 'Rouvrir'}
            </Confirm>
            <Confirm subject={job.title + ' · Les candidatures seront conservées.'} target={base} remove>
                Supprimer
            </Confirm>
        </div>
    )
}

export function JobRows({ jobs, manage = false }) {
    const { role } = usePage().props.auth.user
    const admin = role === 'admin'
    return (
        <Records
            columns={['Offre', admin ? 'Entreprise' : 'Ville', 'Statut', 'Candidatures', 'Actions']}
            rows={jobs.map((job) => {
                const url = '/' + role + '/offres/' + job.id
                return [
                    job.id,
                    <Link className="recordTitle" href={url}>
                        <BriefcaseBusiness /> {job.title}
                    </Link>,
                    admin ? job.company : job.city,
                    <Status value={job.status} />,
                    job.applications_count,
                    manage ? <JobActions job={job} /> : <Link href={url}>Détails</Link>,
                ]
            })}
        />
    )
}

export function UserAction({ user }) {
    if (user.role === 'admin') return <small>Compte protégé</small>
    return (
        <Confirm target={user.url + '/statut'} subject={user.name}>
            {user.is_active ? 'Suspendre' : 'Réactiver'}
        </Confirm>
    )
}

export function UserRows({ users, manage = false }) {
    return (
        <Records
            columns={['Utilisateur', 'Rôle', 'Statut', 'Actions']}
            rows={users.map((user) => [
                user.id,
                <>
                    <Link href={user.url}>{user.name}</Link>
                    <small>{user.email}</small>
                </>,
                roles[user.role],
                <Status value={user.is_active ? 'active' : 'suspended'} />,
                manage ? <UserAction user={user} /> : <Link href={user.url}>Détails</Link>,
            ])}
        />
    )
}

export function ApplicationRows({ applications }) {
    const { role } = usePage().props.auth.user
    const list = '/' + role + '/candidatures'
    const query = location.pathname === list ? location.search : ''
    const Icon = role === 'candidate' ? BriefcaseBusiness : UserRound
    return (
        <Records
            columns={['Offre', role === 'candidate' ? 'Entreprise' : 'Candidat', 'Date', 'Statut', 'Actions']}
            rows={applications.map((item) => [
                item.id,
                <span className="recordTitle"><Icon /> {item.job.title}</span>,
                item.candidate?.name || item.job.company,
                date(item.date),
                <Status value={item.status} />,
                <Link className="recordOpen" href={list + '/' + item.id + query}>
                    Consulter <ArrowUpRight size={16} />
                </Link>,
            ])}
        />
    )
}
