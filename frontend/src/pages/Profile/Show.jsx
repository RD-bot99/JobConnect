import Workspace from '../../components/Workspace'
import { Completion, Identity } from '../../components/Profiles'
import { Details } from '../../components/Forms'

export default function Profile({ profile, user }) {
    const values = { ...profile, name: user.name, email: user.email }
    const skills = values.skills?.split(/[,;\n]/).map((skill) => skill.trim()).filter(Boolean)
    return (
        <Workspace title="Mon profil">
            <Identity values={values} />
            <Completion values={values} />
            <div className="split">
                <section className="sheet">
                    <h2>Présentation</h2>
                    <p>{values.bio || 'Ajoutez une présentation à votre profil.'}</p>
                    <h3>Compétences</h3>
                    {skills?.length ? (
                        <ul className="skillList">
                            {[...new Set(skills)].map((skill) => <li key={skill}>{skill}</li>)}
                        </ul>
                    ) : <p>Aucune compétence renseignée.</p>}
                </section>
                <section className="sheet">
                    <h2>Coordonnées</h2>
                    <Details values={values} fields={[
                        ['email', 'Adresse e-mail'],
                        ['phone', 'Téléphone'],
                        ['city', 'Ville'],
                    ]} />
                </section>
            </div>
        </Workspace>
    )
}
