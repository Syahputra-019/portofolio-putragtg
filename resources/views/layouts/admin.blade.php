<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') — Admin</title>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink text-paper font-sans antialiased">
    <div class="md:flex min-h-screen">
        <aside class="md:w-56 md:shrink-0 border-b md:border-b-0 md:border-r border-line bg-panel/50">
            <div class="px-6 py-5">
                <a href="{{ route('admin.dashboard') }}" class="font-mono text-sm text-cyan border border-line rounded px-2 py-1">NK. admin</a>
            </div>

            <nav class="px-6 pb-5 md:pb-0 flex flex-wrap md:flex-col gap-x-5 gap-y-3">
                <x-admin-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-admin-link>
                <x-admin-link :href="route('admin.skills.index')" :active="request()->routeIs('admin.skills.*')">Skills</x-admin-link>
                <x-admin-link :href="route('home')" target="_blank">Lihat situs ↗</x-admin-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="font-mono text-xs text-muted hover:text-cyan transition">Logout</button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 min-w-0 px-6 md:px-10 py-8">
            @if (session('success'))
                <div class="mb-6 bg-cyan/10 border border-cyan text-cyan rounded-lg px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>