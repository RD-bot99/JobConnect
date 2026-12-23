@extends('layouts.candidate')

@section('title', 'Mes candidatures — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace candidat</span>
    <h1>Mes candidatures</h1>
    <p>Suivez l’état de chacune de vos démarches.</p>
  </section>

  <div class="container">
    <div class="filter-pills">
      <a class="pill {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('candidate.applications.index') }}">
        Toutes ({{ $counts['total'] }})
      </a>
      <a class="pill {{ $activeStatus === 'pending' ? 'active' : '' }}" href="{{ route('candidate.applications.index', ['status' => 'pending']) }}">
        En attente ({{ $counts['pending'] }})
      </a>
      <a class="pill {{ $activeStatus === 'accepted' ? 'active' : '' }}" href="{{ route('candidate.applications.index', ['status' => 'accepted']) }}">
        Acceptées ({{ $counts['accepted'] }})
      </a>
      <a class="pill {{ $activeStatus === 'rejected' ? 'active' : '' }}" href="{{ route('candidate.applications.index', ['status' => 'rejected']) }}">
        Refusées ({{ $counts['rejected'] }})
      </a>
    </div>

    @if ($applications->isNotEmpty())
      <div class="applications-grid">
        @foreach ($applications as $application)
          @php
            $job = $application->job;
            $companyName = $job?->companyProfile?->company_name ?? 'Entreprise';
            $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
            $bubbleColor = $application->status === 'accepted' ? 'green' : ($application->status === 'rejected' ? 'orange' : 'blue');
          @endphp
          <article class="application-card">
            <div class="job-card-top">
              <span class="company-bubble {{ $bubbleColor }}">{{ $companyInitial }}</span>
              <span class="date-pill">Envoyée le {{ $application->applied_at->locale('fr')->translatedFormat('d M Y') }}</span>
            </div>

            <p class="eyebrow">{{ $companyName }}</p>
            <h3>{{ $job?->title ?? 'Offre archivée' }}</h3>

            <div class="card-footer">
              <x-status-badge :status="$application->status" />
              <a class="button button-outline button-small" href="{{ route('candidate.applications.show', $application) }}">
                Détails <span class="icon">→</span>
              </a>
            </div>
          </article>
        @endforeach
      </div>

      {{ $applications->withQueryString()->links('components.pagination') }}
    @else
      <x-empty-state
        title="Vous n’avez pas encore postulé."
        text="Trouvez une offre qui vous correspond et envoyez votre CV PDF."
        :actionUrl="route('candidate.jobs.index')"
        actionLabel="Explorer les offres"
      />
    @endif
  </div>
@endsection
