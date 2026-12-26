import './styles.css';

const STORAGE_KEY = 'jobconnect-demo-state';
const SESSION_KEY = 'jobconnect-demo-session';

const seedState = {
  users: [
    { id: 1, name: 'Yasmine Benali', email: 'yasmine@jobconnect.ma', role: 'candidate', active: true },
    { id: 2, name: 'Atlas Digital', email: 'rh@atlas.ma', role: 'recruiter', active: true },
    { id: 3, name: 'Admin JobConnect', email: 'admin@jobconnect.ma', role: 'admin', active: true },
    { id: 4, name: 'Omar Tahiri', email: 'omar@jobconnect.ma', role: 'candidate', active: false },
    { id: 5, name: 'Médina Studio', email: 'jobs@medina.ma', role: 'recruiter', active: true }
  ],
  profiles: {
    1: { phone: '+212 6 12 34 56 78', city: 'Marrakech', title: 'Développeuse web junior', skills: 'Laravel, JavaScript, Figma', bio: 'Je transforme des idées utiles en expériences web simples et accessibles.' },
    2: { company: 'Atlas Digital', sector: 'Services numériques', description: 'Studio digital spécialisé dans les produits web pour les entreprises marocaines.', website: 'atlas-digital.ma', address: 'Marrakech', phone: '+212 5 24 00 00 00' },
    5: { company: 'Médina Studio', sector: 'Design & communication', description: 'Une équipe créative qui imagine des marques et des interfaces mémorables.', website: 'medina-studio.ma', address: 'Casablanca', phone: '+212 5 22 00 00 00' }
  },
  jobs: [
    { id: 101, ownerId: 2, title: 'Développeur web junior', company: 'Atlas Digital', city: 'Marrakech', contract: 'CDI', salary: '6 000 – 8 000 MAD', skills: 'Laravel, JavaScript', description: 'Nous recherchons une personne curieuse pour participer à la création de produits web utiles et élégants.', requirements: 'Maîtrise des bases du web, sens du détail et envie d’apprendre.', date: '2026-12-14', deadline: '2027-01-15', status: 'published', deleted: false },
    { id: 102, ownerId: 5, title: 'Designer UX / UI', company: 'Médina Studio', city: 'Casablanca', contract: 'CDD', salary: '9 000 – 12 000 MAD', skills: 'Figma, UX research', description: 'Rejoignez notre studio pour concevoir des expériences digitales claires et humaines.', requirements: 'Portfolio solide, maîtrise de Figma et bon esprit d’équipe.', date: '2026-12-13', deadline: '2027-01-10', status: 'published', deleted: false },
    { id: 103, ownerId: 2, title: 'Comptable', company: 'Atlas Digital', city: 'Marrakech', contract: 'CDI', salary: '5 500 MAD', skills: 'Excel, comptabilité', description: 'Vous assurez le suivi administratif et financier de nos activités quotidiennes.', requirements: 'Formation en comptabilité et première expérience souhaitée.', date: '2026-12-09', deadline: '2027-01-05', status: 'published', deleted: false },
    { id: 104, ownerId: 5, title: 'Assistant RH', company: 'Médina Studio', city: 'Rabat', contract: 'Stage', salary: 'Indemnité de stage', skills: 'Droit social, organisation', description: 'Une première expérience concrète au sein d’une équipe qui grandit.', requirements: 'Organisation, discrétion et très bonne communication.', date: '2026-12-05', deadline: '2026-12-28', status: 'closed', deleted: false },
    { id: 105, ownerId: 2, title: 'Product Designer', company: 'Atlas Digital', city: 'Remote', contract: 'CDD', salary: '10 000 – 14 000 MAD', skills: 'Figma, prototypage', description: 'Imaginez la prochaine génération d’outils de travail avec notre équipe produit.', requirements: 'Expérience en conception produit et intérêt pour les systèmes de design.', date: '2026-12-02', deadline: '2026-12-30', status: 'published', deleted: false }
  ],
  applications: [
    { id: 201, candidateId: 1, jobId: 101, status: 'pending', motivation: 'Je souhaite mettre mon énergie et ma maîtrise de Laravel au service de votre équipe.', cvName: 'CV-Yasmine-Benali.pdf', appliedAt: '2026-12-03' },
    { id: 202, candidateId: 1, jobId: 102, status: 'accepted', motivation: 'Votre approche du design produit correspond à mon parcours.', cvName: 'CV-Yasmine-Benali.pdf', appliedAt: '2026-11-29' },
    { id: 203, candidateId: 1, jobId: 103, status: 'rejected', motivation: 'Je serais heureuse de contribuer au suivi de vos projets.', cvName: 'CV-Yasmine-Benali.pdf', appliedAt: '2026-11-25' },
    { id: 204, candidateId: 1, jobId: 104, status: 'pending', motivation: 'Je souhaite découvrir les métiers RH dans un environnement créatif.', cvName: 'CV-Yasmine-Benali.pdf', appliedAt: '2026-11-20' }
  ]
};

let state = loadState();
let sessionId = Number(localStorage.getItem(SESSION_KEY)) || null;
let route = { name: 'home', params: {} };

const app = document.querySelector('#app');
const icons = {
  search: '<span class="icon">⌕</span>',
  arrow: '<span class="icon">→</span>',
  close: '<span class="icon">×</span>',
  menu: '<span class="icon">☰</span>',
  briefcase: '<span class="icon">▣</span>',
  users: '<span class="icon">♙</span>',
  file: '<span class="icon">▤</span>',
  check: '<span class="icon">✓</span>'
};

// Charge les données de démonstration sauvegardées ; alimente toutes les pages de l’application.
function loadState() {
  const saved = localStorage.getItem(STORAGE_KEY);
  return saved ? JSON.parse(saved) : structuredClone(seedState);
}

// Enregistre les modifications locales (profils, offres et candidatures) depuis les formulaires et actions.
function saveState() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
}

// Retourne le compte connecté ; utilisé pour choisir les menus et les espaces candidat/recruteur/admin.
function currentUser() {
  return state.users.find((user) => user.id === sessionId) || null;
}

// Recherche un utilisateur par identifiant ; utilisé dans les fiches de candidature et l’administration.
function userById(id) {
  return state.users.find((user) => user.id === Number(id));
}

// Recherche une offre par identifiant ; utilisé dans ses détails, formulaires et candidatures associées.
function jobById(id) {
  return state.jobs.find((job) => job.id === Number(id));
}

// Recherche une candidature ; alimente ses pages de détail côté candidat et recruteur.
function applicationById(id) {
  return state.applications.find((application) => application.id === Number(id));
}

// Exclut les offres supprimées des listes publiques et des tableaux de bord.
function visibleJobs() {
  return state.jobs.filter((job) => !job.deleted);
}

// Formate une date en français ; utilisé dans les cartes et détails d’offres et de candidatures.
function formatDate(value) {
  return new Intl.DateTimeFormat('fr-FR', { day: '2-digit', month: 'short', year: 'numeric' }).format(new Date(`${value}T12:00:00`));
}

// Produit les initiales affichées dans les avatars des menus et espaces personnels.
function initials(name) {
  return name.split(' ').map((part) => part[0]).slice(0, 2).join('').toUpperCase();
}

// Protège les valeurs injectées dans le HTML des écrans rendus dynamiquement.
function escapeHtml(value = '') {
  return String(value).replace(/[&<>'"]/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#039;', '"': '&quot;' }[character]));
}

