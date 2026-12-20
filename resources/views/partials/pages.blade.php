@if($paginator->hasPages())
<nav class="pages" aria-label="Pagination">
@if($paginator->previousPageUrl())<a href="{{ $paginator->previousPageUrl() }}">Précédente</a>@endif
Page {{ $paginator->currentPage() }} sur {{ $paginator->lastPage() }}
@if($paginator->nextPageUrl())<a href="{{ $paginator->nextPageUrl() }}">Suivante</a>@endif
</nav>
@endif
