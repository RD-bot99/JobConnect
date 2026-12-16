@if (session('error'))
  <div class="alert-banner alert-error" role="alert">{{ session('error') }}</div>
@endif

@if (session('warning'))
  <div class="alert-banner alert-warning" role="alert">{{ session('warning') }}</div>
@endif

@if (session('success'))
  <div class="alert-banner alert-success" role="status">{{ session('success') }}</div>
@endif

@if ($errors->any())
  <div class="alert-banner alert-error" role="alert">
    <strong>Veuillez corriger les erreurs suivantes :</strong>
    <ul>
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
