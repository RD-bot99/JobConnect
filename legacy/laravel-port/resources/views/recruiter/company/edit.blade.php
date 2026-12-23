@extends('layouts.recruiter')

@section('title', 'Profil entreprise — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace recruteur</span>
    <h1>Profil entreprise</h1>
    <p>Donnez envie aux talents de découvrir votre environnement.</p>
  </section>

  <div class="container form-layout">
    <form class="form-card" method="POST" action="{{ route('recruiter.company.update') }}">
      @csrf
      @method('PUT')

      <label>
        Nom de l’entreprise
        <input
          name="company_name"
          type="text"
          required
          value="{{ old('company_name', $companyProfile->company_name) }}"
          placeholder="Ex. Atlas Digital"
        />
        @error('company_name')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <label>
        Secteur d’activité
        <input
          name="activity_sector"
          type="text"
          required
          value="{{ old('activity_sector', $companyProfile->activity_sector) }}"
          placeholder="Services numériques"
        />
        @error('activity_sector')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <label>
        Description
        <textarea
          name="description"
          rows="5"
          required
          placeholder="Présentez votre entreprise, votre culture et vos projets..."
        >{{ old('description', $companyProfile->description) }}</textarea>
        @error('description')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <div class="form-row">
        <label>
          Site internet
          <input
            name="website"
            type="text"
            value="{{ old('website', $companyProfile->website) }}"
            placeholder="https://votre-site.ma"
          />
          @error('website')
            <small class="field-error">{{ $message }}</small>
          @enderror
        </label>

        <label>
          Téléphone
          <input
            name="phone"
            type="text"
            value="{{ old('phone', $companyProfile->phone) }}"
            placeholder="+212 ..."
          />
          @error('phone')
            <small class="field-error">{{ $message }}</small>
          @enderror
        </label>
      </div>

      <label>
        Adresse
        <input
          name="address"
          type="text"
          value="{{ old('address', $companyProfile->address) }}"
          placeholder="Casablanca"
        />
        @error('address')
          <small class="field-error">{{ $message }}</small>
        @enderror
      </label>

      <button class="button button-dark" type="submit">
        Enregistrer le profil <span class="icon">→</span>
      </button>
    </form>

    <aside class="profile-side">
      <span class="kicker">Votre marque employeur</span>
      <h2>Un profil complet rassure les candidats.</h2>
      <p>Présentez votre mission, votre secteur et votre façon de travailler pour créer une première impression forte.</p>
      <div class="profile-check">
        <span class="icon">✓</span> Affiché sur toutes vos offres publiées
      </div>
    </aside>
  </div>
@endsection
