import Workspace from '../../components/Workspace'
import { candidateFields, Completion } from '../../components/Profiles'
import { Details } from '../../components/Forms'

export default function Profile({ profile, user }) {
    const values = { ...profile, name: user.name, email: user.email }
    return (
        <Workspace title="Mon profil">
            <Completion values={values} />
            <section className="sheet">
                <Details values={values} fields={[['email', 'Adresse e-mail'], ...candidateFields]} />
            </section>
        </Workspace>
    )
}
