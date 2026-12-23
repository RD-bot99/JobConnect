@extends('layouts.public')

@section('title', $job->title . ' — JobConnect')

@section('content')
  @php
    $company = $job->companyProfile;
    $companyName = $company?->company_name ?? 'Entreprise';
    $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
    $accepting = $job->isAcceptingApplications();
    $shouldOpenModal = $errors->has('cv') || $errors->has('motivation');
  @endphp

  <section class="detail-page container">
    <a class="back-link" href="{{ route('jobs.index') }}">← Retour aux offres</a>

    <div class="detail-layout">
      <article class="detail-main">
        <div class="detail-company">
          <span class="company-bubble blue">{{ $companyInitial }}</span>
          <div>
            <strong>{{ $companyName }}</strong>
            <span>{{ $job->city }}</span>
          </div>
        </div>

        <span class="kicker">
          {{ $job->statusLabel() }} · {{ $job->publication_date->locale('fr')->translatedFormat('d M Y') }}
        </span>
        <h1>{{ $job->title }}</h1>

        <div class="detail-tags">
          <span>{{ $job->contract_type }}</span>
          <span>{{ $job->city }}</span>
          @if ($company?->activity_sector)
            <span>{{ $company->activity_sector }}</span>
          @endif
        </div>

        <div class="detail-section">
          <h2>À propos du poste</h2>
          <p>{!! nl2br(e($job->description)) !!}</p>
        </div>

        <div class="detail-section">
          <h2>Ce que nous recherchons</h2>
          <p>{!! nl2br(e($job->requirements)) !!}</p>
        </div>

        @if ($company?->description)
          <div class="detail-section">
            <h2>À propos de {{ $companyName }}</h2>
            <p>{!! nl2br(e($company->description)) !!}</p>
          </div>
        @endif
      </article>

      <aside class="detail-aside">
        <div class="apply-card">
          <span class="kicker">Votre prochaine étape</span>

          @if ($existingApplication)
            <h2>Votre candidature est envoyée.</h2>
            <p>Vous pouvez suivre son évolution depuis votre espace.</p>
            <a class="button button-dark full-width" href="{{ route('candidate.applications.show', $existingApplication) }}">
              Voir ma candidature <span class="icon">→</span>
            </a>
          @elseif (! $accepting)
            <h2>{{ $job->status === 'closed' ? 'Cette offre est fermée.' : 'Date limite dépassée.' }}</h2>
            <p>Les candidatures ne sont plus acceptées pour cette opportunité.</p>
            <a class="button button-dark full-width" href="{{ route('jobs.index') }}">
              Voir les offres
            </a>
          @elseif (auth()->check() && auth()->user()->isCandidate())
            <h2>Prêt à postuler ?</h2>
            <p>Candidatures ouvertes jusqu’au {{ $job->deadline->locale('fr')->translatedFormat('d M Y') }}.</p>
            <button class="button button-dark full-width" type="button" data-open-modal="apply-modal">
              Postuler à cette offre <span class="icon">→</span>
            </button>
          @elseif (auth()->check())
            <h2>Espace recruteur / admin</h2>
            <p>Seuls les comptes candidats peuvent envoyer une candidature.</p>
            <a class="button button-outline full-width" href="{{ route('dashboard') }}">
              Retour à mon espace
            </a>
          @else
            <h2>Prêt à postuler ?</h2>
            <p>Connectez-vous en tant que candidat pour déposer votre CV PDF jusqu’au {{ $job->deadline->locale('fr')->translatedFormat('d M Y') }}.</p>
            <a class="button button-dark full-width" href="{{ route('login') }}">
              Se connecter pour postuler <span class="icon">→</span>
            </a>
          @endif
        </div>

        <div class="detail-fact">
          <span>Rémunération</span>
          <strong>{{ $job->salary ?: 'Non précisée' }}</strong>
        </div>

        <div class="detail-fact">
          <span>Date limite</span>
          <strong>{{ $job->deadline->locale('fr')->translatedFormat('d M Y') }}</strong>
        </div>

        @if ($company?->website)
          <div class="detail-fact">
            <span>Site web</span>
            <strong>{{ $company->website }}</strong>
          </div>
        @endif
      </aside>
    </div>
  </section>

  @if (auth()->check() && auth()->user()->isCandidate() && $accepting && ! $existingApplication)
    <div class="modal-backdrop {{ $shouldOpenModal ? '' : 'hidden' }}" id="apply-modal" role="dialog" aria-modal="true" aria-labelledby="apply-modal-title">
      <div class="modal-card">
        <button class="modal-close" type="button" data-action="close-modal" aria-label="Fermer">
          <span class="icon">×</span>
        </button>

        <span class="kicker">Postuler à {{ $companyName }}</span>
        <h2 id="apply-modal-title">{{ $job->title }}</h2>
        <p>Votre CV PDF est obligatoire pour envoyer cette candidature.</p>

        <form method="POST" action="{{ route('candidate.applications.store', $job) }}" enctype="multipart/form-data">
          @csrf

          <label>
            CV au format PDF
            <input name="cv" type="file" accept="application/pdf,.pdf" data-max-mb="5" required />
            <small class="field-error" data-file-feedback>
              @error('cv'){{ $message }}@enderror
            </small>
          </label>
          <small class="form-hint">5 Mo maximum · Le fichier est conservé dans votre espace privé sécurisé.</small>

          <label>
            Message de motivation <span>(facultatif)</span>
            <textarea
              name="motivation"
              rows="5"
              placeholder="Pourquoi ce poste vous intéresse-t-il ?"
            >{{ old('motivation') }}</textarea>
            @error('motivation')
              <small class="field-error">{{ $message }}</small>
            @enderror
          </label>

          <button class="button button-dark full-width" type="submit">
            Envoyer ma candidature <span class="icon">→</span>
          </button>
        </form>
      </div>
    </div>
  @endif
@endsection
