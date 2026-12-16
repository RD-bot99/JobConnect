@if ($paginator->hasPages())
  <nav class="pagination-wrap" aria-label="Pagination">
    <ul class="pagination-list">
      @if ($paginator->onFirstPage())
        <li class="is-disabled" aria-disabled="true"><span>← Précédent</span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">← Précédent</a></li>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <li class="is-disabled" aria-disabled="true"><span>{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li class="is-active" aria-current="page"><span>{{ $page }}</span></li>
            @else
              <li><a href="{{ $url }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Suivant →</a></li>
      @else
        <li class="is-disabled" aria-disabled="true"><span>Suivant →</span></li>
      @endif
    </ul>
  </nav>
@endif
