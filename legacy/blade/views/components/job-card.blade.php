@props([
  'job',
  'detailUrl' => null,
  'actionLabel' => 'Voir l’offre',
])

@php
  $companyName = $job->companyProfile?->company_name ?? 'Entreprise';
  $theme = \App\Support\JobCardTheme::for($companyName);
  $companyLabel = $theme['label'] ?? $companyName;
  $companyInitial = mb_strtoupper(mb_substr($companyName, 0, 1));
  $sector = $job->companyProfile?->activity_sector;
  $href = $detailUrl ?? route('jobs.show', $job);
@endphp

<article
  class="job-card"
  data-brand="{{ $theme['brand'] }}"
  data-motif="{{ $theme['motif'] }}"
  data-mark="{{ $theme['mark'] }}"
  style="--job-card-start: {{ $theme['start'] }}; --job-card-end: {{ $theme['end'] }}; --job-card-glow: {{ $theme['glow'] }}; --job-card-accent: {{ $theme['accent'] }};"
>
  <span class="job-card-watermark" aria-hidden="true">{{ $theme['mark'] }}</span>

  <div class="job-card-top">
    <div class="job-card-brand">
      <span class="company-bubble" aria-hidden="true">{{ $companyInitial }}</span>
      <div class="job-card-company">
        <p class="eyebrow">{{ $companyLabel }}</p>
        @if ($sector)
          <span class="job-card-sector">{{ $sector }}</span>
        @endif
      </div>
    </div>

    <time class="date-pill" datetime="{{ $job->publication_date->toDateString() }}">
      <svg viewBox="0 0 24 24" aria-hidden="true">
        <rect x="3.5" y="5" width="17" height="16" rx="3"></rect>
        <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17"></path>
      </svg>
      {{ $job->publication_date->locale('fr')->translatedFormat('d M Y') }}
    </time>
  </div>

  <div class="job-card-main">
    <p class="job-card-overline">Une opportunité à explorer</p>
    <h3>{{ $job->title }}</h3>

    <div class="job-card-tags">
      <span class="job-card-tag">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <path d="M19 10.2c0 5-7 11-7 11s-7-6-7-11a7 7 0 1 1 14 0Z"></path>
          <circle cx="12" cy="10" r="2.2"></circle>
        </svg>
        {{ $job->city }}
      </span>
      <span class="job-card-tag">
        <svg viewBox="0 0 24 24" aria-hidden="true">
          <rect x="3" y="7" width="18" height="13" rx="2.5"></rect>
          <path d="M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7M3 12h18M10 12v2h4v-2"></path>
        </svg>
        {{ $job->contract_type }}
      </span>
    </div>
  </div>

  <div class="job-card-bottom">
    <div class="job-salary-panel">
      <span class="job-salary-label">Rémunération</span>
      <strong class="job-salary">{{ $job->salary ?: 'Non précisée' }}</strong>
    </div>

    <div class="card-footer">
      <x-status-badge :status="$job->status" />
      <a class="button button-light button-small" href="{{ $href }}">
        {{ $actionLabel }} <span class="icon" aria-hidden="true">→</span>
      </a>
    </div>
  </div>
</article>
