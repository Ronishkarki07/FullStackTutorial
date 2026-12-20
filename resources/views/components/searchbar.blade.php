{{-- Usage: <x-search-bar id="search" placeholder="Search tasks..." /> --}}
@props(['id' => 'search', 'placeholder' => 'Search...'])

<input type="text" id="{{ $id }}" class="mb-5 w-full rounded-md border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    placeholder="{{ $placeholder }}" value="{{ request('search') }}">