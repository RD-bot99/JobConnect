@extends('layouts.recruiter')

@section('title', 'Publier une offre — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace recruteur</span>
    <h1>Publier une offre</h1>
    <p>Présentez clairement le poste et attirez les bons profils.</p>
  </section>

  <div class="container form-layout">
    <form class="form-card" method="POST" action="{{ route('recruiter.jobs.store') }}">
      @csrf

      @include('recruiter.jobs._form')

      <div class="table-actions">
        <button class="button button-dark" type="submit">
          Publier cette offre <span class="icon">→</span>
        </button>
        <a class="button button-outline" href="{{ route('recruiter.jobs.index') }}">Annuler</a>
      </div>
    </form>

    <aside class="profile-side">
      <span class="kicker">{{ $companyProfile?->company_name ?: $user->name }}</span>
      <h2>Une offre claire attire les bons candidats.</h2>
      <p>Utilisez un titre précis, détaillez les missions et indiquez les compétences réellement nécessaires.</p>
      <div class="profile-check">
        <span class="icon">✓</span> Offre visible après publication
      </div>
    </aside>
  </div>
@endsection
