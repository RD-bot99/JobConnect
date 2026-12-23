@props(['label', 'value', 'dark' => false, 'note' => null])

<div class="stat-card {{ $dark ? 'stat-dark' : '' }}">
  <span>{{ $label }}</span>
  <strong>{{ $value }}</strong>
  @if ($note)
    <small>{{ $note }}</small>
  @endif
</div>
