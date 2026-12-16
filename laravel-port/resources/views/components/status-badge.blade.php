@props(['status'])

@php
  $map = [
    'pending'   => ['class' => 'warning', 'label' => 'En attente'],
    'accepted'  => ['class' => 'success', 'label' => 'Acceptée'],
    'rejected'  => ['class' => 'error',   'label' => 'Refusée'],
    'published' => ['class' => 'info',    'label' => 'Publiée'],
    'closed'    => ['class' => 'neutral', 'label' => 'Fermée'],
    'active'    => ['class' => 'success', 'label' => 'Actif'],
    'suspended' => ['class' => 'error',   'label' => 'Suspendu'],
  ];

  $meta = $map[$status] ?? ['class' => 'neutral', 'label' => ucfirst((string) $status)];
@endphp

<span class="status-dot {{ $meta['class'] }}">{{ $meta['label'] }}</span>
