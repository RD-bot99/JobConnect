import { useState } from 'react'
import { usePage } from '@inertiajs/react'
import { ArrowUpRight, Menu } from 'lucide-react'
import { Brand, Button, Sidebar, Modal, ThemeToggle } from './UI'

export default function PublicHeader() {
    const { urls, auth, jobsUrl, aboutUrl, dashboardUrl } = usePage().props
    const [open, setOpen] = useState(false)
    const links = (
        <>
            <a aria-current={location.pathname === '/' ? 'page' : undefined} href={urls.home}>
                Accueil
            </a>
            <a aria-current={location.pathname.startsWith('/offres') ? 'page' : undefined} href={jobsUrl}>
                Offres d’emploi
            </a>
            <a href="/#recruteurs" onClick={() => setOpen(false)}>
                Recruteurs
            </a>
            <a aria-current={location.pathname === '/a-propos' ? 'page' : undefined} href={aboutUrl}>
                À propos
            </a>
        </>
    )
    const account = auth.user ? (
        <Button href={dashboardUrl}>
            Mon espace <ArrowUpRight />
        </Button>
    ) : (
        <>
            <a href={urls.login}>Connexion</a>
            <Button href={urls.register}>
                Inscription <ArrowUpRight />
            </Button>
        </>
    )
    return (
        <header>
            <div className="wrap row">
                <Brand href={urls.home} />
                <nav aria-label="Navigation principale">{links}</nav>
                <ThemeToggle />
                <div className="account">{account}</div>
                <Button
                    variant="quiet mobile"
                    aria-label="Menu"
                    aria-expanded={open}
                    onClick={() => setOpen(true)}
                >
                    <Menu />
                </Button>
            </div>
            <Modal drawer open={open} close={() => setOpen(false)} title="JobConnect">
                <Sidebar>
                    {links}
                    {account}
                </Sidebar>
            </Modal>
        </header>
    )
}
