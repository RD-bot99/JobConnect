@extends('layouts.admin')

@section('title', 'Gestion des utilisateurs — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Administration</span>
    <h1>Utilisateurs</h1>
    <p>Consultez, désactivez ou réactivez les comptes de la plateforme.</p>
  </section>

  <div class="container">
    <div class="section-toolbar">
      <div class="filter-pills">
        <a class="pill {{ $activeRole === '' ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
          Tous ({{ $counts['total'] }})
        </a>
        <a class="pill {{ $activeRole === 'candidate' ? 'active' : '' }}" href="{{ route('admin.users.index', ['role' => 'candidate']) }}">
          Candidats ({{ $counts['candidate'] }})
        </a>
        <a class="pill {{ $activeRole === 'recruiter' ? 'active' : '' }}" href="{{ route('admin.users.index', ['role' => 'recruiter']) }}">
          Recruteurs ({{ $counts['recruiter'] }})
        </a>
        <a class="pill {{ $activeRole === 'admin' ? 'active' : '' }}" href="{{ route('admin.users.index', ['role' => 'admin']) }}">
          Admins ({{ $counts['admin'] }})
        </a>
      </div>
    </div>

    <div class="admin-table">
      <div class="table-row table-head">
        <span>Utilisateur</span>
        <span>Rôle</span>
        <span>Compte</span>
        <span>Action</span>
      </div>

      @forelse ($users as $account)
        <div class="table-row">
          <span class="user-cell" data-label="Utilisateur">
            <span class="avatar small">{{ $account->initials() }}</span>
            <strong>{{ $account->name }}</strong>
            <small>{{ $account->email }}</small>
          </span>

          <span data-label="Rôle">{{ $account->roleLabel() }}</span>

          <span data-label="Compte">
            <x-status-badge :status="$account->is_active ? 'active' : 'suspended'" />
          </span>

          <span class="table-actions" data-label="Actions">
            <a class="button button-outline button-small" href="{{ route('admin.users.show', $account) }}">
              Détails
            </a>
            @if ($account->isAdmin())
              <em>Protégé</em>
            @else
              <form method="POST" action="{{ route('admin.users.toggle', $account) }}" class="inline-form">
                @csrf
                @method('PATCH')
                <button class="button button-outline button-small" type="submit">
                  {{ $account->is_active ? 'Désactiver' : 'Réactiver' }}
                </button>
              </form>
            @endif
          </span>
        </div>
      @empty
        <div style="padding: 32px 10px; color: var(--neutral-600);">
          Aucun utilisateur trouvé pour ce filtre.
        </div>
      @endforelse
    </div>

    {{ $users->withQueryString()->links('components.pagination') }}
  </div>
@endsection