// Traduit le rôle du compte pour son affichage dans les menus et listes d’administration.
function roleLabel(role) {
  return { candidate: 'Candidat', recruiter: 'Recruteur', admin: 'Administrateur' }[role] || role;
}

// Traduit un statut métier pour les badges des offres et candidatures.
function statusLabel(status) {
  return { pending: 'En attente', accepted: 'Acceptée', rejected: 'Refusée', published: 'Publiée', closed: 'Fermée' }[status] || status;
}

// Associe un statut à sa classe visuelle pour colorer les badges dans l’interface.
function statusClass(status) {
  return { pending: 'warning', accepted: 'success', rejected: 'error', published: 'info', closed: 'neutral' }[status] || 'neutral';
}

// Change l’écran courant, remonte en haut de page et relance le rendu après une navigation.
function setRoute(name, params = {}) {
  route = { name, params };
  window.scrollTo({ top: 0, behavior: 'smooth' });
  render();
}

// Intercepte les liens data-route de la navigation et des cartes pour afficher l’écran demandé.
function navigate(event) {
  const link = event.target.closest('[data-route]');
  if (!link) return;
  event.preventDefault();
  setRoute(link.dataset.route, link.dataset.id ? { id: link.dataset.id } : {});
}

// Affiche un message temporaire de l’interface (message de connexion, succès ou erreur).
function toast(message, kind = 'success') {
  const node = document.createElement('div');
  node.className = `toast toast-${kind}`;
  node.textContent = message;
  document.body.append(node);
  requestAnimationFrame(() => node.classList.add('is-visible'));
  setTimeout(() => { node.classList.remove('is-visible'); setTimeout(() => node.remove(), 250); }, 3000);
}

// Construit le lien de marque JobConnect, réutilisé dans les en-têtes et le pied de page.
function logo() {
  return `<a class="brand" href="#" data-route="home"><span class="brand-mark">jc</span><span>JobConnect</span></a>`;
}

// Construit l’en-tête public (navigation, connexion/compte et menu mobile) des pages publiques.
function publicHeader() {
  const user = currentUser();
  return `<header class="site-header container">
    ${logo()}
    <nav class="main-nav">
      <a href="#" data-route="jobs">Explorer les offres</a>
      <a href="#" data-route="about">À propos</a>
      ${user ? `<a href="#" data-route="dashboard">Mon espace</a>` : `<a href="#" data-route="login">Se connecter</a>`}
    </nav>
    <div class="header-actions">
      ${user ? `<button class="avatar" data-action="account-menu" aria-label="Ouvrir le compte">${initials(user.name)}</button>` : `<a class="button button-dark button-small" href="#" data-route="register">Créer un compte ${icons.arrow}</a>`}
      <button class="mobile-menu" data-action="mobile-menu" aria-label="Menu">${icons.menu}</button>
    </div>
  </header>`;
}

// Construit la navigation adaptée au rôle dans les espaces candidat, recruteur et administration.
function privateHeader() {
  const user = currentUser();
  const nav = user.role === 'candidate'
    ? [['dashboard', 'Tableau de bord'], ['candidate-jobs', 'Offres'], ['candidate-applications', 'Mes candidatures'], ['candidate-profile', 'Mon profil']]
    : user.role === 'recruiter'
      ? [['dashboard', 'Tableau de bord'], ['recruiter-jobs', 'Mes offres'], ['recruiter-applications', 'Candidatures'], ['recruiter-company', 'Profil entreprise']]
      : [['dashboard', 'Tableau de bord'], ['admin-users', 'Utilisateurs'], ['admin-jobs', 'Offres']];
  return `<header class="site-header private-header container">
    ${logo()}
    <nav class="main-nav">${nav.map(([name, label]) => `<a href="#" class="${route.name === name ? 'active' : ''}" data-route="${name}">${label}</a>`).join('')}</nav>
    <div class="header-actions"><button class="avatar" data-action="account-menu" aria-label="Ouvrir le compte">${initials(user.name)}</button><button class="mobile-menu" data-action="mobile-menu" aria-label="Menu">${icons.menu}</button></div>
  </header>`;
}

// Enveloppe le contenu d’une page avec son en-tête et son pied de page selon le contexte d’accès.
function layout(content, options = {}) {
  const user = currentUser();
  const header = options.private && user ? privateHeader() : publicHeader();
  return `<div class="page-shell ${options.private ? 'private-shell' : ''}">${header}<main>${content}</main>${options.footer === false ? '' : footer()}</div>`;
}

// Construit le pied de page partagé par les pages publiques.
function footer() {
  return `<footer class="footer container"><div>${logo()}<p>Des opportunités qui font avancer votre avenir.</p></div><div class="footer-links"><a href="#" data-route="jobs">Les offres</a><a href="#" data-route="about">Notre mission</a><a href="#" data-route="register">Rejoindre JobConnect</a></div><p class="footer-copy">© 2026 JobConnect</p></footer>`;
}

// Construit le formulaire de recherche (recherche / filtre), réutilisé sur l’accueil et les listes d’offres.
function heroSearch(initial = {}) {
  return `<form class="search-panel" data-form="job-search">
    <label><span>Titre / mot-clé</span><input name="query" value="${escapeHtml(initial.query || '')}" placeholder="Ex. développeur web, comptable" /></label>
    <label><span>Ville</span><input name="city" value="${escapeHtml(initial.city || '')}" placeholder="Ex. Marrakech, Rabat" /></label>
    <label><span>Type de contrat</span><select name="contract"><option value="">Tous les contrats</option>${['CDI', 'CDD', 'Stage'].map((value) => `<option ${initial.contract === value ? 'selected' : ''}>${value}</option>`).join('')}</select></label>
    <button class="button button-dark" type="submit">${icons.search} Rechercher</button>
  </form>`;
}

// Construit une carte d’offre avec un lien vers sa fiche détaillée ; affichée dans les listes et l’accueil.
function jobCard(job, featured = false) {
  const accent = ['blue', 'orange', 'green'][job.id % 3];
  return `<article class="job-card ${featured ? 'job-card-featured' : ''}">
    <div class="job-card-top"><span class="company-bubble ${accent}">${escapeHtml(job.company[0])}</span><span class="date-pill">${formatDate(job.date)}</span></div>
    <p class="eyebrow">${escapeHtml(job.company)}</p>
    <h3>${escapeHtml(job.title)}</h3>
    <p class="job-meta">${escapeHtml(job.contract)} <span>·</span> ${escapeHtml(job.city)} <span>·</span> ${escapeHtml(job.skills.split(',')[0])}</p>
    <p class="job-salary">${escapeHtml(job.salary || 'Salaire non précisé')}</p>
    <div class="card-footer"><span class="status-dot ${statusClass(job.status)}">${statusLabel(job.status)}</span><a class="button ${featured ? 'button-light' : 'button-dark'} button-small" href="#" data-route="job-detail" data-id="${job.id}">Détails ${icons.arrow}</a></div>
  </article>`;
}

