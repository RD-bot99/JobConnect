<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ApplicationCvController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Candidate\ApplicationController as CandidateApplicationController;
use App\Http\Controllers\Candidate\DashboardController as CandidateDashboardController;
use App\Http\Controllers\Candidate\JobController as CandidateJobController;
use App\Http\Controllers\Candidate\ProfileController as CandidateProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Recruiter\ApplicationController as RecruiterApplicationController;
use App\Http\Controllers\Recruiter\CompanyProfileController as RecruiterCompanyProfileController;
use App\Http\Controllers\Recruiter\DashboardController as RecruiterDashboardController;
use App\Http\Controllers\Recruiter\JobController as RecruiterJobController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Pages publiques
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/offres', [PublicController::class, 'jobs'])->name('jobs.index');
Route::get('/offres/{job}', [PublicController::class, 'showJob'])->name('jobs.show');
Route::get('/a-propos', [PublicController::class, 'about'])->name('about');

// Authentification manuelle
Route::middleware('guest')->group(function (): void {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/deconnexion', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Redirection centrale selon le rôle
Route::get('/mon-espace', function (Request $request) {
    return redirect()->route($request->user()->dashboardRouteName());
})->middleware(['auth', 'active'])->name('dashboard');

// Téléchargement sécurisé des CV PDF (stockage privé storage/app/private/cvs)
Route::get('/candidatures/{application}/cv', [ApplicationCvController::class, 'download'])
    ->middleware(['auth', 'active'])
    ->name('applications.cv.download');

// Espace Candidat
Route::prefix('candidate')
    ->name('candidate.')
    ->middleware(['auth', 'active', 'role:candidate'])
    ->group(function (): void {
        Route::get('/dashboard', [CandidateDashboardController::class, 'index'])->name('dashboard');
        Route::get('/offres', [CandidateJobController::class, 'index'])->name('jobs.index');

        Route::get('/profil', [CandidateProfileController::class, 'show'])->name('profile.show');
        Route::get('/profil/modifier', [CandidateProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profil', [CandidateProfileController::class, 'update'])->name('profile.update');

        Route::get('/candidatures', [CandidateApplicationController::class, 'index'])->name('applications.index');
        Route::get('/candidatures/{application}', [CandidateApplicationController::class, 'show'])->name('applications.show');
        Route::post('/offres/{job}/postuler', [CandidateApplicationController::class, 'store'])->name('applications.store');
    });

// Espace Recruteur
Route::prefix('recruiter')
    ->name('recruiter.')
    ->middleware(['auth', 'active', 'role:recruiter'])
    ->group(function (): void {
        Route::get('/dashboard', [RecruiterDashboardController::class, 'index'])->name('dashboard');

        Route::get('/entreprise', [RecruiterCompanyProfileController::class, 'edit'])->name('company.edit');
        Route::put('/entreprise', [RecruiterCompanyProfileController::class, 'update'])->name('company.update');

        Route::get('/offres', [RecruiterJobController::class, 'index'])->name('jobs.index');
        Route::get('/offres/nouvelle', [RecruiterJobController::class, 'create'])->name('jobs.create');
        Route::post('/offres', [RecruiterJobController::class, 'store'])->name('jobs.store');
        Route::get('/offres/{job}', [RecruiterJobController::class, 'show'])->name('jobs.show');
        Route::get('/offres/{job}/modifier', [RecruiterJobController::class, 'edit'])->name('jobs.edit');
        Route::put('/offres/{job}', [RecruiterJobController::class, 'update'])->name('jobs.update');
        Route::patch('/offres/{job}/fermer', [RecruiterJobController::class, 'close'])->name('jobs.close');
        Route::patch('/offres/{job}/rouvrir', [RecruiterJobController::class, 'reopen'])->name('jobs.reopen');
        Route::delete('/offres/{job}', [RecruiterJobController::class, 'destroy'])->name('jobs.destroy');

        Route::get('/candidatures', [RecruiterApplicationController::class, 'index'])->name('applications.index');
        Route::get('/candidatures/{application}', [RecruiterApplicationController::class, 'show'])->name('applications.show');
        Route::patch('/candidatures/{application}/accepter', [RecruiterApplicationController::class, 'accept'])->name('applications.accept');
        Route::patch('/candidatures/{application}/refuser', [RecruiterApplicationController::class, 'reject'])->name('applications.reject');
    });

// Espace Administrateur
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'active', 'role:admin'])
    ->group(function (): void {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/utilisateurs/{user}', [AdminUserController::class, 'show'])->name('users.show');
        Route::patch('/utilisateurs/{user}/statut', [AdminUserController::class, 'toggleStatus'])->name('users.toggle');

        Route::get('/offres', [AdminJobController::class, 'index'])->name('jobs.index');
        Route::get('/offres/{job}', [AdminJobController::class, 'show'])->name('jobs.show');
        Route::patch('/offres/{job}/statut', [AdminJobController::class, 'toggleStatus'])->name('jobs.toggle-status');
        Route::delete('/offres/{job}', [AdminJobController::class, 'destroy'])->name('jobs.destroy');
    });
