import { ArrowUpRight, MapPin, BriefcaseBusiness } from 'lucide-react'
import { Card, Badge } from './UI'

export default function JobCard({ job }) {
    return (
        <Card>
            <div className="row">
                <span className="company">
                    <span aria-hidden="true">{job.company[0]}</span>
                    {job.company}
                </span>
                <time dateTime={job.date}>
                    {new Date(job.date + 'T00:00:00').toLocaleDateString('fr-FR', { dateStyle: 'medium' })}
                </time>
            </div>
            <h3>
                <a href={job.url}>
                    {job.title}
                    <ArrowUpRight size={20} />
                </a>
            </h3>
            <div className="tags">
                <Badge>
                    <MapPin />
                    {job.city}
                </Badge>
                <Badge>
                    <BriefcaseBusiness />
                    {job.contract}
                </Badge>
            </div>
            <p>{job.open ? job.salary || 'Salaire non précisé' : 'Candidatures closes'}</p>
        </Card>
    )
}
