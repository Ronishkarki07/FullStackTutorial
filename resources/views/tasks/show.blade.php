<x-layouts.app title="Task Details">

    @php
        $statusClasses = match ($task->status) {
            'pending' => 'bg-amber-100 text-amber-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            default => 'bg-slate-100 text-slate-700',
        };
    @endphp

    <x-page-header
        title="Task Details"
        description="View information about this task">
        <a href="{{ route('tasks.edit', $task) }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            Edit Task
        </a>
    </x-page-header>

    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <h2 class="mb-6 text-xl font-bold text-slate-900">{{ $task->title }}</h2>

        <div class="mb-1 text-sm font-medium text-slate-500">Description</div>

        <div class="mb-5 whitespace-pre-line text-slate-800">
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div class="mb-1 text-sm font-medium text-slate-500">Status</div>

        <div class="mb-5">
            <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div class="mb-1 text-sm font-medium text-slate-500">Due Date</div>

        <div class="mb-5 text-slate-800">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div class="mb-1 text-sm font-medium text-slate-500">Created At</div>

        <div class="mb-6 text-slate-800">
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        <a href="{{ route('tasks.index') }}"
            class="inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>