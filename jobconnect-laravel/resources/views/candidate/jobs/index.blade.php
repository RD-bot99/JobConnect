@extends('layouts.candidate')

@section('title', 'Offres disponibles — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace candidat</span>
    <h1>Explorez les offres.</h1>
    <p>Les opportunités ouvertes sont à portée de recherche.</p>
  </section>

  <div class="container">
    <x-hero-search
      :action="route('candidate.jobs.index')"
      :query="$filters['query'] ?? ''"
      :city="$filters['city'] ?? ''"
      :contract="$filters['contract'] ?? ''"
    />

    <div class="results-head">
      <div>
        <span class="kicker">Opportunités actives</span>
        <h2>{{ $jobs->total() }} offre{{ $jobs->total() > 1 ? 's' : '' }} disponible{{ $jobs->total() > 1 ? 's' : '' }}</h2>
      </div>
      <span class="result-note">Offres publiées et non expirées</span>
    </div>

    @if ($jobs->isNotEmpty())
      <div class="jobs-grid">
        @foreach ($jobs as $job)
          <x-job-card :job="$job" :detailUrl="route('jobs.show', $job)" />
        @endforeach
      </div>

      {{ $jobs->withQueryString()->links('components.pagination') }}
    @else
      <x-empty-state
        title="Aucune offre ne correspond à votre recherche."
        text="Essayez une autre ville, un autre contrat ou un autre mot-clé."
        :actionUrl="route('candidate.jobs.index')"
        actionLabel="Voir toutes les offres"
      />
    @endif
  </div>
@endsection
