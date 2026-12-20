<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Task Manager' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100 text-slate-800 antialiased">

    <div class="min-h-screen md:flex">

        <x-navigation />

        <div class="min-w-0 flex-1">

            <header class="border-b border-slate-200 bg-white px-5 py-4 font-semibold sm:px-8">
                Task Management System
            </header>

            <main class="mx-auto max-w-7xl p-4 sm:p-8">

                {{ $slot }}

            </main>

        </div>
    </div>
    @stack("scripts")
</body>

</html>