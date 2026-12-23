@extends('layouts.auth')

@section('title', 'Créer un compte — JobConnect')

@section('content')
  <span class="kicker">JobConnect</span>
  <h1>Construisons la suite ensemble.</h1>
  <p>Créez votre compte et commencez à explorer.</p>

  <form method="POST" action="{{ route('register.store') }}">
    @csrf

    <label>
      Nom complet
      <input
        name="name"
        type="text"
        value="{{ old('name') }}"
        required
        autofocus
        placeholder="Votre nom ou entreprise"
      />
      @error('name')
        <small class="field-error">{{ $message }}</small>
      @enderror
    </label>

    <label>
      Je suis
      <select name="role" required>
        <option value="candidate" @selected(old('role', 'candidate') === 'candidate')>Candidat</option>
        <option value="recruiter" @selected(old('role') === 'recruiter')>Recruteur</option>
      </select>
      @error('role')
        <small class="field-error">{{ $message }}</small>
      @enderror
    </label>

    <label>
      Adresse e-mail
      <input
        name="email"
        type="email"
        value="{{ old('email') }}"
        required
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
        minlength="8"
        placeholder="8 caractères minimum"
      />
      @error('password')
        <small class="field-error">{{ $message }}</small>
      @enderror
    </label>

    <label>
      Confirmer le mot de passe
      <input
        name="password_confirmation"
        type="password"
        required
        minlength="8"
        placeholder="Répétez votre mot de passe"
      />
    </label>

    <button class="button button-dark full-width" type="submit">
      Créer mon compte <span class="icon">→</span>
    </button>
  </form>

  <p class="auth-switch">
    Vous avez déjà un compte ?
    <a href="{{ route('login') }}">Se connecter</a>
  </p>

  <a class="back-link" href="{{ route('home') }}">← Retour à l’accueil</a>
@endsection
