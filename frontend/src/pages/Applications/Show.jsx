import { ArrowLeft } from 'lucide-react'
import { Link } from '@inertiajs/react'
import Workspace from '../../components/Workspace'
import CvDownload from '../../components/CvDownload'
import { date, Status, Confirm } from '../../components/Records'
import { Details } from '../../components/Forms'
import { candidateFields } from '../../components/Profiles'


export default function Application({ application: item, auth }) {
    const { job, candidate } = item
    const list = '/' + auth.user.role + '/candidatures'
    const base = list + '/' + item.id
    const subject = candidate?.name + ' · Cette décision est définitive.'
    return (
        <Workspace
            caption="Détail de la candidature"
            title={job.title}
            action={
                <Link className="btn light" href={list + location.search}>
                    <ArrowLeft size={18} /> Retour aux candidatures
                </Link>
            }
        >
            <div className="split">
                <section className="sheet">
                    <div className="heading">
                        <h2>{candidate ? 'Profil candidat' : job.company}</h2>
                        <Status value={item.status} />
                    </div>
                    {candidate && (
                        <Details
                            fields={[...candidateFields, ['email', 'Adresse e-mail']]}
                            values={candidate}
                        />
                    )}
                    <h3>Motivation</h3>
                    <p>{item.motivation || 'Aucun message joint.'}</p>
                    <CvDownload url={item.download} />
                </section>
                <section className="sheet">
                    <h2>Dossier</h2>
                    <p>
                        Envoi · {date(item.date)}
                        <br />
                        {job.city} · {job.contract_type}
                    </p>
                    {job.removed ? (
                        <p>Offre supprimée</p>
                    ) : (
                        <a href={candidate ? '/recruiter/offres/' + job.id : job.url}>Voir l’offre</a>
                    )}
                    {candidate && item.status === 'pending' && (
                        <>
                            <h3>Décision définitive</h3>
                            <div className="actions">
                                <Confirm target={base + '/accepter'} subject={subject}>
                                    Accepter
                                </Confirm>
                                <Confirm target={base + '/refuser'} subject={subject}>
                                    Refuser
                                </Confirm>
                            </div>
                        </>
                    )}
                </section>
            </div>
        </Workspace>
    )
}
