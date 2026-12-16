<footer class="footer container">
  <div>
    <x-brand />
    <p>Des opportunités qui font avancer votre avenir.</p>
  </div>

  <div class="footer-links">
    <a href="{{ route('jobs.index') }}">Les offres</a>
    <a href="{{ route('about') }}">Notre mission</a>
    @guest
      <a href="{{ route('register') }}">Rejoindre JobConnect</a>
    @else
      <a href="{{ route('dashboard') }}">Mon espace</a>
    @endguest
  </div>

  <p class="footer-copy">© {{ date('Y') }} JobConnect</p>
</footer>
