@extends('layouts.base')

@section('shell')
  <div class="page-shell private-shell">
    <header class="site-header private-header container">
      <x-brand />

      <nav class="main-nav" aria-label="Navigation administrateur">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Tableau de bord</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Utilisateurs</a>
        <a href="{{ route('admin.jobs.index') }}" class="{{ request()->routeIs('admin.jobs.*') ? 'active' : '' }}">Offres</a>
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
