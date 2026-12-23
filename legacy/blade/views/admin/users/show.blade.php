@extends('layouts.admin')

@section('title', 'Détail utilisateur — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Administration · Utilisateurs</span>
    <h1>{{ $user->name }}</h1>
    <p>{{ $user->email }} · {{ $user->roleLabel() }}</p>
  </section>

  <div class="container detail-layout">
    <article class="detail-main">
      <div class="detail-section">
        <h2>Compte</h2>
        <div class="detail-tags">
          <span>{{ $user->roleLabel() }}</span>
          <span>{{ $user->is_active ? 'Actif' : 'Suspendu' }}</span>
          <span>Inscrit le {{ $user->created_at->locale('fr')->translatedFormat('d M Y') }}</span>
        </div>
      </div>

      @if ($user->isCandidate())
        <div class="detail-section">
          <h2>Profil candidat</h2>
          @if ($user->candidateProfile)
            <p><strong>Titre professionnel :</strong> {{ $user->candidateProfile->professional_title ?: 'Non renseigné' }}</p>
            <p><strong>Ville :</strong> {{ $user->candidateProfile->city ?: 'Non renseignée' }}</p>
            <p><strong>Téléphone :</strong> {{ $user->candidateProfile->phone ?: 'Non renseigné' }}</p>
            <p><strong>Compétences :</strong> {{ $user->candidateProfile->skills ?: 'Non renseignées' }}</p>
            <p><strong>À propos :</strong> {{ $user->candidateProfile->bio ?: 'Non renseigné' }}</p>
          @else
            <p>Aucun profil candidat n’est associé à ce compte.</p>
          @endif
        </div>
      @elseif ($user->isRecruiter())
        <div class="detail-section">
          <h2>Profil entreprise</h2>
          @if ($user->companyProfile)
            <p><strong>Entreprise :</strong> {{ $user->companyProfile->company_name }}</p>
            <p><strong>Secteur :</strong> {{ $user->companyProfile->activity_sector ?: 'Non renseigné' }}</p>
            <p><strong>Description :</strong> {{ $user->companyProfile->description ?: 'Non renseignée' }}</p>
            <p><strong>Site internet :</strong> {{ $user->companyProfile->website ?: 'Non renseigné' }}</p>
            <p><strong>Adresse :</strong> {{ $user->companyProfile->address ?: 'Non renseignée' }}</p>
            <p><strong>Téléphone :</strong> {{ $user->companyProfile->phone ?: 'Non renseigné' }}</p>
          @else
            <p>Aucun profil entreprise n’est associé à ce compte.</p>
          @endif
        </div>
      @endif
    </article>

    <aside class="detail-aside">
      <span class="kicker">État du compte</span>
      <h2>{{ $user->is_active ? 'Compte actif' : 'Compte suspendu' }}</h2>
      <p>Les comptes administrateur sont protégés et ne peuvent pas être suspendus depuis cette page.</p>

      @if (! $user->isAdmin())
        <form method="POST" action="{{ route('admin.users.toggle', $user) }}">
          @csrf
          @method('PATCH')
          <button class="button button-dark full-width" type="submit">
            {{ $user->is_active ? 'Suspendre le compte' : 'Réactiver le compte' }}
          </button>
        </form>
      @endif

      <a class="button button-outline full-width" href="{{ route('admin.users.index') }}" style="margin-top: 12px;">
        Retour aux utilisateurs
      </a>
    </aside>
  </div>
@endsection