// Rend la page d’accueil : présentation, recherche et sélection d’offres récentes.
function homePage() {
  const jobs = visibleJobs().filter((job) => job.status === 'published').slice(0, 3);
  return layout(`<section class="hero container">
    <div class="hero-copy"><span class="kicker">La prochaine étape commence ici</span><h1>Trouvez un travail qui vous ressemble.</h1><p>JobConnect rapproche les talents et les entreprises qui partagent la même ambition.</p><div class="hero-actions"><a class="button button-dark" href="#" data-route="jobs">Explorer les offres ${icons.arrow}</a><a class="text-link" href="#" data-route="register">Je recrute des talents</a></div></div>
    <div class="hero-visual"><div class="hero-note"><strong>Des choix plus simples.</strong><span>Des parcours plus humains.</span></div><div class="hero-orbit orbit-one"></div><div class="hero-orbit orbit-two"></div><div class="hero-card"><span class="company-bubble green">S</span><div><strong>Ingénieur data</strong><span>Sahara Analytics · Rabat</span></div><span class="mini-arrow">↗</span></div><div class="hero-stat"><strong>1 240+</strong><span>offres actives</span></div></div>
  </section><section class="home-search container"><div><span class="kicker">Votre recherche</span><h2>Une opportunité peut changer votre trajectoire.</h2></div>${heroSearch()}</section><section class="section container"><div class="section-heading"><div><span class="kicker">Sélection du moment</span><h2>Les offres récentes</h2></div><a class="text-link" href="#" data-route="jobs">Voir toutes les offres ${icons.arrow}</a></div><div class="jobs-grid">${jobs.map((job, index) => jobCard(job, index === 1)).join('')}</div></section><section class="benefits container"><div><span class="kicker">Pourquoi JobConnect</span><h2>Tout ce qu’il faut pour avancer sereinement.</h2></div><div class="benefits-grid"><div class="benefit"><span class="benefit-number">01</span><h3>Des offres ciblées</h3><p>Explorez des opportunités sélectionnées pour faire progresser votre parcours.</p></div><div class="benefit"><span class="benefit-number">02</span><h3>Un profil qui vous ressemble</h3><p>Présentez vos expériences et vos envies aux entreprises qui recrutent.</p></div><div class="benefit"><span class="benefit-number">03</span><h3>Un suivi clair</h3><p>Gardez une vue simple sur chaque candidature, de l’envoi à la décision.</p></div></div></section><section class="cta container"><div><span class="kicker">Prêt à commencer ?</span><h2>Votre prochaine opportunité est peut-être déjà là.</h2></div><a class="button button-light" href="#" data-route="register">Créer mon compte ${icons.arrow}</a></section>`, { footer: true });
}

// Rend la page publique des offres (recherche / filtre) selon les critères du formulaire.
function jobsPage() {
  const params = route.params;
  const filtered = visibleJobs().filter((job) => {
    const haystack = `${job.title} ${job.company} ${job.skills}`.toLowerCase();
    return (!params.query || haystack.includes(params.query.toLowerCase())) && (!params.city || job.city.toLowerCase().includes(params.city.toLowerCase())) && (!params.contract || job.contract === params.contract);
  });
  return layout(`<section class="page-intro container"><span class="kicker">Opportunités sélectionnées</span><h1>Les offres qui peuvent changer la suite.</h1><p>Recherchez une mission qui correspond à vos compétences, vos envies et votre quotidien.</p></section><div class="container">${heroSearch(params)}<div class="results-head"><div><span class="kicker">Résultats de recherche</span><h2>${filtered.length} offre${filtered.length > 1 ? 's' : ''} disponible${filtered.length > 1 ? 's' : ''}</h2></div><span class="result-note">Mise à jour quotidiennement</span></div>${filtered.length ? `<div class="jobs-grid">${filtered.map((job) => jobCard(job)).join('')}</div>` : emptyState('Aucune offre ne correspond à votre recherche.', 'Essayez une autre ville ou un autre mot-clé.')}</div>`, { footer: true });
}

// Rend la fiche d’une offre et son état de candidature, avec accès à l’action « Postuler ».
function jobDetailPage() {
  const job = jobById(route.params.id);
  if (!job || job.deleted) return layout(emptyState('Cette offre n’est plus disponible.', 'Découvrez nos autres opportunités.', 'jobs'), { footer: true });
  const user = currentUser();
  const existing = user?.role === 'candidate' ? state.applications.find((application) => application.candidateId === user.id && application.jobId === job.id) : null;
  return layout(`<section class="detail-page container"><a class="back-link" href="#" data-route="jobs">← Retour aux offres</a><div class="detail-layout"><article class="detail-main"><div class="detail-company"><span class="company-bubble blue">${escapeHtml(job.company[0])}</span><div><strong>${escapeHtml(job.company)}</strong><span>${escapeHtml(job.city)}</span></div></div><span class="kicker">${statusLabel(job.status)} · ${formatDate(job.date)}</span><h1>${escapeHtml(job.title)}</h1><div class="detail-tags"><span>${escapeHtml(job.contract)}</span><span>${escapeHtml(job.city)}</span><span>${escapeHtml(job.skills)}</span></div><div class="detail-section"><h2>À propos du poste</h2><p>${escapeHtml(job.description)}</p></div><div class="detail-section"><h2>Ce que nous recherchons</h2><p>${escapeHtml(job.requirements)}</p></div></article><aside class="detail-aside"><div class="apply-card"><span class="kicker">Votre prochaine étape</span><h2>${existing ? 'Votre candidature est envoyée.' : job.status === 'closed' ? 'Cette offre est fermée.' : 'Prêt à postuler ?'}</h2><p>${existing ? 'Vous pouvez suivre son évolution depuis votre espace.' : job.status === 'closed' ? 'Consultez nos autres opportunités ouvertes.' : `Candidatures ouvertes jusqu’au ${formatDate(job.deadline)}.`}</p>${existing ? `<a class="button button-dark full-width" href="#" data-route="candidate-application" data-id="${existing.id}">Voir ma candidature ${icons.arrow}</a>` : job.status === 'closed' ? `<a class="button button-dark full-width" href="#" data-route="jobs">Voir les offres</a>` : `<button class="button button-dark full-width" data-action="start-application" data-id="${job.id}">Postuler à cette offre ${icons.arrow}</button>`}</div><div class="detail-fact"><span>Rémunération</span><strong>${escapeHtml(job.salary)}</strong></div><div class="detail-fact"><span>Date limite</span><strong>${formatDate(job.deadline)}</strong></div></aside></div></section>`, { footer: true });
}

// Construit le message et le lien de sortie affichés lorsqu’une liste ou une fiche est vide/introuvable.
function emptyState(title, text, routeName = 'jobs') {
  return `<div class="empty-state"><span class="empty-icon">${icons.file}</span><h2>${title}</h2><p>${text}</p>${routeName ? `<a class="button button-dark" href="#" data-route="${routeName}">Retourner aux offres ${icons.arrow}</a>` : ''}</div>`;
}

// Rend les formulaires de connexion ou d’inscription (connexion / création de compte) accessibles depuis l’en-tête.
function authPage(mode = 'login') {
  const login = mode === 'login';
  return `<section class="auth-page"><div class="auth-brand">${logo()}</div><div class="auth-card"><span class="kicker">JobConnect</span><h1>${login ? 'Bon retour parmi nous.' : 'Construisons la suite ensemble.'}</h1><p>${login ? 'Accédez à votre espace personnel.' : 'Créez votre compte et commencez à explorer.'}</p><form data-form="auth" data-mode="${mode}">${!login ? `<label>Nom complet<input name="name" required placeholder="Votre nom ou entreprise" /></label><label>Je suis<select name="role"><option value="candidate">Candidat</option><option value="recruiter">Recruteur</option></select></label>` : ''}<label>Adresse e-mail<input name="email" type="email" required placeholder="nom@exemple.com" /></label><label>Mot de passe<input name="password" type="password" required minlength="6" placeholder="Votre mot de passe" /></label><button class="button button-dark full-width" type="submit">${login ? 'Se connecter' : 'Créer mon compte'} ${icons.arrow}</button></form><p class="auth-switch">${login ? 'Pas encore de compte ?' : 'Vous avez déjà un compte ?'} <a href="#" data-route="${login ? 'register' : 'login'}">${login ? 'Créer un compte' : 'Se connecter'}</a></p><a class="back-link" href="#" data-route="home">← Retour à l’accueil</a></div></section>`;
}

