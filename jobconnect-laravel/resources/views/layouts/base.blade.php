<!doctype html>
<html lang="fr">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="JobConnect, la plateforme de rencontre entre talents et entreprises." />
    <title>@yield('title', 'JobConnect — Trouvez le poste qui vous ressemble')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
  </head>
  <body>
    @yield('shell')

    @if (session('success'))
      <div class="toast" data-auto-dismiss role="status" aria-live="polite">{{ session('success') }}</div>
    @elseif (session('error'))
      <div class="toast toast-error" data-auto-dismiss role="alert" aria-live="assertive">{{ session('error') }}</div>
    @endif

    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
  </body>
</html>
