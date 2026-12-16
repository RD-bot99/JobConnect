@extends('layouts.candidate')

@section('title', 'Mon profil — JobConnect')

@section('content')
  <section class="page-intro container">
    <span class="kicker">Espace candidat</span>
    <h1>Mon profil</h1>
    <p>Consultez les informations présentées aux recruteurs lors de vos candidatures.</p>
  </section>

  <div class="container form-layout">
    <article class="detail-main">
      <div class="candidate-profile-head">
        <span class="avatar large">{{ $user->initials() }}</span>
        <div>
          <span class="kicker">Profil candidat</span>
          <h1>{{ $user->name }}</h1>
          <p>{{ $profile->professional_title ?: 'Titre professionnel non renseigné' }} · {{ $profile->city ?: 'Ville non renseignée' }}</p>
        </div>
      </div>

      <div class="detail-section">
        <h2>Coordonnées</h2>
        <div class="detail-tags">
          <span>{{ $user->email }}</span>
          <span>{{ $profile->phone ?: 'Téléphone non renseigné' }}</span>
          <span>{{ $profile->city ?: 'Ville non renseignée' }}</span>
        </div>
      </div>

      <div class="detail-section">
        <h2>Compétences</h2>
        <div class="detail-tags">
          @if ($profile->skills)
            @foreach (array_filter(array_map('trim', explode(',', $profile->skills))) as $skill)
              <span>{{ $skill }}</span>
            @endforeach
          @else
            <span>Aucune compétence renseignée</span>
          @endif
        </div>
      </div>

      <div class="detail-section">
        <h2>À propos de vous</h2>
        <p>{!! $profile->bio ? nl2br(e($profile->bio)) : 'Ajoutez une courte présentation pour mettre en valeur votre parcours.' !!}</p>
      </div>
    </article>

    <aside class="profile-side">
      <span class="kicker">Mise à jour</span>
      <h2>Gardez votre profil à jour.</h2>
      <p>Les recruteurs consultent votre titre, votre ville, vos compétences et votre présentation lorsqu’ils étudient vos candidatures.</p>

      <div class="profile-check">
        <span class="icon">✓</span> Profil visible dans vos candidatures
      </div>

      <div style="margin-top: 24px;">
        <a class="button button-dark full-width" href="{{ route('candidate.profile.edit') }}">
          Modifier mon profil <span class="icon">→</span>
        </a>
      </div>
    </aside>
  </div>
@endsection