// Oriente l’écran « Tableau de bord » vers l’espace correspondant au rôle connecté.
function dashboardPage() {
  const user = currentUser();
  if (!user) return authPage('login');
  if (user.role === 'candidate') return candidateDashboard(user);
  if (user.role === 'recruiter') return recruiterDashboard(user);
  return adminDashboard(user);
}

// Construit une tuile de statistique réutilisée sur les tableaux de bord.
function statCard(label, value, dark = false, note = '') {
  return `<div class="stat-card ${dark ? 'stat-dark' : ''}"><span>${label}</span><strong>${value}</strong>${note ? `<small>${note}</small>` : ''}</div>`;
}

// Rend le tableau de bord candidat avec ses compteurs, dernières candidatures et raccourci profil.
function candidateDashboard(user) {
  const applications = state.applications.filter((application) => application.candidateId === user.id);
  const counts = { pending: applications.filter((application) => application.status === 'pending').length, accepted: applications.filter((application) => application.status === 'accepted').length, rejected: applications.filter((application) => application.status === 'rejected').length };
  return layout(`<section class="dashboard container"><div class="dashboard-heading"><div><span class="kicker">Espace candidat</span><h1>Bonjour, ${escapeHtml(user.name.split(' ')[0])}.</h1><p>Gardez le cap sur les opportunités qui vous ressemblent.</p></div><a class="button button-dark" href="#" data-route="candidate-jobs">Explorer les offres ${icons.arrow}</a></div><div class="stats-grid">${statCard('Candidatures envoyées', applications.length, true, 'Depuis votre inscription')}${statCard('En attente', counts.pending)}${statCard('Acceptées', counts.accepted)}${statCard('Refusées', counts.rejected)}</div><div class="dashboard-columns"><section class="panel"><div class="panel-heading"><div><span class="kicker">Votre activité</span><h2>Dernières candidatures</h2></div><a class="text-link" href="#" data-route="candidate-applications">Tout voir ${icons.arrow}</a></div>${applications.slice(-3).reverse().map(applicationRow).join('') || emptyState('Aucune candidature pour le moment.', 'Explorez les offres et trouvez votre prochaine opportunité.', 'candidate-jobs')}</section><aside class="panel accent-panel"><span class="kicker">Votre profil</span><h2>Un profil complet attire les bonnes opportunités.</h2><p>Ajoutez vos compétences et votre parcours pour être mieux repéré par les recruteurs.</p><a class="button button-dark" href="#" data-route="candidate-profile">Compléter mon profil ${icons.arrow}</a></aside></div></section>`, { private: true, footer: false });
}

// Construit une ligne de candidature récente, affichée sur le tableau de bord candidat.
function applicationRow(application) {
  const job = jobById(application.jobId);
  if (!job) return '';
  return `<a class="list-row" href="#" data-route="candidate-application" data-id="${application.id}"><span class="company-bubble small blue">${escapeHtml(job.company[0])}</span><span class="row-main"><strong>${escapeHtml(job.title)}</strong><small>${escapeHtml(job.company)} · envoyée le ${formatDate(application.appliedAt)}</small></span><span class="status-dot ${statusClass(application.status)}">${statusLabel(application.status)}</span>${icons.arrow}</a>`;
}

// Rend les offres ouvertes dans l’espace candidat (recherche / filtre), avec le formulaire de recherche.
function candidateJobsPage() {
  return layout(`<section class="page-intro container"><span class="kicker">Espace candidat</span><h1>Explorez les offres.</h1><p>Les opportunités ouvertes sont à portée de recherche.</p></section><div class="container">${heroSearch(route.params)}<div class="jobs-grid">${visibleJobs().filter((job) => job.status === 'published').filter((job) => !route.params.query || `${job.title} ${job.skills}`.toLowerCase().includes(route.params.query.toLowerCase())).map((job) => jobCard(job)).join('')}</div></div>`, { private: true, footer: false });
}

// Rend la liste des candidatures personnelles et leurs liens vers les détails.
function candidateApplicationsPage() {
  const user = currentUser();
  const applications = state.applications.filter((application) => application.candidateId === user.id);
  return layout(`<section class="page-intro container"><span class="kicker">Espace candidat</span><h1>Mes candidatures</h1><p>Suivez l’état de chacune de vos démarches.</p></section><div class="container"><div class="filter-pills"><a class="pill active" href="#" data-route="candidate-applications">Toutes (${applications.length})</a><a class="pill" href="#" data-route="candidate-applications" data-filter="pending">En attente</a><a class="pill" href="#" data-route="candidate-applications" data-filter="accepted">Acceptées</a><a class="pill" href="#" data-route="candidate-applications" data-filter="rejected">Refusées</a></div><div class="applications-grid">${applications.map((application) => applicationCard(application)).join('') || emptyState('Vous n’avez pas encore postulé.', 'Trouvez une offre qui vous correspond.', 'candidate-jobs')}</div></div>`, { private: true, footer: false });
}

// Construit une carte de candidature utilisée dans la liste du candidat.
function applicationCard(application) {
  const job = jobById(application.jobId);
  if (!job) return '';
  return `<article class="application-card"><div class="job-card-top"><span class="company-bubble ${application.status === 'accepted' ? 'green' : application.status === 'rejected' ? 'orange' : 'blue'}">${escapeHtml(job.company[0])}</span><span class="date-pill">Envoyée le ${formatDate(application.appliedAt)}</span></div><p class="eyebrow">${escapeHtml(job.company)}</p><h3>${escapeHtml(job.title)}</h3><div class="card-footer"><span class="status-dot ${statusClass(application.status)}">${statusLabel(application.status)}</span><a class="button button-outline button-small" href="#" data-route="candidate-application" data-id="${application.id}">Détails ${icons.arrow}</a></div></article>`;
}

// Rend le détail d’une candidature côté candidat : poste, message, statut et nom du CV.
function candidateApplicationPage() {
  const application = applicationById(route.params.id);
  const job = application ? jobById(application.jobId) : null;
  if (!application || !job) return layout(emptyState('Candidature introuvable.', 'Retournez à la liste de vos candidatures.', 'candidate-applications'), { private: true, footer: false });
  return layout(`<section class="detail-page container"><a class="back-link" href="#" data-route="candidate-applications">← Mes candidatures</a><div class="detail-layout"><article class="detail-main"><span class="kicker">Candidature envoyée le ${formatDate(application.appliedAt)}</span><h1>${escapeHtml(job.title)}</h1><div class="detail-company"><span class="company-bubble blue">${escapeHtml(job.company[0])}</span><div><strong>${escapeHtml(job.company)}</strong><span>${escapeHtml(job.city)} · ${escapeHtml(job.contract)}</span></div></div><div class="detail-section"><h2>Votre message</h2><p>${escapeHtml(application.motivation || 'Aucun message de motivation ajouté.')}</p></div></article><aside class="detail-aside"><div class="apply-card"><span class="kicker">État de la candidature</span><span class="large-status ${statusClass(application.status)}">${statusLabel(application.status)}</span><p>${application.status === 'pending' ? 'Le recruteur étudie actuellement votre profil.' : application.status === 'accepted' ? 'Félicitations, le recruteur a retenu votre candidature.' : 'Cette candidature n’a pas été retenue cette fois.'}</p><div class="cv-file">${icons.file}<span>${escapeHtml(application.cvName)}</span></div></div></aside></div></section>`, { private: true, footer: false });
}

