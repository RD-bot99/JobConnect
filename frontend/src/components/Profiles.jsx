export const candidateFields = [
    ['name', 'Nom complet'],
    ['professional_title', 'Titre professionnel'],
    ['city', 'Ville'],
    ['phone', 'Téléphone', 'tel', true],
    ['skills', 'Compétences', 'textarea'],
    ['bio', 'Présentation', 'textarea', true],
]
export const companyFields = [
    ['company_name', 'Nom de l’entreprise'],
    ['activity_sector', 'Secteur d’activité'],
    ['address', 'Adresse', 'text', true],
    ['phone', 'Téléphone', 'tel', true],
    ['website', 'Site web', 'text', true],
    ['description', 'Présentation', 'textarea'],
]

export function Completion({ values }) {
    const missing = candidateFields.filter(([key]) => !values[key]?.trim())
    const progress = Math.round(100 * (1 - missing.length / candidateFields.length))
    return (
        <div className="completion">
            <div className="heading">
                <strong>Profil complété à {progress} %</strong>
                <a href="/candidate/profil/modifier">Modifier le profil</a>
            </div>
            <progress value={progress} max="100" aria-label="Progression du profil" />
            {!!missing.length && <small>À compléter · {missing.map(([, label]) => label).join(', ')}</small>}
        </div>
    )
}
