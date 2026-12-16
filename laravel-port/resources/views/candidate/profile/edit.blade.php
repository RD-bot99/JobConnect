@extends('layouts.candidate')

@section('title', 'Modifier mon profil — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace candidat</span>
    <h1>Modifier mon profil</h1>
    <p>Présentez votre parcours avec les informations qui comptent.</p>
  </section>

  <div class="container form-layout">
    <form class="form-card" method="POST" action="{{ route('candidate.profile.update') }}">
      @csrf
      @method('PUT')

      <div class="form-card-heading">
        <div class="avatar large">{{ $user->initials() }}</div>
        <div>
          <h2>{{ $user->name }}</h2>
          <p>{{ $user->email }}</p>
        </div>
      </div>

      <label>
        Nom complet
        <input
          name="name"
          type="text"
          required
          value="{{ old('name', $user->name) }}"
          placeholder="Votre nom complet"
        />
        @error('name')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <label>
        Titre professionnel
        <input
          name="professional_title"
          type="text"
          required
          value="{{ old('professional_title', $profile->professional_title) }}"
          placeholder="Ex. Développeuse web"
        />
        @error('professional_title')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <div class="form-row">
        <label>
          Ville
          <input
            name="city"
            type="text"
            required
            value="{{ old('city', $profile->city) }}"
            placeholder="Votre ville"
          />
          @error('city')
            <small class="field-error">{{ $message }}</small>
          @enderror
        </label>

        <label>
          Téléphone
          <input
            name="phone"
            type="text"
            value="{{ old('phone', $profile->phone) }}"
            placeholder="+212 ..."
          />
          @error('phone')
            <small class="field-error">{{ $message }}</small>
          @enderror
        </label>
      </div>

      <label>
        Compétences
        <input
          name="skills"
          type="text"
          required
          value="{{ old('skills', $profile->skills) }}"
          placeholder="Laravel, Figma, gestion de projet"
        />
        @error('skills')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <label>
        À propos de vous
        <textarea
          name="bio"
          rows="5"
          placeholder="Parlez de votre parcours..."
        >{{ old('bio', $profile->bio) }}</textarea>
        @error('bio')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <div class="table-actions">
        <button class="button button-dark" type="submit">
          Enregistrer mon profil <span class="icon">→</span>
        </button>
        <a class="button button-outline" href="{{ route('candidate.profile.show') }}">Annuler</a>
      </div>
    </form>

    <aside class="profile-side">
      <span class="kicker">Conseil</span>
      <h2>Les détails font la différence.</h2>
      <p>Un titre clair et quelques compétences pertinentes permettent aux recruteurs de comprendre rapidement votre valeur.</p>
      <div class="profile-check">
        <span class="icon">✓</span> Profil visible dans vos candidatures
      </div>
    </aside>
  </div>
@endsection
