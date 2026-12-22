import Workspace from '../../components/Workspace'
import { candidateFields, companyFields } from '../../components/Profiles'
import { EditForm } from '../../components/Forms'

export default function Edit({ user, profile, companyProfile }) {
    return (
        <Workspace title={companyProfile ? 'Profil entreprise' : 'Modifier mon profil'}>
            <EditForm
                fields={companyProfile ? companyFields : candidateFields}
                initial={companyProfile || { ...profile, name: user.name }}
                target={companyProfile ? '/recruiter/entreprise' : '/candidate/profil'}
            />
        </Workspace>
    )
}
