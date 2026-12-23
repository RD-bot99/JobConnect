@extends('layouts.admin')

@section('title', 'Contrôle des offres — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Administration</span>
    <h1>Contrôle des offres</h1>
    <p>Vérifiez les publications et intervenez si nécessaire.</p>
  </section>

  <div class="container">
    <div class="section-toolbar">
      <div class="filter-pills">
        <a class="pill {{ $activeStatus === '' ? 'active' : '' }}" href="{{ route('admin.jobs.index') }}">
          Toutes ({{ $counts['total'] }})
        </a>
        <a class="pill {{ $activeStatus === 'published' ? 'active' : '' }}" href="{{ route('admin.jobs.index', ['status' => 'published']) }}">
          Publiées ({{ $counts['published'] }})
        </a>
        <a class="pill {{ $activeStatus === 'closed' ? 'active' : '' }}" href="{{ route('admin.jobs.index', ['status' => 'closed']) }}">
          Fermées ({{ $counts['closed'] }})
        </a>
      </div>
    </div>

    <div class="admin-table">
      <div class="table-row table-head">
        <span>Offre</span>
        <span>Entreprise</span>
        <span>Statut</span>
        <span>Action</span>
      </div>

      @forelse ($jobs as $job)
        @php
          $companyName = $job->companyProfile?->company_name ?? 'Entreprise';
          $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
        @endphp
        <div class="table-row">
          <span class="user-cell" data-label="Offre">
            <span class="company-bubble small blue">{{ $companyInitial }}</span>
            <strong>{{ $job->title }}</strong>
            <small>{{ $job->city }} · {{ $job->contract_type }}</small>
          </span>

          <span data-label="Entreprise">{{ $companyName }}</span>

          <span data-label="Statut">
            <x-status-badge :status="$job->status" />
          </span>

          <span class="table-actions" data-label="Actions">
            <form method="POST" action="{{ route('admin.jobs.toggle-status', $job) }}" class="inline-form">
              @csrf
              @method('PATCH')
              <button class="button button-outline button-small" type="submit">
                {{ $job->status === 'published' ? 'Fermer' : 'Rouvrir' }}
              </button>
            </form>

            <form
              method="POST"
              action="{{ route('admin.jobs.destroy', $job) }}"
              class="inline-form"
              data-confirm="Supprimer logiquement cette offre ? Les candidatures resteront conservées."
            >
              @csrf
              @method('DELETE')
              <button class="button button-outline button-small danger-button" type="submit">
                Supprimer
              </button>
            </form>
          </span>
        </div>
      @empty
        <div style="padding: 32px 10px; color: var(--neutral-600);">
          Aucune offre trouvée pour ce filtre.
        </div>
      @endforelse
    </div>

    {{ $jobs->withQueryString()->links('components.pagination') }}
  </div>
@endsection
