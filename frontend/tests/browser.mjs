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
    page.on('response', (res) => {
        if (res.status() >= 500) failures.push(res.url())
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
                await page.screenshot({ path: '../docs/screenshots/' + shot + '-' + width + '.png', fullPage: true })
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
        await inspect(null, role)
    }
    async function follow(selector) {
        const href = await page.locator(selector).first().getAttribute('href')
        await inspect(new URL(href, origin).pathname)
    }
    await inspect('/', 'accueil')
    await inspect('/a-propos')
    await inspect('/offres', 'offres')
    await follow('.panel a')
    await login('rh@atlas.ma', 'recruiter')
    await inspect('/recruiter/entreprise')
    await page.click('.editor button[type=submit]')
    await page.waitForSelector('.notice.success')
    await inspect('/recruiter/offres')
    await follow('td a')
    await follow('a[href$="/modifier"]')
    await page.click('.editor button[type=submit]')
    await page.waitForURL('**/recruiter/offres')
    await inspect('/recruiter/offres/nouvelle')
    const title = 'Responsable des opérations'
    for (const [name, value] of Object.entries({
        title,
        city: 'Rabat',
        description: 'Mission de test',
        requirements: 'Profil de test',
        publication_date: '2026-01-01',
        deadline: '2099-01-01',
    })) {
        await page.fill('[name=' + name + ']', value)
    }
    await page.click('.editor button[type=submit]')
    await page.waitForURL('**/recruiter/offres')
    const jobPath = await page.getByText(title, { exact: true }).first().getAttribute('href')
    await login('yasmine@jobconnect.ma', 'candidate')
    await inspect('/candidate/profil')
    await inspect('/candidate/profil/modifier')
    await page.click('.editor button[type=submit]')
    await page.waitForURL('**/candidate/profil')
    await inspect('/candidate/offres')
    await inspect(jobPath.replace('/recruiter', ''))
    assert(readdirSync(join(storage, 'framework/sessions')).length > 0, 'Stockage non isolé')
    const pdf = await page.pdf()
    await page.setInputFiles('[name=cv]', { name: 'cv.pdf', mimeType: 'application/pdf', buffer: pdf })
    await page.click('.apply button')
    await page.waitForURL('**/candidate/candidatures/*')
    await inspect(null)
    await inspect('/candidate/candidatures')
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
