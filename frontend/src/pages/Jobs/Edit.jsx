import Workspace from '../../components/Workspace'
import { EditForm } from '../../components/Forms'

export default function Edit({ job, contracts }) {
    const fields = [
        ['title', 'Intitulé du poste'],
        ['city', 'Ville'],
        ['contract_type', 'Contrat', contracts],
        ['salary', 'Rémunération', 'text', true],
        ['publication_date', 'Date de publication', 'date'],
        ['deadline', 'Date limite', 'date'],
        ['description', 'Description du poste', 'textarea'],
        ['requirements', 'Profil recherché', 'textarea'],
    ]
    return (
        <Workspace
            title={job ? 'Modifier l’offre' : 'Nouvelle offre'}
            action={<a href="/recruiter/offres">Mes offres</a>}
        >
            <EditForm
                fields={fields}
                initial={job || { contract_type: contracts[0] }}
                create={!job}
                target={'/recruiter/offres' + (job ? '/' + job.id : '')}
                label={job ? 'Enregistrer' : 'Publier l’offre'}
            />
        </Workspace>
    )
}
