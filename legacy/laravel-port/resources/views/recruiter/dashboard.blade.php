@extends('layouts.recruiter')

@section('title', 'Espace recruteur — JobConnect')

@section('content')
  @php
    $companyName = $companyProfile?->company_name ?: $user->name;
  @endphp

  <section class="dashboard container">
    <div class="dashboard-heading">
      <div>
        <span class="kicker">Espace recruteur</span>
        <h1>Bonjour, {{ $companyName }}.</h1>
        <p>Suivez vos recrutements et les talents qui vous rejoignent.</p>
      </div>
      <a class="button button-dark" href="{{ route('recruiter.jobs.create') }}">
        Publier une offre <span class="icon">→</span>
      </a>
    </div>

    <div class="stats-grid">
      <x-stat-card label="Offres publiées" :value="$stats['published']" :dark="true" />
      <x-stat-card label="En attente" :value="$stats['pending_applications']" />
      <x-stat-card label="Candidatures reçues" :value="$stats['total_applications']" />
      <x-stat-card label="Offres fermées" :value="$stats['closed']" />
    </div>

    <div class="dashboard-columns">
      <section class="panel">
        <div class="panel-heading">
          <div>
            <span class="kicker">Vos recrutements</span>
            <h2>Offres récentes</h2>
          </div>
          <a class="text-link" href="{{ route('recruiter.jobs.index') }}">
            Tout voir <span class="icon">→</span>
          </a>
        </div>

        @if ($recentJobs->isNotEmpty())
          @foreach ($recentJobs as $job)
            @php
              $jobInitial = mb_strtoupper(mb_substr($job->title, 0, 1));
              $appsCount = $job->applications_count ?? 0;
            @endphp
            <a class="list-row" href="{{ route('recruiter.jobs.edit', $job) }}">
              <span class="company-bubble small {{ $job->status === 'published' ? 'blue' : 'orange' }}">{{ $jobInitial }}</span>
              <span class="row-main">
                <strong>{{ $job->title }}</strong>
                <small>{{ $job->contract_type }} · {{ $job->city }} · {{ $appsCount }} candidature{{ $appsCount !== 1 ? 's' : '' }}</small>
              </span>
              <x-status-badge :status="$job->status" />
              <span class="icon">→</span>
            </a>
          @endforeach
        @else
          <x-empty-state
            title="Vous n’avez pas encore publié d’offre."
            text="Publiez votre première opportunité."
            :actionUrl="route('recruiter.jobs.create')"
            actionLabel="Publier une offre"
          />
        @endif
      </section>

      <aside class="panel accent-panel">
        <span class="kicker">À ne pas manquer</span>
        <h2>
          {{ $stats['pending_applications'] }} candidature{{ $stats['pending_applications'] !== 1 ? 's' : '' }}
          attend{{ $stats['pending_applications'] !== 1 ? 'ent' : '' }} votre réponse.
        </h2>
        <p>Une réponse rapide améliore l’expérience des candidats et votre image employeur.</p>
        <a class="button button-dark" href="{{ route('recruiter.applications.index') }}">
          Voir les candidatures <span class="icon">→</span>
        </a>
      </aside>
    </div>
  </section>
@endsection
