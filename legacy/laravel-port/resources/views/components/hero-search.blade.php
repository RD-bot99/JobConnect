@props([
  'action' => route('jobs.index'),
  'query' => request('query', ''),
  'city' => request('city', ''),
  'contract' => request('contract', ''),
])

<form class="search-panel" method="GET" action="{{ $action }}">
  <label>
    <span>Titre / mot-clé</span>
    <input
      name="query"
      value="{{ $query }}"
      placeholder="Ex. développeur web, comptable"
    />
  </label>

  <label>
    <span>Ville</span>
    <input
      name="city"
      value="{{ $city }}"
      placeholder="Ex. Marrakech, Rabat"
    />
  </label>

  <label>
    <span>Type de contrat</span>
    <select name="contract">
      <option value="">Tous les contrats</option>
      @foreach (['CDI', 'CDD', 'Stage'] as $type)
        <option value="{{ $type }}" @selected($contract === $type)>{{ $type }}</option>
      @endforeach
    </select>
  </label>

  <button class="button button-dark" type="submit">
    <span class="icon">⌕</span> Rechercher
  </button>
</form>