// Rend le formulaire de profil candidat accessible depuis « Mon profil ».
function candidateProfilePage() {
  const user = currentUser();
  const profile = state.profiles[user.id] || {};
  return layout(`<section class="page-intro container"><span class="kicker">Espace candidat</span><h1>Mon profil</h1><p>Présentez votre parcours avec les informations qui comptent.</p></section><div class="container form-layout"><form class="form-card" data-form="candidate-profile"><div class="form-card-heading"><div class="avatar large">${initials(user.name)}</div><div><h2>${escapeHtml(user.name)}</h2><p>${escapeHtml(user.email)}</p></div></div><label>Titre professionnel<input name="title" required value="${escapeHtml(profile.title || '')}" placeholder="Ex. Développeuse web" /></label><div class="form-row"><label>Ville<input name="city" required value="${escapeHtml(profile.city || '')}" placeholder="Votre ville" /></label><label>Téléphone<input name="phone" value="${escapeHtml(profile.phone || '')}" placeholder="+212 ..." /></label></div><label>Compétences<input name="skills" required value="${escapeHtml(profile.skills || '')}" placeholder="Laravel, Figma, gestion de projet" /></label><label>À propos de vous<textarea name="bio" rows="5" placeholder="Parlez de votre parcours...">${escapeHtml(profile.bio || '')}</textarea></label><button class="button button-dark" type="submit">Enregistrer mon profil ${icons.arrow}</button></form><aside class="profile-side"><span class="kicker">Conseil</span><h2>Les détails font la différence.</h2><p>Un titre clair et quelques compétences pertinentes permettent aux recruteurs de comprendre rapidement votre valeur.</p><div class="profile-check">${icons.check} Profil visible dans vos candidatures</div></aside></div>`, { private: true, footer: false });
}

// Rend le tableau de bord recruteur avec les offres, candidatures reçues et raccourcis de gestion.
function recruiterDashboard(user) {
  const jobs = state.jobs.filter((job) => job.ownerId === user.id && !job.deleted);
  const applications = state.applications.filter((application) => jobs.some((job) => job.id === application.jobId));
  const pending = applications.filter((application) => application.status === 'pending').length;
  return layout(`<section class="dashboard container"><div class="dashboard-heading"><div><span class="kicker">Espace recruteur</span><h1>Bonjour, ${escapeHtml((state.profiles[user.id]?.company || user.name))}.</h1><p>Suivez vos recrutements et les talents qui vous rejoignent.</p></div><a class="button button-dark" href="#" data-route="recruiter-job-new">Publier une offre ${icons.arrow}</a></div><div class="stats-grid">${statCard('Offres publiées', jobs.filter((job) => job.status === 'published').length, true)}${statCard('En attente', pending)}${statCard('Candidatures reçues', applications.length)}${statCard('Offres fermées', jobs.filter((job) => job.status === 'closed').length)}</div><div class="dashboard-columns"><section class="panel"><div class="panel-heading"><div><span class="kicker">Vos recrutements</span><h2>Offres récentes</h2></div><a class="text-link" href="#" data-route="recruiter-jobs">Tout voir ${icons.arrow}</a></div>${jobs.slice(0, 3).map(recruiterJobRow).join('') || emptyState('Vous n’avez pas encore publié d’offre.', 'Publiez votre première opportunité.', 'recruiter-job-new')}</section><aside class="panel accent-panel"><span class="kicker">À ne pas manquer</span><h2>${pending} candidature${pending !== 1 ? 's' : ''} attend${pending !== 1 ? 'ent' : ''} votre réponse.</h2><p>Une réponse rapide améliore l’expérience des candidats et votre image employeur.</p><a class="button button-dark" href="#" data-route="recruiter-applications">Voir les candidatures ${icons.arrow}</a></aside></div></section>`, { private: true, footer: false });
}

// Construit une ligne d’offre avec son nombre de candidatures, réutilisée dans les espaces recruteur/admin.
function recruiterJobRow(job) {
  const count = state.applications.filter((application) => application.jobId === job.id).length;
  return `<a class="list-row" href="#" data-route="recruiter-job-edit" data-id="${job.id}"><span class="company-bubble small ${job.status === 'published' ? 'blue' : 'orange'}">${escapeHtml(job.title[0])}</span><span class="row-main"><strong>${escapeHtml(job.title)}</strong><small>${escapeHtml(job.contract)} · ${escapeHtml(job.city)} · ${count} candidature${count !== 1 ? 's' : ''}</small></span><span class="status-dot ${statusClass(job.status)}">${statusLabel(job.status)}</span>${icons.arrow}</a>`;
}

// Rend la liste des offres appartenant au recruteur, avec le raccourci de création.
function recruiterJobsPage() {
  const user = currentUser();
  const jobs = state.jobs.filter((job) => job.ownerId === user.id && !job.deleted);
  return layout(`<section class="page-intro container"><span class="kicker">Espace recruteur</span><h1>Mes offres</h1><p>Publiez, mettez à jour et suivez vos opportunités.</p></section><div class="container"><div class="section-toolbar"><div class="filter-pills"><span class="pill active">Toutes (${jobs.length})</span><span class="pill">Publiées</span><span class="pill">Fermées</span></div><a class="button button-dark" href="#" data-route="recruiter-job-new">Nouvelle offre ${icons.arrow}</a></div><div class="jobs-grid">${jobs.map((job) => jobCard(job)).join('') || emptyState('Aucune offre publiée.', 'Commencez par créer votre première offre.', 'recruiter-job-new')}</div></div>`, { private: true, footer: false });
}

// Rend le formulaire de création ou modification d’offre dans l’espace recruteur.
function jobFormPage(id = null) {
  const user = currentUser();
  const job = id ? jobById(id) : null;
  const profile = state.profiles[user.id] || {};
  return layout(`<section class="page-intro container"><span class="kicker">Espace recruteur</span><h1>${job ? 'Modifier l’offre' : 'Publier une offre'}</h1><p>${job ? 'Gardez les informations de votre opportunité à jour.' : 'Présentez clairement le poste et attirez les bons profils.'}</p></section><div class="container form-layout"><form class="form-card" data-form="job" data-id="${job?.id || ''}"><label>Titre du poste<input name="title" required value="${escapeHtml(job?.title || '')}" placeholder="Ex. Développeur web junior" /></label><div class="form-row"><label>Ville<input name="city" required value="${escapeHtml(job?.city || '')}" placeholder="Marrakech" /></label><label>Type de contrat<select name="contract" required>${['CDI', 'CDD', 'Stage'].map((value) => `<option ${job?.contract === value ? 'selected' : ''}>${value}</option>`).join('')}</select></label></div><label>Rémunération<input name="salary" value="${escapeHtml(job?.salary || '')}" placeholder="Ex. 6 000 – 8 000 MAD" /></label><label>Compétences clés<input name="skills" required value="${escapeHtml(job?.skills || '')}" placeholder="Laravel, JavaScript, communication" /></label><label>Description du poste<textarea name="description" rows="5" required placeholder="Présentez la mission..."><span></span>${escapeHtml(job?.description || '')}</textarea></label><label>Profil recherché<textarea name="requirements" rows="5" required placeholder="Décrivez les compétences attendues...">${escapeHtml(job?.requirements || '')}</textarea></label><div class="form-row"><label>Date de publication<input name="date" type="date" required value="${job?.date || new Date().toISOString().slice(0, 10)}" /></label><label>Date limite<input name="deadline" type="date" required value="${job?.deadline || ''}" /></label></div><button class="button button-dark" type="submit">${job ? 'Enregistrer les modifications' : 'Publier cette offre'} ${icons.arrow}</button>${job ? `<button class="button button-outline danger-button" type="button" data-action="delete-job" data-id="${job.id}">Supprimer logiquement l’offre</button>` : ''}</form><aside class="profile-side"><span class="kicker">${escapeHtml(profile.company || user.name)}</span><h2>Une offre claire attire les bons candidats.</h2><p>Utilisez un titre précis, détaillez les missions et indiquez les compétences réellement nécessaires.</p><div class="profile-check">${icons.check} Offre visible après publication</div></aside></div>`, { private: true, footer: false });
}

