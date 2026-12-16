@extends('layouts.auth')

@section('title', 'Connexion — JobConnect')

@section('content')
  <span class="kicker">JobConnect</span>
  <h1>Bon retour parmi nous.</h1>
  <p>Accédez à votre espace personnel.</p>

  <form method="POST" action="{{ route('login.store') }}">
    @csrf

    <label>
      Adresse e-mail
      <input
        name="email"
        type="email"
        value="{{ old('email') }}"
        required
        autofocus
        placeholder="nom@exemple.com"
      />
      @error('email')
        <small class="field-error">{{ $message }}</small>
      @enderror
    </label>

    <label>
      Mot de passe
      <input
        name="password"
        type="password"
        required
        placeholder="Votre mot de passe"
      />
      @error('password')
        <small class="field-error">{{ $message }}</small>
      @enderror
    </label>

    <label class="checkbox-row">
      <input type="checkbox" name="remember" value="1" @checked(old('remember')) />
      <span>Se souvenir de moi</span>
    </label>

    <button class="button button-dark full-width" type="submit">
      Se connecter <span class="icon">→</span>
    </button>
  </form>

  <p class="auth-switch">
    Pas encore de compte ?
    <a href="{{ route('register') }}">Créer un compte</a>
  </p>

  <a class="back-link" href="{{ route('home') }}">← Retour à l’accueil</a>
@endsection
