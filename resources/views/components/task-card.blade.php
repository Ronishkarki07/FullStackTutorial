@props(['task'])

@php
    $statusClasses = match ($task->status) {
        'pending' => 'bg-amber-100 text-amber-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-slate-100 text-slate-700',
    };
@endphp

<article class="task-card flex h-full flex-col rounded-lg border border-slate-200 bg-white p-5 shadow-sm" data-task-id="{{ $task->id }}">
    <h2 class="mb-2 text-lg font-semibold text-slate-900">{{ $task->title }}</h2>
    <p class="mb-5 line-clamp-3 min-h-12 text-sm leading-relaxed text-slate-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <div class="mb-5 flex flex-wrap items-center justify-between gap-3 text-sm">
        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
        <span class="text-slate-500">
            Due: <span class="font-medium text-slate-700">{{ $task->due_date?->format('M d, Y') ?? 'Not set' }}</span>
        </span>
    </div>

    <div class="mt-auto flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}" class="rounded-md border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
            View
        </a>
        @if(auth()->user()->is_admin())
            <a href="{{ route('tasks.edit', $task) }}" class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Edit
            </a>
            <button type="button" class="ml-auto cursor-pointer rounded-md bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100" data-id="{{ $task->id }}" onclick="openDeleteModal(this)">
                Delete
            </button>
        @endif
    </div>
</article>
