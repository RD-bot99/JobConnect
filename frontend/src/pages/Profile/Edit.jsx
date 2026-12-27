import Workspace from '../../components/Workspace'
import { candidateFields, companyFields, Identity } from '../../components/Profiles'
import { EditForm } from '../../components/Forms'

export default function Edit({ user, profile, companyProfile }) {
    const fields = companyProfile ? companyFields : candidateFields
    return (
        <Workspace title={companyProfile ? 'Profil entreprise' : 'Modifier mon profil'}>
            <EditForm
                preview={(data) => <Identity values={data} company={!!companyProfile} />}
                groups={[
                    {
                        title: companyProfile ? 'Identité et coordonnées' : 'Informations personnelles',
                        fields: fields.slice(0, 4),
                    },
                    {
                        title: companyProfile ? 'Présence en ligne et activité' : 'Parcours professionnel',
                        fields: fields.slice(4),
                    },
                ]}
                cancel={companyProfile ? '/recruiter/dashboard' : '/candidate/profil'}
                initial={companyProfile || { ...profile, name: user.name }}
                target={companyProfile ? '/recruiter/entreprise' : '/candidate/profil'}
            />
        </Workspace>
    )
}
