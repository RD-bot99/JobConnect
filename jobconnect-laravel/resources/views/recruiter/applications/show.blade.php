@extends('layouts.recruiter')

@section('title', 'Détails candidature — JobConnect')

@section('content')
  @php
    $profile = $application->candidateProfile;
    $candidate = $profile?->user;
    $job = $application->job;
    $statusClass = $application->status === 'accepted' ? 'success' : ($application->status === 'rejected' ? 'error' : 'warning');
  @endphp

  <section class="detail-page container">
    <a class="back-link" href="{{ route('recruiter.applications.index') }}">← Candidatures reçues</a>

    <div class="detail-layout">
      <article class="detail-main">
        <div class="candidate-profile-head">
          <span class="avatar large">{{ $candidate ? $candidate->initials() : 'C' }}</span>
          <div>
            <span class="kicker">Candidature pour {{ $job?->title ?? 'Offre' }}</span>
            <h1>{{ $candidate?->name ?? 'Candidat' }}</h1>
            <p>{{ $profile?->professional_title ?: 'Profil candidat' }} · {{ $profile?->city ?: 'Ville non renseignée' }}</p>
          </div>
        </div>

        <div class="detail-section">
          <h2>À propos</h2>
          <p>{!! $profile?->bio ? nl2br(e($profile->bio)) : 'Le candidat n’a pas encore ajouté de présentation.' !!}</p>
        </div>

        <div class="detail-section">
          <h2>Compétences</h2>
          <div class="detail-tags">
            @if ($profile?->skills)
              @foreach (array_filter(array_map('trim', explode(',', $profile->skills))) as $skill)
                <span>{{ $skill }}</span>
              @endforeach
            @else
              <span>Non renseignées</span>
            @endif
          </div>
        </div>

        <div class="detail-section">
          <h2>Message de motivation</h2>
          <p>{!! $application->motivation ? nl2br(e($application->motivation)) : 'Aucun message de motivation ajouté.' !!}</p>
        </div>
      </article>

      <aside class="detail-aside">
        <div class="apply-card">
          <span class="kicker">Décision</span>
          <span class="large-status {{ $statusClass }}">{{ $application->statusLabel() }}</span>
          <p>
            @if ($application->status === 'pending')
              Choisissez une décision pour faire avancer cette candidature.
            @else
              Cette décision est définitive dans cette version.
            @endif
          </p>

          <a class="cv-file" href="{{ route('applications.cv.download', $application) }}">
            <span class="icon">▤</span>
            <span>Télécharger le CV (PDF)</span>
          </a>

          @if ($application->status === 'pending')
            <div class="decision-actions">
              <form method="POST" action="{{ route('recruiter.applications.accept', $application) }}">
                @csrf
                @method('PATCH')
                <button class="button button-dark full-width" type="submit">
                  Accepter la candidature
                </button>
              </form>

              <form
                method="POST"
                action="{{ route('recruiter.applications.reject', $application) }}"
                data-confirm="Refuser cette candidature ? Cette décision est définitive."
              >
                @csrf
                @method('PATCH')
                <button class="button button-outline full-width" type="submit">
                  Refuser la candidature
                </button>
              </form>
            </div>
          @endif
        </div>

        @if ($candidate || $profile?->phone)
          <div class="detail-fact">
            <span>Contact candidat</span>
            <strong>{{ $candidate?->email ?? '—' }}</strong>
            @if ($profile?->phone)
              <span>{{ $profile->phone }}</span>
            @endif
          </div>
        @endif
      </aside>
    </div>
  </section>
@endsection
