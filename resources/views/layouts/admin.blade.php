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
    <div class="min-h-screen md:flex">
        <aside class="border-line bg-panel/50 border-b md:w-56 md:shrink-0 md:border-b-0 md:border-r">
            <div class="px-6 py-5">
                <a href="{{ route('admin.dashboard') }}"
                    class="text-cyan border-line rounded border px-2 py-1 font-mono text-sm">NK. admin</a>
            </div>

            <nav class="flex flex-wrap gap-x-5 gap-y-3 px-6 pb-5 md:flex-col md:pb-0">
                <x-admin-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">Dashboard</x-admin-link>
                <x-admin-link :href="route('admin.skills.index')" :active="request()->routeIs('admin.skills.*')">Skills</x-admin-link>
                <x-admin-link :href="route('admin.projects.index')" :active="request()->routeIs('admin.projects.*')">Projek</x-admin-link>
                <x-admin-link :href="route('admin.experiences.index')" :active="request()->routeIs('admin.experiences.*')">Pengalaman</x-admin-link>
                <x-admin-link :href="route('admin.messages.index')" :active="request()->routeIs('admin.messages.*')">Pesan</x-admin-link>
                <x-admin-link :href="route('admin.profile.edit')" :active="request()->routeIs('admin.profile.*')">Profil</x-admin-link>
                <x-admin-link :href="route('home')" target="_blank">Lihat situs ↗</x-admin-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-muted hover:text-cyan font-mono text-xs transition">Logout</button>
                </form>
            </nav>
        </aside>

        <main class="min-w-0 flex-1 px-6 py-8 md:px-10">
            @if (session('success'))
                <div class="bg-cyan/10 border-cyan text-cyan mb-6 rounded-lg border px-4 py-3 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>

</html>
