<aside class="w-full shrink-0 bg-slate-900 p-5 text-slate-100 md:min-h-screen md:w-60 md:p-6">
    <div class="mb-8 text-xl font-bold tracking-wide">
        Task Manager
    </div>
    <nav class="space-y-2">
        @auth
        <a href="{{ route('tasks.index') }}"
            class="block rounded-md px-4 py-3 text-slate-300 transition hover:bg-slate-700 hover:text-white {{ request()->routeIs('tasks.index') ? 'bg-slate-700 text-white' : '' }}">
            Tasks
        </a>

        <a href="{{ route('tasks.create') }}"
            class="block rounded-md px-4 py-3 text-slate-300 transition hover:bg-slate-700 hover:text-white {{ request()->routeIs('tasks.create') ? 'bg-slate-700 text-white' : '' }}">
            Create Task
        </a>

        <div class="mt-8 border-t border-slate-700 pt-5">
            <p class="mb-1 text-sm text-slate-400">Logged in as</p>
            <p class="mb-4 font-medium">{{ auth()->user()->name }}</p>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <x-button type="submit">Log out</x-button>
            </form>
        </div>
        @endauth

        @guest
        <a href="{{ route('login') }}" class="block rounded-md px-4 py-3 text-slate-300 transition hover:bg-slate-700 hover:text-white">Log in</a>
        <a href="{{ route('register') }}" class="block rounded-md px-4 py-3 text-slate-300 transition hover:bg-slate-700 hover:text-white">Register</a>
        @endguest
    </nav>

</aside>