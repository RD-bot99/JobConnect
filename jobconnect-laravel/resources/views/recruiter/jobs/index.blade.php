@extends('layouts.recruiter')

@section('title', 'Mes offres — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace recruteur</span>
    <h1>Mes offres</h1>
    <p>Publiez, mettez à jour et suivez vos opportunités.</p>
  </section>

  <div class="container">
    <div class="section-toolbar">
      <div class="filter-pills">
        <a class="pill {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('recruiter.jobs.index') }}">
          Toutes ({{ $counts['total'] }})
        </a>
        <a class="pill {{ $activeStatus === 'published' ? 'active' : '' }}" href="{{ route('recruiter.jobs.index', ['status' => 'published']) }}">
          Publiées ({{ $counts['published'] }})
        </a>
        <a class="pill {{ $activeStatus === 'closed' ? 'active' : '' }}" href="{{ route('recruiter.jobs.index', ['status' => 'closed']) }}">
          Fermées ({{ $counts['closed'] }})
        </a>
      </div>

      <a class="button button-dark" href="{{ route('recruiter.jobs.create') }}">
        Nouvelle offre <span class="icon">→</span>
      </a>
    </div>

    @if ($jobs->isNotEmpty())
      <div class="jobs-grid">
        @foreach ($jobs as $job)
          <x-job-card
            :job="$job"
            :detailUrl="route('recruiter.jobs.edit', $job)"
            actionLabel="Gérer"
          />
        @endforeach
      </div>

      {{ $jobs->withQueryString()->links('components.pagination') }}
    @else
      <x-empty-state
        title="Aucune offre dans cette vue."
        text="Commencez par créer votre première offre ou changez de filtre."
        :actionUrl="route('recruiter.jobs.create')"
        actionLabel="Publier une offre"
      />
    @endif
  </div>
@endsection
