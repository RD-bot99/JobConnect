@extends('layouts.public')

@section('title', 'Explorer les offres — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Opportunités sélectionnées</span>
    <h1>Les offres qui peuvent changer la suite.</h1>
    <p>Recherchez une mission qui correspond à vos compétences, vos envies et votre quotidien.</p>
  </section>

  <div class="container">
    <x-hero-search
      :action="route('jobs.index')"
      :query="$filters['query'] ?? ''"
      :city="$filters['city'] ?? ''"
      :contract="$filters['contract'] ?? ''"
    />

    <div class="results-head">
      <div>
        <span class="kicker">Résultats de recherche</span>
        <h2>{{ $jobs->total() }} offre{{ $jobs->total() > 1 ? 's' : '' }} disponible{{ $jobs->total() > 1 ? 's' : '' }}</h2>
      </div>
      <span class="result-note">Mise à jour quotidiennement</span>
    </div>

    @if ($jobs->isNotEmpty())
      <div class="jobs-grid">
        @foreach ($jobs as $job)
          <x-job-card :job="$job" />
        @endforeach
      </div>

      {{ $jobs->withQueryString()->links('components.pagination') }}
    @else
      <x-empty-state
        title="Aucune offre ne correspond à votre recherche."
        text="Essayez une autre ville ou un autre mot-clé."
        :actionUrl="route('jobs.index')"
        actionLabel="Réinitialiser la recherche"
      />
    @endif
  </div>
@endsection
