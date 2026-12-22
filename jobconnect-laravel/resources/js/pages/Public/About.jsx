import Workspace from '../../components/Workspace'
import { Button } from '../../components/UI'
import Landscape from '../../components/Landscape'

export default function About({ jobsUrl, auth, urls, dashboardUrl }) {
    return (
        <Workspace guest title="À propos de JobConnect">
            <section className="story">
                <Landscape />
                <h2>Des rencontres professionnelles plus simples au Maroc.</h2>
                <p>
                    JobConnect réunit les personnes qui cherchent un poste et les équipes qui recrutent.
                    Chaque candidature relie un profil à une offre précise.
                </p>
            </section>
            <div className="split">
                <section className="sheet">
                    <h2>Pour les candidats</h2>
                    <p>
                        Comparez les postes, envoyez votre CV et retrouvez chaque décision dans votre espace.
                    </p>
                    <Button href={jobsUrl}>Explorer les offres</Button>
                </section>
                <section className="sheet">
                    <h2>Pour les entreprises</h2>
                    <p>Présentez votre activité, publiez vos offres et examinez les dossiers reçus.</p>
                    <Button href={auth.user ? dashboardUrl : urls.register}>
                        {auth.user ? 'Mon espace' : 'Créer un compte'}
                    </Button>
                </section>
            </div>
        </Workspace>
    )
}
