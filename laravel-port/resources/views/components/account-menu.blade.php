@php
  $user = auth()->user();
@endphp

@if ($user)
  <button
    class="avatar"
    type="button"
    data-action="account-menu"
    aria-label="Ouvrir le compte"
    aria-expanded="false"
  >{{ $user->initials() }}</button>

  <div class="account-menu hidden" data-account-menu>
    <strong>{{ $user->name }}</strong>
    <span>{{ $user->roleLabel() }}</span>
    <a href="{{ route('dashboard') }}">Mon tableau de bord</a>
    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button type="submit">Se déconnecter</button>
    </form>
  </div>
@endif
