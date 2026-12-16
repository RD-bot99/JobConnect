@extends('layouts.base')

@section('shell')
  <div class="page-shell private-shell">
    <header class="site-header private-header container">
      <x-brand />

      <nav class="main-nav" aria-label="Navigation recruteur">
        <a href="{{ route('recruiter.dashboard') }}" class="{{ request()->routeIs('recruiter.dashboard') ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('recruiter.jobs.index') }}" class="{{ request()->routeIs('recruiter.jobs.*') ? 'active' : '' }}">Mes offres</a>
        <a href="{{ route('recruiter.applications.index') }}" class="{{ request()->routeIs('recruiter.applications.*') ? 'active' : '' }}">Candidatures</a>
        <a href="{{ route('recruiter.company.edit') }}" class="{{ request()->routeIs('recruiter.company.*') ? 'active' : '' }}">Profil entreprise</a>
      </nav>

      <div class="header-actions">
        <x-account-menu />
        <button class="mobile-menu" type="button" data-action="mobile-menu" aria-label="Menu" aria-expanded="false">
          <span class="icon">☰</span>
        </button>
      </div>
    </header>

    <main>
      <div class="container">
        <x-flash-messages />
      </div>
      @yield('content')
    </main>
  </div>
@endsection
