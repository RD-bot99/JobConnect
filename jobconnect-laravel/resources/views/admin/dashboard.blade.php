@extends('layouts.admin')

@section('title', 'Administration — JobConnect')

@section('content')
  <section class="dashboard container">
    <div class="dashboard-heading">
      <div>
        <span class="kicker">Administration</span>
        <h1>Pilotez JobConnect.</h1>
        <p>Une vision globale de la communauté et des opportunités.</p>
      </div>
    </div>

    <div class="stats-grid">
      <x-stat-card label="Utilisateurs" :value="$stats['users']" :dark="true" :note="$stats['applications'] . ' candidatures au total'" />
      <x-stat-card label="Candidats" :value="$stats['candidates']" />
      <x-stat-card label="Recruteurs" :value="$stats['recruiters']" />
      <x-stat-card label="Offres publiées" :value="$stats['published_jobs']" :note="$stats['total_jobs'] . ' offres actives au total'" />
    </div>

    <div class="dashboard-columns">
      <section class="panel">
        <div class="panel-heading">
          <div>
            <span class="kicker">Dernières inscriptions</span>
            <h2>Utilisateurs</h2>
          </div>
          <a class="text-link" href="{{ route('admin.users.index') }}">
            Gérer <span class="icon">→</span>
          </a>
        </div>

        @foreach ($recentUsers as $account)
          <div class="list-row">
            <span class="avatar">{{ $account->initials() }}</span>
            <span class="row-main">
              <strong>{{ $account->name }}</strong>
              <small>{{ $account->email }} · {{ $account->roleLabel() }}</small>
            </span>
            <x-status-badge :status="$account->is_active ? 'active' : 'suspended'" />

            @if (! $account->isAdmin())
              <form method="POST" action="{{ route('admin.users.toggle', $account) }}" class="inline-form">
                @csrf
                @method('PATCH')
                <button class="button button-outline button-small" type="submit">
                  {{ $account->is_active ? 'Désactiver' : 'Réactiver' }}
                </button>
              </form>
            @endif
          </div>
        @endforeach
      </section>

      <section class="panel">
        <div class="panel-heading">
          <div>
            <span class="kicker">Modération</span>
            <h2>Dernières offres</h2>
          </div>
          <a class="text-link" href="{{ route('admin.jobs.index') }}">
            Gérer <span class="icon">→</span>
          </a>
        </div>

        @forelse ($recentJobs as $job)
          @php
            $jobInitial = mb_strtoupper(mb_substr($job->title, 0, 1));
            $companyName = $job->companyProfile?->company_name ?? 'Entreprise';
          @endphp
          <a class="list-row" href="{{ route('jobs.show', $job) }}">
            <span class="company-bubble small {{ $job->status === 'published' ? 'blue' : 'orange' }}">{{ $jobInitial }}</span>
            <span class="row-main">
              <strong>{{ $job->title }}</strong>
              <small>{{ $companyName }} · {{ $job->city }} · {{ $job->applications_count ?? 0 }} candidature(s)</small>
            </span>
            <x-status-badge :status="$job->status" />
            <span class="icon">→</span>
          </a>
        @empty
          <p style="color: var(--neutral-600);">Aucune offre enregistrée.</p>
        @endforelse
      </section>
    </div>
  </section>
@endsection
