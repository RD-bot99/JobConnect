import Workspace, { roles } from '../../components/Workspace'
import { Status, date } from '../../components/Records'
import { UserAction } from '../../components/Management'
import { Details } from '../../components/Forms'
import { companyFields, candidateFields } from '../../components/Profiles'

export default function User({ user, profile }) {
    const company = user.role === 'recruiter'
    return (
        <Workspace caption="Fiche utilisateur" title={user.name} action={<a href="/admin/utilisateurs">Tous les utilisateurs</a>}>
            <div className="split">
                <section className="sheet">
                    <h2>
                        {company
                            ? 'Profil entreprise'
                            : user.role === 'candidate'
                              ? 'Profil candidat'
                              : 'Administrateur'}
                    </h2>
                    <Details
                        fields={
                            company
                                ? companyFields
                                : user.role === 'candidate'
                                  ? candidateFields
                                  : [['name', 'Nom']]
                        }
                        values={{ ...profile, name: user.name }}
                    />
                </section>
                <section className="sheet">
                    <Status value={user.is_active ? 'active' : 'suspended'} />
                    <p>
                        {roles[user.role]} · {date(user.created)}
                        <br />
                        {user.email}
                    </p>
                    <UserAction user={user} />
                </section>
            </div>
        </Workspace>
    )
}
