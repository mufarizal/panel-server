<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Server') | Panel Server</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-surface font-sans text-ink antialiased">
    <div class="flex min-h-screen">

        {{-- Latar gelap saat sidebar terbuka di layar kecil --}}
        <div id="backdrop" class="fixed inset-0 z-30 hidden bg-black/50 lg:hidden"></div>

        {{-- SIDEBAR --}}
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 z-40 flex w-60 shrink-0 -translate-x-full flex-col border-r border-sidebar-line bg-sidebar text-sidebar-text transition-transform lg:static lg:translate-x-0">

            <div class="flex h-14 items-center gap-2 border-b border-sidebar-line px-4">
                <div class="flex h-7 w-7 items-center justify-center rounded bg-accent text-white">
                    <span class="material-symbols-outlined text-[18px]">dns</span>
                </div>
                <div class="leading-tight">
                    <p class="text-sm font-semibold text-white">Panel Server</p>
                    <p class="font-mono text-xs text-sidebar-text">mufarizal.my.id</p>
                </div>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-2 py-4">
                <p class="px-2 pb-1 text-xs font-medium uppercase tracking-wider text-sidebar-text">Workspace</p>

                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-2 rounded px-2 py-1.5 text-sm
                      {{ request()->routeIs('dashboard') ? 'bg-sidebar-hover text-white' : 'hover:bg-sidebar-hover hover:text-white' }}">
                    <span class="material-symbols-outlined text-[18px]">dashboard</span>
                    Overview
                </a>
                <a href="{{ route('projects.index') }}"
                    class="flex items-center gap-2 rounded px-2 py-1.5 text-sm
                {{ request()->routeIs('projects.*') ? 'bg-sidebar-hover text-white' : 'hover:bg-sidebar-hover hover:text-white' }}">
                    <span class="material-symbols-outlined text-[18px]">folder</span>Projects</a>
            </nav>
        </aside>

        {{-- KOLOM UTAMA --}}
        <div class="flex min-w-0 flex-1 flex-col">

            {{-- NAVBAR --}}
            <header class="sticky top-0 z-20 flex h-14 items-center gap-2 border-b border-line bg-card px-4 lg:px-6">
                <button id="menu-button" type="button" aria-label="Buka menu"
                    class="inline-flex h-9 w-9 items-center justify-center rounded hover:bg-surface lg:hidden">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
                <span class="text-sm text-muted">Workspace</span>
                <span class="material-symbols-outlined text-[16px] text-muted">chevron_right</span>
                <span class="text-sm font-medium">@yield('title', 'Panel Server')</span>
            </header>

            <form method="POST" action="{{ route('logout') }}" class="ml-auto">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-1 rounded px-2 py-1.5 text-sm text-muted hover:bg-surface hover:text-ink">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    Keluar
                </button>
            </form>

            {{-- ISI HALAMAN --}}
            <main class="mx-auto w-full max-w-[1440px] flex-1 p-4 lg:p-6">
                @yield('content')
            </main>

            {{-- FOOTER --}}
            <footer class="border-t border-line px-4 py-3 text-xs text-muted lg:px-6">
                Panel Server &middot; mufarizal.my.id
            </footer>
        </div>
    </div>

    <script>
        // Buka dan tutup sidebar di layar kecil
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('backdrop');

        function toggleSidebar() {
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }

        document.getElementById('menu-button').addEventListener('click', toggleSidebar);
        backdrop.addEventListener('click', toggleSidebar);
    </script>
</body>

</html>
