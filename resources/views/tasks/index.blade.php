<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div data-can-manage="{{ auth()->user()->is_admin() ? 'true' : 'false' }}">

        <x-searchbar id="search" placeholder="Search tasks..." />

        <div id="task-grid" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse($tasks as $task)
                <x-task-card :task="$task" />
            @empty
                <div id="empty-state" class="col-span-full rounded-lg border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                    <h2 class="mb-2 text-lg font-semibold text-slate-700">No tasks found</h2>
                    <p>Create your first task to get started.</p>
                </div>
            @endforelse
        </div>
    </div>

    <x-modal id="task-modal" />

    @push("scripts")
    <script src="/js/tasks.js"></script>
    @endpush
</x-layouts.app>