@extends('layouts.base')

@section('shell')
  <section class="auth-page">
    <div class="auth-brand">
      <x-brand />
    </div>

    <div class="auth-card">
      <x-flash-messages />
      @yield('content')
    </div>
  </section>
@endsection
