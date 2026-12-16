@extends('layouts.public')

@section('title', 'JobConnect — Trouvez le poste qui vous ressemble')

@section('content')
  <section class="hero container">
    <div class="hero-copy">
      <span class="kicker">La prochaine étape commence ici</span>
      <h1>Trouvez un travail qui vous ressemble.</h1>
      <p>JobConnect rapproche les talents et les entreprises qui partagent la même ambition.</p>
      <div class="hero-actions">
        <a class="button button-dark" href="{{ route('jobs.index') }}">
          Explorer les offres <span class="icon">→</span>
        </a>
        @guest
          <a class="text-link" href="{{ route('register') }}">Je recrute des talents</a>
        @else
          <a class="text-link" href="{{ route('dashboard') }}">Accéder à mon espace</a>
        @endguest
      </div>
    </div>

    <div class="hero-visual">
      <div class="hero-note">
        <strong>Des choix plus simples.</strong>
        <span>Des parcours plus humains.</span>
      </div>
      <div class="hero-orbit orbit-one"></div>
      <div class="hero-orbit orbit-two"></div>
      <div class="hero-card">
        <span class="company-bubble green">S</span>
        <div>
          <strong>Ingénieur data</strong>
          <span>Sahara Analytics · Rabat</span>
        </div>
        <span class="mini-arrow">↗</span>
      </div>
      <div class="hero-stat">
        <strong>{{ $activeJobsCount }}</strong>
        <span>{{ $activeJobsCount > 1 ? 'offres actives' : 'offre active' }}</span>
      </div>
    </div>
  </section>

  <section class="home-search container">
    <div>
      <span class="kicker">Votre recherche</span>
      <h2>Une opportunité peut changer votre trajectoire.</h2>
    </div>
    <x-hero-search :action="route('jobs.index')" />
  </section>

  <section class="section container">
    <div class="section-heading">
      <div>
        <span class="kicker">Sélection du moment</span>
        <h2>Les offres récentes</h2>
      </div>
      <a class="text-link" href="{{ route('jobs.index') }}">
        Voir toutes les offres <span class="icon">→</span>
      </a>
    </div>

    @if ($recentJobs->isNotEmpty())
      <div class="jobs-grid">
        @foreach ($recentJobs as $job)
          <x-job-card :job="$job" :featured="$loop->index === 1" />
        @endforeach
      </div>
    @else
      <x-empty-state
        title="Aucune offre publiée pour le moment."
        text="Revenez bientôt pour découvrir de nouvelles opportunités."
      />
    @endif
  </section>

  <section class="benefits container">
    <div>
      <span class="kicker">Pourquoi JobConnect</span>
      <h2>Tout ce qu’il faut pour avancer sereinement.</h2>
    </div>
    <div class="benefits-grid">
      <div class="benefit">
        <span class="benefit-number">01</span>
        <h3>Des offres ciblées</h3>
        <p>Explorez des opportunités sélectionnées pour faire progresser votre parcours.</p>
      </div>
      <div class="benefit">
        <span class="benefit-number">02</span>
        <h3>Un profil qui vous ressemble</h3>
        <p>Présentez vos expériences et vos envies aux entreprises qui recrutent.</p>
      </div>
      <div class="benefit">
        <span class="benefit-number">03</span>
        <h3>Un suivi clair</h3>
        <p>Gardez une vue simple sur chaque candidature, de l’envoi à la décision.</p>
      </div>
    </div>
  </section>

  <section class="cta container">
    <div>
      <span class="kicker">Prêt à commencer ?</span>
      <h2>Votre prochaine opportunité est peut-être déjà là.</h2>
    </div>
    @guest
      <a class="button button-light" href="{{ route('register') }}">
        Créer mon compte <span class="icon">→</span>
      </a>
    @else
      <a class="button button-light" href="{{ route('jobs.index') }}">
        Explorer les offres <span class="icon">→</span>
      </a>
    @endguest
  </section>
@endsection
