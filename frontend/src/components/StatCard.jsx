import {
    BriefcaseBusiness,
    Building2,
    CheckCircle2,
    CircleX,
    Clock3,
    FileText,
    LockKeyhole,
    Users,
    UserRound,
} from 'lucide-react'

const metrics = {
    total: ['Candidatures', FileText],
    pending: ['En attente', Clock3, 'violet'],
    accepted: ['Acceptées', CheckCircle2, 'teal'],
    rejected: ['Refusées', CircleX, 'rose'],
    published: ['Offres publiées', BriefcaseBusiness, 'teal'],
    closed: ['Offres fermées', LockKeyhole],
    total_applications: ['Dossiers reçus', FileText],
    pending_applications: ['En attente', Clock3, 'violet'],
    users: ['Utilisateurs', Users],
    candidates: ['Candidats', UserRound, 'teal'],
    recruiters: ['Recruteurs', Building2, 'violet'],
    total_jobs: ['Offres', BriefcaseBusiness],
    published_jobs: ['Offres publiées', CheckCircle2, 'teal'],
    applications: ['Candidatures', FileText, 'violet'],
}

export default function StatCard({ metric, value }) {
    const [label, Icon, tone = 'indigo'] = metrics[metric]
    return (
        <div className={'statCard ' + tone}>
            <Icon size={21} aria-hidden />
            <span>{label}</span>
            <strong>{value}</strong>
        </div>
    )
}
