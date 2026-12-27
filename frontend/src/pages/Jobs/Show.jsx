import Workspace from '../../components/Workspace'
import { Button } from '../../components/UI'
import { date, Status } from '../../components/Records'
import { JobActions } from '../../components/Management'
import Apply from '../../components/Apply'

export default function Show({ job, auth, manage, existingApplication, urls }) {
    const company = job.companyInfo
    const candidate = auth.user?.role === 'candidate'
    const back = manage ? '/' + auth.user.role + '/offres' : candidate ? '/candidate/offres' : '/offres'
    return (
        <Workspace
            caption={job.company}
            title={job.title}
            guest={!manage && !candidate}
            action={<a href={back}>Toutes les offres</a>}
        >
            <div className="split">
                <section className="sheet">
                    <div className="heading">
                        <h2>À propos de l’offre</h2>
                        <Status value={job.status} />
                    </div>
                    <p>
                        {job.city} · {job.contract_type} · {job.salary || 'Salaire non précisé'}
                    </p>
                    <h3>Le poste</h3>
                    <p>{job.description}</p>
                    <h3>Profil recherché</h3>
                    <p>{job.requirements}</p>
                    {company?.description && (
                        <>
                            <h3>L’entreprise · {company.activity_sector}</h3>
                            <p>{company.description}</p>
                        </>
                    )}
                    {/^https?:\/\//i.test(company?.website) && (
                        <a href={company.website} rel="noreferrer" target="_blank">
                            Site de l’entreprise ↗
                        </a>
                    )}
                </section>
                <section className="sheet">
                    <p>
                        Publication · {date(job.publication_date)}
                        <br />
                        Date limite · {date(job.deadline)}
                    </p>
                    {manage ? (
                        <>
                            <p>{job.applications_count} candidature(s)</p>
                            <JobActions job={job} />
                        </>
                    ) : existingApplication ? (
                        <Button href={'/candidate/candidatures/' + existingApplication}>
                            Voir ma candidature
                        </Button>
                    ) : !job.open ? (
                        <strong>Candidatures closes</strong>
                    ) : candidate ? (
                        <Apply job={job} />
                    ) : auth.user ? (
                        <p>Seuls les candidats peuvent postuler.</p>
                    ) : (
                        <Button href={urls.login + '?offre=' + job.id}>Se connecter pour postuler</Button>
                    )}
                </section>
            </div>
        </Workspace>
    )
}
