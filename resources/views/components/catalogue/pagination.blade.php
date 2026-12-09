@props(['items', 'singular', 'plural'])

<div class="list-footer">
    <p>{{ $items->total() }} {{ $items->total() === 1 ? $singular : $plural }}</p>

    @if ($items->hasPages())
        <nav class="pagination" aria-label="Pagination">
            @if ($items->previousPageUrl())
                <a class="button button--small" href="{{ $items->previousPageUrl() }}" rel="prev">Précédent</a>
            @endif

            <span>Page {{ $items->currentPage() }} sur {{ $items->lastPage() }}</span>

            @if ($items->nextPageUrl())
                <a class="button button--small" href="{{ $items->nextPageUrl() }}" rel="next">Suivant</a>
            @endif
        </nav>
    @endif
</div>
