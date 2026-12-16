@extends('layouts.base')

@section('shell')
  <div class="page-shell">
    <header class="site-header container">
      <x-brand />

      <nav class="main-nav" aria-label="Navigation principale">
        <a href="{{ route('jobs.index') }}" class="{{ request()->routeIs('jobs.*') ? 'active' : '' }}">Explorer les offres</a>
        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">À propos</a>
        @auth
          <a href="{{ route('dashboard') }}">Mon espace</a>
        @else
          <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Se connecter</a>
        @endauth
      </nav>

      <div class="header-actions">
        @auth
          <x-account-menu />
        @else
          <a class="button button-dark button-small" href="{{ route('register') }}">
            Créer un compte <span class="icon">→</span>
          </a>
        @endauth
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

    <x-footer />
  </div>
@endsection
