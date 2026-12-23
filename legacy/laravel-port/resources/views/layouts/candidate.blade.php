@extends('layouts.base')

@section('shell')
  <div class="page-shell private-shell">
    <header class="site-header private-header container">
      <x-brand />

      <nav class="main-nav" aria-label="Navigation candidat">
        <a href="{{ route('candidate.dashboard') }}" class="{{ request()->routeIs('candidate.dashboard') ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('candidate.jobs.index') }}" class="{{ request()->routeIs('candidate.jobs.*') ? 'active' : '' }}">Offres</a>
        <a href="{{ route('candidate.applications.index') }}" class="{{ request()->routeIs('candidate.applications.*') ? 'active' : '' }}">Mes candidatures</a>
        <a href="{{ route('candidate.profile.show') }}" class="{{ request()->routeIs('candidate.profile.*') ? 'active' : '' }}">Mon profil</a>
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
