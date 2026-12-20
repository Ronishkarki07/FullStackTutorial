@props(['id' => 'modal', 'title' => ''])

<div class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4" id="{{ $id }}">
    <div class="w-full max-w-lg rounded-lg bg-white shadow-xl">

        <div class="modal-header flex items-center justify-between border-b border-slate-200 px-5 py-4">
            <h2 class="text-lg font-semibold">{{ $title }}</h2>
            <button type="button" class="modal-close cursor-pointer text-2xl leading-none text-slate-500 hover:text-slate-800" aria-label="Close">&times;</button>
        </div>

        <div class="modal-body p-5"></div>

    </div>
</div>