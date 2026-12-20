<x-layouts.app title="Log in">

    <x-page-header title="Log in" description="Sign in to see your tasks" />

    <div class="rounded-lg border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        <form action="{{ route('login') }}" method="POST">
            @csrf

            <x-form.input label="Email" name="email" type="email" />
            <x-form.input label="Password" name="password" type="password" />

            <x-button type="submit">Log in</x-button>
            <a href="{{ route('register') }}" class="ml-2 inline-flex items-center justify-center rounded-md bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-800 hover:bg-slate-300">Create an account</a>
        </form>
    </div>

</x-layouts.app>