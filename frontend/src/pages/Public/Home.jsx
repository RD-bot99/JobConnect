import { Head, usePage } from '@inertiajs/react'
import { ArrowRight, ArrowUpRight, Search, MapPin, FileUser, ListChecks, ScanSearch } from 'lucide-react'
import { Brand, Button } from '../../components/UI'
import PublicHeader from '../../components/PublicHeader'
import Aurora from '../../components/Aurora'
import JobCard from '../../components/JobCard'

function SearchForm() {
    const { jobsUrl, contracts } = usePage().props
    return (
        <>
            <form role="search" action={jobsUrl}>
                <label>
                    <Search />
                    <input aria-label="Poste ou entreprise" name="query" placeholder="Poste ou entreprise" />
                </label>
                <label>
                    <MapPin />
                    <input aria-label="Ville" name="city" placeholder="Ville" />
                </label>
                <Button type="submit">
                    Rechercher <ArrowRight />
                </Button>
            </form>
            <div className="shortcuts">
                Par contrat
                {contracts.map((contract) => (
                    <a key={contract} href={jobsUrl + '?contract=' + encodeURIComponent(contract)}>
                        {contract}
                    </a>
                ))}
            </div>
        </>
    )
}

export default function Home({
    sectors,
    recentJobs,
    activeJobsCount,
    jobsUrl,
    urls,
    auth,
    dashboardUrl,
    aboutUrl,
    feedback,
}) {
    const recruiter = auth.user?.role === 'recruiter'
    return (
        <div className="home">
            <Head title="Emploi au Maroc" />
            <PublicHeader />
            {feedback.success && <p role="status">{feedback.success}</p>}
            <main>
                <section className="hero">
                    <Aurora />
                    <div className="wrap">
                        <span className="count">
                            <i />
                            {activeJobsCount === 0
                                ? 'Découvrez les offres au Maroc'
                                : activeJobsCount +
                                  (activeJobsCount === 1 ? ' offre active' : ' offres actives') +
                                  ' au Maroc'}
                        </span>
                        <h1>
                            Trouvez le poste
                            <br />
                            qui <em>vous ressemble.</em>
                        </h1>
                        <p>
                            Explorez les offres d’emploi au Maroc et suivez vos candidatures au même endroit.
                        </p>
                        <SearchForm />
                    </div>
                </section>
                <section className="wrap listings">
                    <div className="row">
                        <h2>Offres récentes</h2>
                        <a href={jobsUrl}>
                            Toutes les offres <ArrowRight size={18} />
                        </a>
                    </div>
                    {recentJobs.length ? (
                        <div className="grid3">
                            {recentJobs.map((job) => (
                                <JobCard key={job.url} job={job} />
                            ))}
                        </div>
                    ) : (
                        <p role="status">
                            Aucune offre publiée pour le moment. Revenez bientôt pour découvrir les prochains
                            postes.
                        </p>
                    )}
                </section>
                {sectors.length > 0 && (
                    <section className="wrap sectorList">
                        <Aurora />
                        <h2>Explorer par secteur</h2>
                        <div>
                            {sectors.map(({ name, total }) => (
                                <a key={name} href={jobsUrl + '?sector=' + encodeURIComponent(name)}>
                                    {name}
                                    <b>{total}</b>
                                    <ArrowUpRight size={16} />
                                </a>
                            ))}
                        </div>
                    </section>
                )}
                <section className="wrap steps">
                    <h2>Du premier clic à la réponse</h2>
                    <div className="grid3">
                        <div>
                            <ScanSearch />
                            <h3>Affinez votre recherche</h3>
                            <p>Filtrez les offres par ville, métier ou contrat.</p>
                        </div>
                        <div>
                            <FileUser />
                            <h3>Présentez votre parcours</h3>
                            <p>Joignez votre CV au format PDF et expliquez ce qui vous motive.</p>
                        </div>
                        <div>
                            <ListChecks />
                            <h3>Suivez chaque candidature</h3>
                            <p>Consultez la décision du recruteur dans votre espace candidat.</p>
                        </div>
                    </div>
                </section>
                <section id="recruteurs" className="wrap row">
                    <Aurora />
                    <div>
                        <h2>Vous recrutez ?</h2>
                        <p>Publiez vos offres et gérez les candidatures de votre entreprise.</p>
                    </div>
                    <Button
                        variant="light"
                        href={auth.user ? dashboardUrl : urls.register + '?role=recruiter'}
                    >
                        {recruiter ? 'Espace recruteur' : auth.user ? 'Mon espace' : 'Créer un compte'}{' '}
                        <ArrowUpRight />
                    </Button>
                </section>
            </main>
            <footer className="row landingFooter">
                <Brand href={urls.home} />
                <a href={aboutUrl}>À propos</a>
                <a href={jobsUrl}>Offres d’emploi</a>
            </footer>
        </div>
    )
}
