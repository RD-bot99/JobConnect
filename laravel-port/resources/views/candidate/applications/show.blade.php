@extends('layouts.candidate')

@section('title', 'Détails de la candidature — JobConnect')

@section('content')
  @php
    $job = $application->job;
    $companyName = $job?->companyProfile?->company_name ?? 'Entreprise';
    $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
    $statusClass = $application->status === 'accepted' ? 'success' : ($application->status === 'rejected' ? 'error' : 'warning');
  @endphp

  <section class="detail-page container">
    <a class="back-link" href="{{ route('candidate.applications.index') }}">← Mes candidatures</a>

    <div class="detail-layout">
      <article class="detail-main">
        <span class="kicker">Candidature envoyée le {{ $application->applied_at->locale('fr')->translatedFormat('d M Y') }}</span>
        <h1>{{ $job?->title ?? 'Offre archivée' }}</h1>

        <div class="detail-company">
          <span class="company-bubble blue">{{ $companyInitial }}</span>
          <div>
            <strong>{{ $companyName }}</strong>
            <span>{{ $job?->city ?? '—' }} · {{ $job?->contract_type ?? '—' }}</span>
          </div>
        </div>

        <div class="detail-section">
          <h2>Votre message</h2>
          <p>{!! $application->motivation ? nl2br(e($application->motivation)) : 'Aucun message de motivation ajouté.' !!}</p>
        </div>
      </article>

      <aside class="detail-aside">
        <div class="apply-card">
          <span class="kicker">État de la candidature</span>
          <span class="large-status {{ $statusClass }}">{{ $application->statusLabel() }}</span>
          <p>
            @if ($application->status === 'pending')
              Le recruteur étudie actuellement votre profil.
            @elseif ($application->status === 'accepted')
              Félicitations, le recruteur a retenu votre candidature.
            @else
              Cette candidature n’a pas été retenue cette fois.
            @endif
          </p>

          <a class="cv-file" href="{{ route('applications.cv.download', $application) }}">
            <span class="icon">▤</span>
            <span>Télécharger mon CV (PDF)</span>
          </a>
        </div>

        @if ($job && ! $job->trashed())
          <div class="detail-fact">
            <span>Offre concernée</span>
            <a class="text-link" href="{{ route('jobs.show', $job) }}">
              Consulter l’offre <span class="icon">→</span>
            </a>
          </div>
        @endif
      </aside>
    </div>
  </section>
@endsection
