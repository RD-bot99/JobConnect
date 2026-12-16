@extends('layouts.recruiter')

@section('title', 'Modifier l’offre — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace recruteur</span>
    <h1>Modifier l’offre</h1>
    <p>Gardez les informations de votre opportunité à jour.</p>
  </section>

  <div class="container form-layout">
    <div class="form-card">
      <form method="POST" action="{{ route('recruiter.jobs.update', $job) }}" style="display: flex; flex-direction: column; gap: 21px;">
        @csrf
        @method('PUT')

        @include('recruiter.jobs._form', ['job' => $job])

        <button class="button button-dark" type="submit">
          Enregistrer les modifications <span class="icon">→</span>
        </button>
      </form>

      <div style="border-top: 1px solid var(--neutral-100); padding-top: 20px; display: flex; flex-wrap: wrap; gap: 12px;">
        @if ($job->status === 'published')
          <form method="POST" action="{{ route('recruiter.jobs.close', $job) }}" class="inline-form">
            @csrf
            @method('PATCH')
            <button class="button button-outline" type="submit">
              Fermer cette offre
            </button>
          </form>
        @else
          <form method="POST" action="{{ route('recruiter.jobs.reopen', $job) }}" class="inline-form">
            @csrf
            @method('PATCH')
            <button class="button button-outline" type="submit">
              Rouvrir cette offre
            </button>
          </form>
        @endif

        <form
          method="POST"
          action="{{ route('recruiter.jobs.destroy', $job) }}"
          class="inline-form"
          data-confirm="Supprimer logiquement cette offre ? Les candidatures existantes resteront conservées."
        >
          @csrf
          @method('DELETE')
          <button class="button button-outline danger-button" type="submit">
            Supprimer logiquement l’offre
          </button>
        </form>
      </div>
    </div>

    <aside class="profile-side">
      <span class="kicker">{{ $companyProfile?->company_name ?: $user->name }}</span>
      <h2>Une offre claire attire les bons candidats.</h2>
      <p>Statut actuel : <strong>{{ $job->statusLabel() }}</strong>. Vous pouvez fermer l’offre à tout moment sans perdre l’historique des candidatures.</p>
      <div class="profile-check">
        <span class="icon">✓</span> {{ $job->applications()->count() }} candidature(s) associée(s)
      </div>
    </aside>
  </div>
@endsection
