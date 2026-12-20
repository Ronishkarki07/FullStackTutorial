<x-layouts.app title="Create Task">

    <x-page-header
        title="Create Task"
        description="Add a new task to your task manager" />

    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">

        <form action="{{ route('tasks.store') }}" method="POST">

            @csrf

            <x-form.input
                label="Task Title"
                name="title" />

            <div class="mb-5">

                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">Description</label>

                <textarea id="description" name="description" rows="4"
                    class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>

                @error('description')
                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <div class="mb-5">

                <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Status</label>

                <select id="status" name="status" class="w-full rounded-md border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>

                </select>

                @error('status')
                <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                @enderror

            </div>

            <x-form.input
                label="Due Date"
                name="due_date"
                type="date" />

            <x-button type="submit">
                Save Task
            </x-button>

            <a href="{{ route('tasks.index') }}"
                class="ml-2 inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>