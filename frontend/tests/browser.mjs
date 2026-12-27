import { chromium } from 'playwright-core'
import assert from 'node:assert/strict'
import { execFileSync, spawn } from 'node:child_process'
import { readFileSync, readdirSync, mkdirSync, mkdtempSync, existsSync } from 'node:fs'
import { tmpdir } from 'node:os'
import { join } from 'node:path'
import { randomUUID } from 'node:crypto'
import { fileURLToPath } from 'node:url'

process.chdir(fileURLToPath(new URL('../../backend/', import.meta.url)))

const storage = mkdtempSync(join(tmpdir(), 'jobconnect-e2e-'))
for (const path of ['framework/sessions', 'framework/views', 'framework/cache', 'logs', 'app/private']) {
    mkdirSync(join(storage, path), { recursive: true })
}
const origin = 'http://127.0.0.1:8234'
const password = randomUUID()
const env = {
    ...process.env,
    DB_DATABASE: 'jobconnect_test',
    DB_URL: '',
    APP_ENV: 'local',
    LARAVEL_STORAGE_PATH: storage,
    SESSION_DRIVER: 'file',
    CACHE_STORE: 'array',
    APP_DEBUG: 'false',
    APP_URL: origin,
    ADMIN_EMAIL: 'admin-browser@example.org',
    ADMIN_PASSWORD: password,
    DEMO_ACCOUNT_PASSWORD: password,
}
assert(!existsSync('bootstrap/cache/config.php'), 'Configuration Laravel en cache')
const check = execFileSync(
    'php',
    ['artisan', 'tinker', '--execute=dump(DB::connection()->getDatabaseName());'],
    { env },
)
assert(check.toString().includes('"jobconnect_test"'))
execFileSync('php', ['artisan', 'db:seed'], { env })
const server = spawn(
    'php',
    [
        '-d',
        'variables_order=EGPCS',
        '-S',
        '127.0.0.1:8234',
        '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php',
    ],
    { cwd: 'public', windowsHide: true, env, stdio: 'ignore' },
)
let browser
try {
    browser = await chromium.launch({ channel: process.env.JC_BROWSER || 'msedge' })
    const failures = []
    const page = await browser.newPage({ acceptDownloads: true })
    page.setDefaultTimeout(20000)
    page.on('pageerror', (error) => failures.push(error.message))
    page.on('console', (message) => {
        // Les erreurs HTTP sont contrôlées ci-dessous avec les en-têtes de la réponse.
        if (message.text().startsWith('Failed to load resource: the server responded with a status of '))
            return
        if (message.type() === 'error') failures.push(message.text())
    })
    page.on('response', (res) => {
        if (
            res.status() === 409 &&
            res.headers()['x-inertia-location'] &&
            res.url() === origin + '/connexion'
        )
            return
        if (res.status() >= 400) failures.push([res.status(), res.url()])
    })
    async function inspect(path, shot) {
        if (path) {
            const response = await page.goto(origin + path)
            assert.equal(response.status(), 200, path)
        }
        await page.waitForSelector('h1')
        await page.evaluate(() => document.fonts.ready)
        for (const width of [375, 768, 1024, 1920, 1440]) {
            await page.setViewportSize({ width, height: 930 })
            const actual = await page.evaluate(() => document.documentElement.scrollWidth)
            if (actual > width) failures.push([page.url(), width, actual])
            if (shot && [375, 1440].includes(width) && process.env.JC_SCREENSHOTS) {
                const folder = process.env.JC_SCREENSHOT_DIR || '../docs/screenshots'
                mkdirSync(folder, { recursive: true })
                await page.screenshot({ path: join(folder, shot + '-' + width + '.png'), fullPage: true })
            }
        }
        console.log('OK', new URL(page.url()).pathname)
    }
    async function login(email, role) {
        await page.context().clearCookies()
        await page.goto(origin + '/connexion')
        await page.fill('#email', email)
        await page.fill('#password', password)
        await page.click('button[type=submit]')
        await page.waitForURL('**/' + role + '/dashboard')
        if (role === 'recruiter')
            await page.waitForSelector(
                '.desk section:has(a[href="/recruiter/candidatures"]) :is(.records, .empty)',
            )
        if (role === 'candidate') {
            const notice = page.locator('.notice.success')
            await notice.waitFor()
            const start = Date.now()
            await notice.waitFor({ state: 'hidden', timeout: 6000 })
            assert(Date.now() - start >= 4000)
        }
        await inspect(null, role)
    }
    async function follow(selector) {
        const href = await page.locator(selector).first().getAttribute('href')
        await inspect(new URL(href, origin).pathname)
    }
    await inspect('/', 'accueil')
    await page.getByRole('button', { name: 'Activer le mode sombre' }).click()
    await inspect('/', 'accueil-sombre')
    await page.waitForSelector('html[data-theme=dark]')
    await inspect('/a-propos')
    await inspect('/connexion', 'connexion')
    await inspect('/inscription', 'inscription')
    await inspect('/offres', 'offres')
    const cards = page.locator('.results .panel')
    const second = cards.nth(1)
    const secondTitle = await second.locator('h3').innerText()
    await second.locator('a').click()
    assert.equal(await page.locator('.preview h2').innerText(), secondTitle)
    await second.locator('.bookmark').click()
    await page.reload()
    await page.locator('.heading .saveAction').click()
    await page.waitForSelector('.results .panel:only-of-type')
    assert.equal(await cards.count(), 1)
    await page.locator('.heading .saveAction').click()
    await page.setViewportSize({ width: 375, height: 830 })
    await second.locator('a').click()
    await page.waitForSelector('.preview .backResults')
    assert.equal(await page.locator('.preview h2').innerText(), secondTitle)
    await page.click('.backResults')
    await page.waitForSelector('.results')
    await follow('.panel a')
    await inspect('/offres?city=Rabat&contract=CDI')
    assert(await cards.count())
    for (const card of await cards.all()) {
        assert.match(await card.innerText(), /Rabat/)
        assert.match(await card.innerText(), /CDI/)
    }
    await inspect('/offres?query=' + randomUUID())
    await page.waitForSelector('.results .empty')
    await login('rh@atlas.ma', 'recruiter')
    await inspect('/recruiter/entreprise')
    await page.click('.editFlow button[type=submit]')
    await page.waitForSelector('.notice.success')
    await inspect('/recruiter/offres')
    await follow('td a')
    await follow('a[href$="/modifier"]')
    await page.click('.editFlow button[type=submit]')
    await page.waitForURL('**/recruiter/offres')
    await inspect('/recruiter/offres/nouvelle', 'creation')
    await page.fill('[name=title]', 'Aperçu')
    assert.equal(await page.locator('.editorIntro h2').innerText(), 'Aperçu')
    const publication = page.locator('[name=publication_date]')
    const today = await publication.getAttribute('min')
    await publication.fill('2000-01-01')
    assert(await publication.evaluate((input) => input.validity.rangeUnderflow))
    const title = 'Responsable des opérations'
    for (const [name, value] of Object.entries({
        title,
        city: 'Rabat',
        description: 'Mission de test',
        requirements: 'Profil de test',
        publication_date: today,
        deadline: '2099-01-01',
    })) {
        await page.fill('[name=' + name + ']', value)
    }
    await page.click('.editFlow button[type=submit]')
    await page.waitForURL('**/recruiter/offres')
    const jobPath = await page.getByText(title, { exact: true }).first().getAttribute('href')
    await login('yasmine@jobconnect.ma', 'candidate')
    await inspect('/candidate/profil')
    await page.getByRole('button', { name: 'Activer le mode clair' }).click()
    await inspect('/candidate/profil/modifier')
    assert.equal(await page.locator('html').getAttribute('data-theme'), null)
    await page.click('.editFlow button[type=submit]')
    await page.waitForURL('**/candidate/profil')
    await inspect('/candidate/offres')
    await inspect(jobPath.replace('/recruiter', ''))
    assert(readdirSync(join(storage, 'framework/sessions')).length > 0, 'Stockage non isolé')
    const pdf = await page.pdf()
    await page.setInputFiles('[name=cv]', { name: 'cv.pdf', mimeType: 'application/pdf', buffer: pdf })
    await page.click('.apply button')
    await page.waitForURL('**/candidate/candidatures/*')
    await inspect(null)
    await page.click('.pageBanner a')
    await page.waitForURL('**/candidate/candidatures')
    await inspect('/candidate/candidatures?status=pending')
    await page.locator('td a').first().click()
    await page.click('.pageBanner a')
    await page.waitForURL('**/candidate/candidatures?status=pending')
    await login('rh@atlas.ma', 'recruiter')
    await inspect('/recruiter/candidatures')
    await follow('td a')
    const [file] = await Promise.all([
        page.waitForEvent('download'),
        page.getByRole('link', { name: 'Télécharger le CV' }).click(),
    ])
    assert(file.suggestedFilename().endsWith('.pdf'))
    assert(readFileSync(await file.path()).equals(pdf))
    console.log('PDF téléchargé et vérifié')
    await page.getByRole('button', { name: 'Accepter' }).click()
    await page.getByRole('button', { name: 'Confirmer' }).click()
    await page.waitForSelector('.state.accepted')
    await login(env.ADMIN_EMAIL, 'admin')
    await inspect('/admin/utilisateurs', 'utilisateurs')
    for (const label of ['Utilisateur', 'Actions'])
        assert(await page.locator('td[data-label="' + label + '"]').count())
    await follow('td a')
    await inspect('/admin/utilisateurs?query=yasmine%40jobconnect.ma')
    await follow('td a')
    for (const [action, status] of [
        ['Suspendre', 'suspended'],
        ['Réactiver', 'active'],
    ]) {
        await page.getByRole('button', { name: action, exact: true }).click()
        await page.getByRole('button', { name: 'Confirmer' }).click()
        await page.waitForSelector('.state.' + status)
    }
    await inspect('/admin/offres')
    for (const label of ['Offre', 'Entreprise', 'Statut', 'Actions'])
        assert(await page.locator('td[data-label="' + label + '"]').count())
    await follow('td a')
    await page.getByRole('button', { name: 'Fermer', exact: true }).first().click()
    await page.getByRole('button', { name: 'Confirmer' }).click()
    await page.waitForSelector('.state.closed')
    await page.getByRole('button', { name: 'Supprimer' }).click()
    await page.getByRole('button', { name: 'Confirmer' }).click()
    await page.waitForURL('**/admin/offres')
    assert.deepEqual(failures, [])
    console.log('Parcours terminés')
} finally {
    await browser?.close()
    server.kill()
}
