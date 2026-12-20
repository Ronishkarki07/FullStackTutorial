@props(['paginator'])

@if($paginator->hasPages())
<div class="flex flex-wrap items-center gap-1">

    @if($paginator->onFirstPage())
    <span class="cursor-not-allowed rounded border border-slate-200 px-3 py-2 text-sm text-slate-400">Prev</span>
    @else
    <a class="rounded border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-100" href="{{ $paginator->previousPageUrl() }}" data-page="{{ $paginator->currentPage() - 1 }}">Prev</a>
    @endif

    @foreach($paginator->getUrlRange(1, $paginator->lastPage()) as $page => $url)
    @if($page == $paginator->currentPage())
    <span class="rounded border border-blue-600 bg-blue-600 px-3 py-2 text-sm text-white">{{ $page }}</span>
    @else
    <a class="rounded border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-100" href="{{ $url }}" data-page="{{ $page }}">{{ $page }}</a>
    @endif
    @endforeach

    @if($paginator->hasMorePages())
    <a class="rounded border border-slate-300 px-3 py-2 text-sm text-slate-700 hover:bg-slate-100" href="{{ $paginator->nextPageUrl() }}" data-page="{{ $paginator->currentPage() + 1 }}">Next</a>
    @else
    <span class="cursor-not-allowed rounded border border-slate-200 px-3 py-2 text-sm text-slate-400">Next</span>
    @endif

</div>
@endif