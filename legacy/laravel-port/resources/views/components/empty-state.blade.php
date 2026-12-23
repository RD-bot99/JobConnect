@props([
  'title',
  'text',
  'actionUrl' => null,
  'actionLabel' => 'Retourner aux offres',
])

<div class="empty-state">
  <span class="empty-icon"><span class="icon">▤</span></span>
  <h2>{{ $title }}</h2>
  <p>{{ $text }}</p>
  @if ($actionUrl)
    <a class="button button-dark" href="{{ $actionUrl }}">
      {{ $actionLabel }} <span class="icon">→</span>
    </a>
  @endif
</div>
