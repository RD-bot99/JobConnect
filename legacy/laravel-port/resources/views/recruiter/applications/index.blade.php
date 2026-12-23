@extends('layouts.recruiter')

@section('title', 'Candidatures reçues — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace recruteur</span>
    <h1>Candidatures reçues</h1>
    <p>Découvrez les profils intéressés par vos opportunités.</p>
  </section>

  <div class="container">
    <div class="filter-pills">
      <a class="pill {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('recruiter.applications.index') }}">
        Toutes ({{ $counts['total'] }})
      </a>
      <a class="pill {{ $activeStatus === 'pending' ? 'active' : '' }}" href="{{ route('recruiter.applications.index', ['status' => 'pending']) }}">
        En attente ({{ $counts['pending'] }})
      </a>
      <a class="pill {{ $activeStatus === 'accepted' ? 'active' : '' }}" href="{{ route('recruiter.applications.index', ['status' => 'accepted']) }}">
        Acceptées ({{ $counts['accepted'] }})
      </a>
      <a class="pill {{ $activeStatus === 'rejected' ? 'active' : '' }}" href="{{ route('recruiter.applications.index', ['status' => 'rejected']) }}">
        Refusées ({{ $counts['rejected'] }})
      </a>
    </div>

    @if ($applications->isNotEmpty())
      <div class="applications-grid">
        @foreach ($applications as $application)
          @php
            $profile = $application->candidateProfile;
            $candidate = $profile?->user;
            $job = $application->job;
          @endphp
          <article class="application-card recruiter-application">
            <div class="candidate-head">
              <span class="avatar">{{ $candidate ? $candidate->initials() : 'C' }}</span>
              <div>
                <h3>{{ $candidate?->name ?? 'Candidat' }}</h3>
                <p>{{ $profile?->city ?: 'Ville non renseignée' }} · reçue le {{ $application->applied_at->locale('fr')->translatedFormat('d M Y') }}</p>
              </div>
            </div>

            <div class="candidate-job">
              <strong>{{ $job?->title ?? 'Offre' }}</strong>
              <span>{{ $profile?->professional_title ?: 'Profil candidat' }}</span>
            </div>

            <div class="application-actions">
              <x-status-badge :status="$application->status" />
              <a class="button button-outline button-small" href="{{ route('recruiter.applications.show', $application) }}">
                Voir le profil <span class="icon">→</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      {{ $applications->withQueryString()->links('components.pagination') }}
    @else
      <x-empty-state
        title="Aucune candidature reçue."
        text="Publiez une offre pour commencer à rencontrer des talents."
        :actionUrl="route('recruiter.jobs.index')"
        actionLabel="Voir mes offres"
      />
    @endif
  </div>
@endsection