// Rend le formulaire « Profil entreprise » de l’espace recruteur.
function recruiterCompanyPage() {
  const user = currentUser();
  const profile = state.profiles[user.id] || {};
  return layout(`<section class="page-intro container"><span class="kicker">Espace recruteur</span><h1>Profil entreprise</h1><p>Donnez envie aux talents de découvrir votre environnement.</p></section><div class="container form-layout"><form class="form-card" data-form="company-profile"><label>Nom de l’entreprise<input name="company" required value="${escapeHtml(profile.company || '')}" /></label><label>Secteur d’activité<input name="sector" required value="${escapeHtml(profile.sector || '')}" placeholder="Services numériques" /></label><label>Description<textarea name="description" rows="5" required>${escapeHtml(profile.description || '')}</textarea></label><div class="form-row"><label>Site internet<input name="website" value="${escapeHtml(profile.website || '')}" placeholder="votre-site.ma" /></label><label>Téléphone<input name="phone" value="${escapeHtml(profile.phone || '')}" placeholder="+212 ..." /></label></div><label>Adresse<input name="address" value="${escapeHtml(profile.address || '')}" placeholder="Casablanca" /></label><button class="button button-dark" type="submit">Enregistrer le profil ${icons.arrow}</button></form><aside class="profile-side"><span class="kicker">Votre marque employeur</span><h2>Un profil complet rassure les candidats.</h2><p>Présentez votre mission, votre secteur et votre façon de travailler pour créer une première impression forte.</p></aside></div>`, { private: true, footer: false });
}

// Rend la liste des candidatures reçues pour les offres du recruteur.
function recruiterApplicationsPage() {
  const user = currentUser();
  const jobs = state.jobs.filter((job) => job.ownerId === user.id);
  const applications = state.applications.filter((application) => jobs.some((job) => job.id === application.jobId));
  return layout(`<section class="page-intro container"><span class="kicker">Espace recruteur</span><h1>Candidatures reçues</h1><p>Découvrez les profils intéressés par vos opportunités.</p></section><div class="container"><div class="filter-pills"><span class="pill active">Toutes (${applications.length})</span><span class="pill">En attente</span><span class="pill">Acceptées</span><span class="pill">Refusées</span></div><div class="applications-grid">${applications.map(recruiterApplicationCard).join('') || emptyState('Aucune candidature reçue.', 'Publiez une offre pour commencer à rencontrer des talents.', 'recruiter-jobs')}</div></div>`, { private: true, footer: false });
}

// Construit une carte candidat pour la liste « Candidatures reçues » du recruteur.
function recruiterApplicationCard(application) {
  const candidate = userById(application.candidateId);
  const job = jobById(application.jobId);
  const profile = state.profiles[application.candidateId] || {};
  if (!candidate || !job) return '';
  return `<article class="application-card recruiter-application"><div class="candidate-head"><span class="avatar">${initials(candidate.name)}</span><div><h3>${escapeHtml(candidate.name)}</h3><p>${escapeHtml(profile.city || 'Ville non renseignée')} · reçue le ${formatDate(application.appliedAt)}</p></div></div><div class="candidate-job"><strong>${escapeHtml(job.title)}</strong><span>${escapeHtml(profile.title || 'Profil candidat')}</span></div><div class="application-actions"><span class="status-dot ${statusClass(application.status)}">${statusLabel(application.status)}</span><a class="button button-outline button-small" href="#" data-route="recruiter-application" data-id="${application.id}">Voir le profil ${icons.arrow}</a></div></article>`;
}

// Rend le profil candidat et les commandes accepter/refuser sur le détail d’une candidature recruteur.
function recruiterApplicationPage() {
  const application = applicationById(route.params.id);
  const candidate = application ? userById(application.candidateId) : null;
  const job = application ? jobById(application.jobId) : null;
  const profile = candidate ? state.profiles[candidate.id] || {} : {};
  if (!application || !candidate || !job) return layout(emptyState('Candidature introuvable.', 'Retournez à la liste des candidatures.', 'recruiter-applications'), { private: true, footer: false });
  return layout(`<section class="detail-page container"><a class="back-link" href="#" data-route="recruiter-applications">← Candidatures reçues</a><div class="detail-layout"><article class="detail-main"><div class="candidate-profile-head"><span class="avatar large">${initials(candidate.name)}</span><div><span class="kicker">Candidature pour ${escapeHtml(job.title)}</span><h1>${escapeHtml(candidate.name)}</h1><p>${escapeHtml(profile.title || 'Profil candidat')} · ${escapeHtml(profile.city || 'Ville non renseignée')}</p></div></div><div class="detail-section"><h2>À propos</h2><p>${escapeHtml(profile.bio || 'Le candidat n’a pas encore ajouté de présentation.')}</p></div><div class="detail-section"><h2>Compétences</h2><div class="detail-tags"><span>${escapeHtml(profile.skills || 'Non renseignées')}</span></div></div></article><aside class="detail-aside"><div class="apply-card"><span class="kicker">Décision</span><span class="large-status ${statusClass(application.status)}">${statusLabel(application.status)}</span><p>${application.status === 'pending' ? 'Choisissez une décision pour faire avancer cette candidature.' : 'Cette décision est définitive dans cette version.'}</p><div class="cv-file">${icons.file}<span>${escapeHtml(application.cvName)}</span></div>${application.status === 'pending' ? `<div class="decision-actions"><button class="button button-dark full-width" data-action="application-status" data-status="accepted" data-id="${application.id}">Accepter la candidature</button><button class="button button-outline full-width" data-action="application-status" data-status="rejected" data-id="${application.id}">Refuser la candidature</button></div>` : ''}</div></aside></div></section>`, { private: true, footer: false });
}

// Rend le tableau de bord administrateur avec les statistiques, utilisateurs et offres récentes.
function adminDashboard() {
  const activeJobs = visibleJobs().filter((job) => job.status === 'published').length;
  return layout(`<section class="dashboard container"><div class="dashboard-heading"><div><span class="kicker">Administration</span><h1>Pilotez JobConnect.</h1><p>Une vision globale de la communauté et des opportunités.</p></div></div><div class="stats-grid">${statCard('Utilisateurs', state.users.length, true)}${statCard('Candidats', state.users.filter((user) => user.role === 'candidate').length)}${statCard('Recruteurs', state.users.filter((user) => user.role === 'recruiter').length)}${statCard('Offres publiées', activeJobs)}</div><div class="dashboard-columns"><section class="panel"><div class="panel-heading"><div><span class="kicker">Dernières inscriptions</span><h2>Utilisateurs</h2></div><a class="text-link" href="#" data-route="admin-users">Gérer ${icons.arrow}</a></div>${state.users.slice(-4).reverse().map(adminUserRow).join('')}</section><section class="panel"><div class="panel-heading"><div><span class="kicker">Modération</span><h2>Dernières offres</h2></div><a class="text-link" href="#" data-route="admin-jobs">Gérer ${icons.arrow}</a></div>${visibleJobs().slice(-3).reverse().map(recruiterJobRow).join('')}</section></div></section>`, { private: true, footer: false });
}

