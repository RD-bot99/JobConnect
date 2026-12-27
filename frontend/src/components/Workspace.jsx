import { Head, Link, usePage, router } from '@inertiajs/react'
import Aurora from './Aurora'
import { useEffect, useState } from 'react'
import {
    LayoutDashboard,
    BriefcaseBusiness,
    Files,
    Building2,
    UsersRound,
    ContactRound,
    Menu,
    LogOut,
    Compass,
} from 'lucide-react'
import { Brand, Button, Modal, ThemeToggle } from './UI'
import PublicHeader from './PublicHeader'

const navigation = {
    candidate: [
        ['offres', 'Explorer les offres', BriefcaseBusiness],
        ['candidatures', 'Mes candidatures', Files],
        ['profil', 'Mon profil', ContactRound],
    ],
    recruiter: [
        ['offres', 'Mes offres', BriefcaseBusiness],
        ['candidatures', 'Candidatures reçues', Files],
        ['entreprise', 'Mon entreprise', Building2],
    ],
    admin: [
        ['utilisateurs', 'Utilisateurs', UsersRound],
        ['offres', 'Gestion des offres', BriefcaseBusiness],
    ],
}
export const roles = { candidate: 'Candidat', recruiter: 'Recruteur', admin: 'Administrateur' }

function Navigation({ close }) {
    const {
        url,
        props: {
            auth: { user },
            urls,
        },
    } = usePage()
    const items = [['dashboard', 'Tableau de bord', LayoutDashboard], ...navigation[user.role]]
    return (
        <nav className="side" aria-label="Mon espace">
            <Brand href={urls.home} />
            <small>Espace {roles[user.role]}</small>
            {items.map(([path, name, Icon]) => {
                const target = '/' + user.role + '/' + path
                return (
                    <Link
                        key={path}
                        href={target}
                        onClick={close}
                        aria-current={url.startsWith(target) ? 'page' : undefined}
                    >
                        <Icon />
                        {name}
                    </Link>
                )
            })}
            <a href={urls.home}>
                <Compass />
                Accueil public
            </a>
            <button onClick={() => router.post(urls.logout)}>
                <LogOut />
                Déconnexion
            </button>
        </nav>
    )
}

function Notice({ type, message, temporary }) {
    const [visible, setVisible] = useState(true)
    useEffect(() => {
        if (!temporary) return
        const timer = setTimeout(() => setVisible(false), 5000)
        return () => clearTimeout(timer)
    }, [temporary])
    if (!visible) return null
    return (
        <p className={'notice ' + type} role={type === 'error' ? 'alert' : 'status'}>
            {message}
        </p>
    )
}

export default function Workspace({ title, caption, action, children, guest = false }) {
    const [menu, setMenu] = useState(false)
    const {
        auth: { user },
        feedback,
        loginSuccess,
        urls,
        aboutUrl,
        jobsUrl,
    } = usePage().props
    const content = (
        <main className="desk">
            <Head title={title} />
            {Object.entries(feedback).map(([type, message]) => (
                <Notice
                    key={type + message}
                    type={type}
                    message={message}
                    temporary={loginSuccess && type === 'success'}
                />
            ))}
            <div className={caption ? 'heading welcome pageBanner' : 'heading'}>
                {caption && <Aurora />}
                <div>
                    {caption && <small>{caption}</small>}
                    <h1>{title}</h1>
                </div>
                {action}
            </div>
            {children}
        </main>
    )
    if (guest)
        return (
            <div className="home publicPage">
                <PublicHeader />
                {content}
                <footer className="wrap row">
                    <Brand href={urls.home} />
                    <a href={aboutUrl}>À propos</a>
                    <a href={jobsUrl}>Offres d’emploi</a>
                </footer>
            </div>
        )
    return (
        <div className="workspace">
            <aside>
                <Navigation />
            </aside>
            <div>
                <div className="bar">
                    <Button variant="quiet mobile" aria-label="Menu" onClick={() => setMenu(true)}>
                        <Menu />
                    </Button>
                    <span>{roles[user.role]}</span>
                    <strong>{user.name}</strong>
                    <b>{user.name[0]}</b>
                    <ThemeToggle />
                </div>
                {content}
            </div>
            <Modal open={menu} close={() => setMenu(false)} title="Navigation" drawer>
                <Navigation close={() => setMenu(false)} />
            </Modal>
        </div>
    )
}
