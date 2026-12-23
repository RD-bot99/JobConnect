@extends('layouts.candidate')

@section('title', 'Espace candidat — JobConnect')

@section('content')
  @php
    $firstName = explode(' ', trim($user->name))[0] ?? $user->name;
  @endphp

  <section class="dashboard container">
    <div class="dashboard-heading">
      <div>
        <span class="kicker">Espace candidat</span>
        <h1>Bonjour, {{ $firstName }}.</h1>
        <p>Gardez le cap sur les opportunités qui vous ressemblent.</p>
      </div>
      <a class="button button-dark" href="{{ route('candidate.jobs.index') }}">
        Explorer les offres <span class="icon">→</span>
      </a>
    </div>

    <div class="stats-grid">
      <x-stat-card label="Candidatures envoyées" :value="$counts['total']" :dark="true" note="Depuis votre inscription" />
      <x-stat-card label="En attente" :value="$counts['pending']" />
      <x-stat-card label="Acceptées" :value="$counts['accepted']" />
      <x-stat-card label="Refusées" :value="$counts['rejected']" />
    </div>

    <div class="dashboard-columns">
      <section class="panel">
        <div class="panel-heading">
          <div>
            <span class="kicker">Votre activité</span>
            <h2>Dernières candidatures</h2>
          </div>
          <a class="text-link" href="{{ route('candidate.applications.index') }}">
            Tout voir <span class="icon">→</span>
          </a>
        </div>

        @if ($recentApplications->isNotEmpty())
          @foreach ($recentApplications as $application)
            @php
              $job = $application->job;
              $companyName = $job?->companyProfile?->company_name ?? 'Entreprise';
              $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
            @endphp
            <a class="list-row" href="{{ route('candidate.applications.show', $application) }}">
              <span class="company-bubble small blue">{{ $companyInitial }}</span>
              <span class="row-main">
                <strong>{{ $job?->title ?? 'Offre supprimée' }}</strong>
                <small>{{ $companyName }} · envoyée le {{ $application->applied_at->locale('fr')->translatedFormat('d M Y') }}</small>
              </span>
              <x-status-badge :status="$application->status" />
              <span class="icon">→</span>
            </a>
          @endforeach
        @else
          <x-empty-state
            title="Aucune candidature pour le moment."
            text="Explorez les offres et trouvez votre prochaine opportunité."
            :actionUrl="route('candidate.jobs.index')"
            actionLabel="Explorer les offres"
          />
        @endif
      </section>

      <aside class="panel accent-panel">
        <span class="kicker">Votre profil</span>
        <h2>Un profil complet attire les bonnes opportunités.</h2>
        <p>Ajoutez vos compétences et votre parcours pour être mieux repéré par les recruteurs.</p>
        <a class="button button-dark" href="{{ route('candidate.profile.edit') }}">
          Compléter mon profil <span class="icon">→</span>
        </a>
      </aside>
    </div>
  </section>
@endsection