// Construit une ligne utilisateur avec son état et son action de suspension/réactivation.
function adminUserRow(user) {
  return `<div class="list-row"><span class="avatar">${initials(user.name)}</span><span class="row-main"><strong>${escapeHtml(user.name)}</strong><small>${escapeHtml(user.email)} · ${roleLabel(user.role)}</small></span><span class="status-dot ${user.active ? 'success' : 'error'}">${user.active ? 'Actif' : 'Suspendu'}</span><button class="button button-outline button-small" data-action="toggle-user" data-id="${user.id}">${user.active ? 'Désactiver' : 'Réactiver'}</button></div>`;
}

// Rend le tableau de gestion des comptes dans l’écran « Utilisateurs » de l’administration.
function adminUsersPage() {
  return layout(`<section class="page-intro container"><span class="kicker">Administration</span><h1>Utilisateurs</h1><p>Consultez, désactivez ou réactivez les comptes de la plateforme.</p></section><div class="container"><div class="admin-table"><div class="table-row table-head"><span>Utilisateur</span><span>Rôle</span><span>Compte</span><span>Action</span></div>${state.users.map((user) => `<div class="table-row"><span class="user-cell"><span class="avatar small">${initials(user.name)}</span><strong>${escapeHtml(user.name)}</strong><small>${escapeHtml(user.email)}</small></span><span>${roleLabel(user.role)}</span><span><span class="status-dot ${user.active ? 'success' : 'error'}">${user.active ? 'Actif' : 'Suspendu'}</span></span><span>${user.role === 'admin' ? '<em>Protégé</em>' : `<button class="button button-outline button-small" data-action="toggle-user" data-id="${user.id}">${user.active ? 'Désactiver' : 'Réactiver'}</button>`}</span></div>`).join('')}</div></div>`, { private: true, footer: false });
}

// Rend le tableau de modération des offres dans l’écran d’administration.
function adminJobsPage() {
  return layout(`<section class="page-intro container"><span class="kicker">Administration</span><h1>Contrôle des offres</h1><p>Vérifiez les publications et intervenez si nécessaire.</p></section><div class="container"><div class="admin-table"><div class="table-row table-head"><span>Offre</span><span>Entreprise</span><span>Statut</span><span>Action</span></div>${state.jobs.filter((job) => !job.deleted).map((job) => `<div class="table-row"><span class="user-cell"><span class="company-bubble small blue">${escapeHtml(job.company[0])}</span><strong>${escapeHtml(job.title)}</strong><small>${escapeHtml(job.city)} · ${escapeHtml(job.contract)}</small></span><span>${escapeHtml(job.company)}</span><span><span class="status-dot ${statusClass(job.status)}">${statusLabel(job.status)}</span></span><span><button class="button button-outline button-small" data-action="admin-close-job" data-id="${job.id}">${job.status === 'published' ? 'Fermer' : 'Rouvrir'}</button><button class="button button-outline button-small danger-button" data-action="delete-job" data-id="${job.id}">Supprimer</button></span></div>`).join('')}</div></div>`, { private: true, footer: false });
}

// Rend la page publique « À propos » présentant la mission et les valeurs de JobConnect.
function aboutPage() {
  return layout(`<section class="about-page container"><span class="kicker">Notre mission</span><h1>Créer des rencontres professionnelles plus simples et plus humaines.</h1><div class="about-grid"><p>JobConnect est un espace pensé pour rendre chaque étape plus claire : découvrir une opportunité, présenter son parcours et échanger avec les bonnes personnes.</p><p>Nous croyons qu’une bonne plateforme de recrutement doit laisser la place à l’essentiel : les compétences, les ambitions et la qualité de la rencontre.</p></div><div class="about-values"><div><span>01</span><h2>Clarté</h2><p>Des informations utiles, sans bruit.</p></div><div><span>02</span><h2>Confiance</h2><p>Un suivi lisible pour chaque démarche.</p></div><div><span>03</span><h2>Élan</h2><p>Des connexions qui font avancer.</p></div></div></section>`, { footer: true });
}

// Sélectionne la vue correspondant à la route active et l’injecte dans l’application (#app).
function render() {
  if (sessionId && !currentUser()) { sessionId = null; localStorage.removeItem(SESSION_KEY); }
  const pages = { home: homePage, jobs: jobsPage, 'job-detail': jobDetailPage, login: () => authPage('login'), register: () => authPage('register'), dashboard: dashboardPage, 'candidate-jobs': candidateJobsPage, 'candidate-applications': candidateApplicationsPage, 'candidate-application': candidateApplicationPage, 'candidate-profile': candidateProfilePage, 'recruiter-jobs': recruiterJobsPage, 'recruiter-job-new': () => jobFormPage(), 'recruiter-job-edit': () => jobFormPage(route.params.id), 'recruiter-company': recruiterCompanyPage, 'recruiter-applications': recruiterApplicationsPage, 'recruiter-application': recruiterApplicationPage, 'admin-users': adminUsersPage, 'admin-jobs': adminJobsPage, about: aboutPage };
  const view = pages[route.name] || homePage;
  app.innerHTML = view();
}

// Convertit les champs d’un formulaire en objet ; utilisé par les traitements de recherche et d’enregistrement.
function formData(form) {
  return Object.fromEntries(new FormData(form).entries());
}

// Lit les critères de recherche / filtre et ouvre la liste d’offres adaptée à l’utilisateur connecté.
function handleSearch(form) {
  const data = formData(form);
  const target = currentUser()?.role === 'candidate' ? 'candidate-jobs' : 'jobs';
  setRoute(target, data);
}

// Traite la connexion ou l’inscription (messages de connexion succès/erreur), puis ouvre le tableau de bord.
function handleAuth(form) {
  const data = formData(form);
  if (form.dataset.mode === 'login') {
    const user = state.users.find((item) => item.email.toLowerCase() === data.email.toLowerCase());
    if (!user || user.password !== data.password) return toast('Adresse e-mail ou mot de passe incorrect.', 'error');
    if (!user.active) return toast('Ce compte est suspendu. Contactez l’administration.', 'error');
    sessionId = user.id;
    localStorage.setItem(SESSION_KEY, String(sessionId));
    toast('Connexion réussie.');
    setRoute('dashboard');
    return;
  }
  if (state.users.some((user) => user.email.toLowerCase() === data.email.toLowerCase())) return toast('Cette adresse e-mail est déjà utilisée.', 'error');
  const id = Math.max(...state.users.map((user) => user.id)) + 1;
  state.users.push({ id, name: data.name, email: data.email, password: data.password, role: data.role, active: true });
  state.profiles[id] = data.role === 'candidate' ? {} : { company: data.name };
  saveState();
  sessionId = id;
  localStorage.setItem(SESSION_KEY, String(sessionId));
  toast('Votre compte est prêt.');
  setRoute('dashboard');
}

