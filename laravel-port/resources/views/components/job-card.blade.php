@props([
  'job',
  'featured' => false,
  'detailUrl' => null,
  'actionLabel' => 'Détails',
])

@php
  $accents = ['blue', 'orange', 'green'];
  $accent = $accents[$job->id % 3];
  $companyName = $job->companyProfile?->company_name ?? 'Entreprise';
  $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
  $sector = $job->companyProfile?->activity_sector;
  $href = $detailUrl ?? route('jobs.show', $job);
@endphp

<article class="job-card {{ $featured ? 'job-card-featured' : '' }}">
  <div class="job-card-top">
    <span class="company-bubble {{ $accent }}">{{ $companyInitial }}</span>
    <span class="date-pill">{{ $job->publication_date->locale('fr')->translatedFormat('d M Y') }}</span>
  </div>

  <p class="eyebrow">{{ $companyName }}</p>
  <h3>{{ $job->title }}</h3>

  <p class="job-meta">
    {{ $job->contract_type }}
    <span>·</span>
    {{ $job->city }}
    @if ($sector)
      <span>·</span>
      {{ $sector }}
    @endif
  </p>

  <p class="job-salary">{{ $job->salary ?: 'Salaire non précisé' }}</p>

  <div class="card-footer">
    <x-status-badge :status="$job->status" />
    <a class="button {{ $featured ? 'button-light' : 'button-dark' }} button-small" href="{{ $href }}">
      {{ $actionLabel }} <span class="icon">→</span>
    </a>
  </div>
</article>
