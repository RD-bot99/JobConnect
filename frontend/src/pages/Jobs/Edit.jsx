import Workspace from '../../components/Workspace'
import { EditForm } from '../../components/Forms'
import Aurora from '../../components/Aurora'

function OfferPreview({ data }) {
    return (
        <div className="editorIntro">
            <Aurora />
            <span>Aperçu de l’offre</span>
            <h2>{data.title.trim() || 'Intitulé du poste'}</h2>
            <p>{[data.city, data.contract_type, data.salary].filter(Boolean).join(' · ')}</p>
        </div>
    )
}

export default function Edit({ job, contracts, today }) {
    const original = job?.publication_date
    const publicationMin = (data) =>
        original < today && data.publication_date === original ? original : today
    const groups = [
        {
            title: 'Informations générales',
            fields: [
                ['title', 'Intitulé du poste'],
                ['city', 'Ville'],
                ['contract_type', 'Contrat', contracts],
                ['salary', 'Rémunération', 'text', true],
            ],
        },
        {
            title: 'Publication',
            fields: [
                ['publication_date', 'Date de publication', 'date', false, publicationMin],
                ['deadline', 'Date limite', 'date', false, (data) => data.publication_date],
            ],
        },
        {
            title: 'Contenu de l’offre',
            fields: [
                ['description', 'Description du poste', 'textarea'],
                ['requirements', 'Profil recherché', 'textarea'],
            ],
        },
    ]
    return (
        <Workspace
            title={job ? 'Modifier l’offre' : 'Nouvelle offre'}
            action={<a href="/recruiter/offres">Mes offres</a>}
        >
            <EditForm
                groups={groups}
                preview={(data) => <OfferPreview data={data} />}
                cancel="/recruiter/offres"
                initial={job || { contract_type: contracts[0] }}
                create={!job}
                target={'/recruiter/offres' + (job ? '/' + job.id : '')}
                label={job ? 'Enregistrer' : 'Publier l’offre'}
            />
        </Workspace>
    )
}