// Enregistre les informations saisies dans « Mon profil » côté candidat.
function handleCandidateProfile(form) {
  state.profiles[sessionId] = { ...state.profiles[sessionId], ...formData(form) };
  saveState();
  toast('Votre profil a été mis à jour.');
}

// Enregistre le profil entreprise et actualise le nom du compte recruteur.
function handleCompanyProfile(form) {
  const data = formData(form);
  state.profiles[sessionId] = { ...state.profiles[sessionId], ...data };
  const user = userById(sessionId);
  user.name = data.company;
  saveState();
  toast('Le profil entreprise a été mis à jour.');
}

// Valide puis crée ou met à jour une offre depuis le formulaire recruteur.
function handleJobForm(form) {
  const data = formData(form);
  if (data.deadline < data.date) return toast('La date limite doit être postérieure à la publication.', 'error');
  const company = state.profiles[sessionId]?.company || currentUser().name;
  if (form.dataset.id) {
    const job = jobById(form.dataset.id);
    Object.assign(job, data, { ownerId: sessionId, company });
    saveState();
    toast('L’offre a été mise à jour.');
    setRoute('recruiter-jobs');
    return;
  }
  const id = Math.max(...state.jobs.map((job) => job.id)) + 1;
  state.jobs.push({ id, ownerId: sessionId, company, ...data, status: 'published', deleted: false });
  saveState();
  toast('Votre offre est maintenant publiée.');
  setRoute('recruiter-jobs');
}

// Vérifie le compte et le rôle avant d’ouvrir le formulaire de candidature depuis la fiche d’offre.
function startApplication(jobId) {
  if (!currentUser()) return setRoute('login');
  if (currentUser().role !== 'candidate') return toast('Seuls les candidats peuvent postuler.', 'error');
  const job = jobById(jobId);
  const existing = state.applications.find((application) => application.candidateId === sessionId && application.jobId === job.id);
  if (existing) return setRoute('candidate-application', { id: existing.id });
  showApplicationModal(job);
}

// Construit la fenêtre modale de candidature et son formulaire de dépôt de CV.
function showApplicationModal(job) {
  const modal = document.createElement('div');
  modal.className = 'modal-backdrop';
  modal.innerHTML = `<div class="modal-card"><button class="modal-close" data-action="close-modal">${icons.close}</button><span class="kicker">Postuler à ${escapeHtml(job.company)}</span><h2>${escapeHtml(job.title)}</h2><p>Votre CV PDF est obligatoire pour envoyer cette candidature.</p><form data-form="application" data-job-id="${job.id}"><label>CV au format PDF<input name="cv" type="file" accept="application/pdf,.pdf" required /></label><small class="form-hint">5 Mo maximum · Le fichier est conservé dans votre espace sécurisé.</small><label>Message de motivation <span>(facultatif)</span><textarea name="motivation" rows="5" placeholder="Pourquoi ce poste vous intéresse-t-il ?"></textarea></label><button class="button button-dark full-width" type="submit">Envoyer ma candidature ${icons.arrow}</button></form></div>`;
  document.body.append(modal);
}

// Valide le CV puis enregistre la candidature envoyée depuis la modale de la fiche d’offre.
function handleApplication(form) {
  const file = form.elements.cv.files[0];
  if (!file || (file.type !== 'application/pdf' && !file.name.toLowerCase().endsWith('.pdf'))) return toast('Veuillez sélectionner un fichier PDF.', 'error');
  if (file.size > 5 * 1024 * 1024) return toast('Le CV ne doit pas dépasser 5 Mo.', 'error');
  const id = Math.max(...state.applications.map((application) => application.id)) + 1;
  const data = formData(form);
  state.applications.push({ id, candidateId: sessionId, jobId: Number(form.dataset.jobId), status: 'pending', motivation: data.motivation, cvName: file.name, appliedAt: new Date().toISOString().slice(0, 10) });
  saveState();
  document.querySelector('.modal-backdrop')?.remove();
  toast('Votre candidature a été envoyée.');
  setRoute('candidate-applications');
}

// Traite les boutons data-action : menus, candidature, décisions recruteur et modération admin.
function handleAction(action) {
  if (action.dataset.action === 'mobile-menu') return document.querySelector('.main-nav')?.classList.toggle('is-open');
  if (action.dataset.action === 'account-menu') return showAccountMenu(action);
  if (action.dataset.action === 'close-modal') return action.closest('.modal-backdrop')?.remove();
  if (action.dataset.action === 'start-application') return startApplication(Number(action.dataset.id));
  if (action.dataset.action === 'toggle-user') {
    const user = userById(action.dataset.id);
    if (user.role === 'admin') return;
    user.active = !user.active;
    saveState();
    toast(user.active ? 'Le compte a été réactivé.' : 'Le compte a été suspendu.');
    return render();
  }
  if (action.dataset.action === 'application-status') {
    const application = applicationById(action.dataset.id);
    application.status = action.dataset.status;
    saveState();
    toast(action.dataset.status === 'accepted' ? 'La candidature a été acceptée.' : 'La candidature a été refusée.');
    return render();
  }
  if (action.dataset.action === 'delete-job') {
    if (!window.confirm('Supprimer logiquement cette offre ? Les candidatures resteront conservées.')) return;
    const job = jobById(action.dataset.id);
    job.deleted = true;
    saveState();
    toast('L’offre a été retirée des listes.');
    return setRoute(currentUser().role === 'admin' ? 'admin-jobs' : 'recruiter-jobs');
  }
  if (action.dataset.action === 'admin-close-job') {
    const job = jobById(action.dataset.id);
    job.status = job.status === 'published' ? 'closed' : 'published';
    saveState();
    toast(job.status === 'published' ? 'L’offre a été rouverte.' : 'L’offre a été fermée.');
    return render();
  }
}

// Ouvre le menu du compte depuis l’avatar d’en-tête et gère la déconnexion.
function showAccountMenu(button) {
  document.querySelector('.account-menu')?.remove();
  const menu = document.createElement('div');
  menu.className = 'account-menu';
  menu.innerHTML = `<strong>${escapeHtml(currentUser().name)}</strong><span>${roleLabel(currentUser().role)}</span><button data-action="logout">Se déconnecter</button>`;
  button.parentElement.append(menu);
  // Efface la session et renvoie à l’accueil lorsque l’utilisateur choisit « Se déconnecter ».
  menu.querySelector('[data-action="logout"]').addEventListener('click', () => { sessionId = null; localStorage.removeItem(SESSION_KEY); menu.remove(); setRoute('home'); toast('Vous êtes déconnecté.'); });
}

// Délègue les clics des boutons data-action et des liens data-route présents dans tous les écrans.
document.addEventListener('click', (event) => {
  const action = event.target.closest('[data-action]');
  if (action) handleAction(action);
  navigate(event);
});

// Délègue les formulaires rendus dans les pages et appelle leur traitement selon data-form.
document.addEventListener('submit', (event) => {
  const form = event.target;
  if (!form.matches('[data-form]')) return;
  event.preventDefault();
  const type = form.dataset.form;
  if (type === 'job-search') handleSearch(form);
  if (type === 'auth') handleAuth(form);
  if (type === 'candidate-profile') handleCandidateProfile(form);
  if (type === 'company-profile') handleCompanyProfile(form);
  if (type === 'job') handleJobForm(form);
  if (type === 'application') handleApplication(form);
});

// Réaffiche l’écran courant lors du retour/avance du navigateur.
window.addEventListener('popstate', render);
render();
