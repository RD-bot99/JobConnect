import Aurora from './Aurora'
import { Head, Link, useForm, usePage } from '@inertiajs/react'
import {
    ArrowLeft,
    ArrowRight,
    BriefcaseBusiness,
    LoaderCircle,
    UserRound,
    Mail,
    LockKeyhole,
} from 'lucide-react'
import { Brand, ThemeToggle } from './UI'

export default function AuthForm({ register = false }) {
    const { urls, feedback } = usePage().props
    const title = register ? 'Créer un compte' : 'Connexion'
    const { data, setData, errors, post, processing, reset } = useForm({
        email: '',
        password: '',
        ...(register
            ? {
                  name: '',
                  role:
                      new URLSearchParams(location.search).get('role') === 'recruiter'
                          ? 'recruiter'
                          : 'candidate',
                  password_confirmation: '',
              }
            : { remember: false }),
    })

    function submit(event) {
        event.preventDefault()
        if (processing) return
        post(register ? urls.register : urls.login, {
            onFinish: () => reset(...(register ? ['password', 'password_confirmation'] : ['password'])),
        })
    }

    function field(name, label, type, autoComplete) {
        const Icon = type === 'email' ? Mail : type === 'password' ? LockKeyhole : UserRound
        return (
            <div className="authField">
                <label htmlFor={name}>
                    <Icon size={16} aria-hidden /> {label}
                </label>
                <input
                    id={name}
                    name={name}
                    type={type}
                    required
                    autoComplete={autoComplete}
                    value={data[name]}
                    onChange={(event) => setData(name, event.target.value)}
                    aria-invalid={!!errors[name]}
                    aria-describedby={errors[name] ? name + '-error' : undefined}
                />
                {errors[name] && (
                    <p role="alert" id={name + '-error'}>
                        {errors[name]}
                    </p>
                )}
            </div>
        )
    }

    return (
        <main className="authPage">
            <Head title={title} />
            <section className="brand">
                <Aurora />
                <Brand href={urls.home} />
                <div className="hidden lg:block">
                    <p className="mb-5 text-sm font-semibold uppercase tracking-widest text-indigo-200">
                        {register ? 'Premiers pas' : 'Votre espace'}
                    </p>
                    <p className="text-5xl leading-tight font-semibold tracking-tight">
                        {register
                            ? 'Une rencontre peut changer une carrière.'
                            : 'Reprenez là où vous en étiez.'}
                    </p>
                </div>
            </section>
            <section className="authFields">
                <ThemeToggle />
                <a href={urls.home} className="inline-flex items-center gap-2 text-sm">
                    <ArrowLeft size={16} />
                    Accueil
                </a>
                <h1 className="mt-5 mb-6 text-3xl font-bold tracking-tight">{title}</h1>
                {feedback.error && <p role="alert">{feedback.error}</p>}
                {feedback.success && <p role="status">{feedback.success}</p>}
                <form onSubmit={submit} className="grid gap-4" aria-busy={processing}>
                    {register && (
                        <>
                            <fieldset>
                                <legend>Je suis</legend>
                                <div className="grid grid-cols-2 gap-2">
                                    {[
                                        ['candidate', 'Candidat', UserRound],
                                        ['recruiter', 'Recruteur', BriefcaseBusiness],
                                    ].map(([role, label, Icon]) => (
                                        <label key={role} className="choice">
                                            <input
                                                type="radio"
                                                name="role"
                                                value={role}
                                                checked={role === data.role}
                                                onChange={() => setData('role', role)}
                                            />
                                            <Icon size={17} aria-hidden />
                                            {label}
                                        </label>
                                    ))}
                                </div>
                                {errors.role && <p role="alert">{errors.role}</p>}
                            </fieldset>
                            {field(
                                'name',
                                data.role === 'candidate' ? 'Nom complet' : 'Nom de l’entreprise',
                                'text',
                                data.role === 'candidate' ? 'name' : 'organization',
                            )}
                        </>
                    )}
                    {field('email', 'Adresse e-mail', 'email', 'email')}
                    {field(
                        'password',
                        register ? 'Mot de passe (8 caractères minimum)' : 'Mot de passe',
                        'password',
                        register ? 'new-password' : 'current-password',
                    )}
                    {register ? (
                        field(
                            'password_confirmation',
                            'Confirmer le mot de passe',
                            'password',
                            'new-password',
                        )
                    ) : (
                        <label className="flex items-center gap-2">
                            <input
                                type="checkbox"
                                name="remember"
                                checked={data.remember}
                                onChange={(event) => setData('remember', event.target.checked)}
                            />
                            Se souvenir de moi
                        </label>
                    )}
                    <button type="submit" disabled={processing}>
                        {register ? 'Créer mon compte' : 'Se connecter'}
                        {processing ? <LoaderCircle className="animate-spin" /> : <ArrowRight size={18} />}
                    </button>
                </form>
                <p className="mt-6 text-center text-sm">
                    {register ? 'Déjà inscrit ? ' : 'Nouveau sur JobConnect ? '}
                    <Link href={register ? urls.login : urls.register}>
                        {register ? 'Se connecter' : 'Créer un compte'}
                    </Link>
                </p>
            </section>
        </main>
    )
}
