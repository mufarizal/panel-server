<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Masuk') | Panel Server</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen items-center justify-center bg-surface p-4 font-sans text-ink antialiased">
    <div class="w-full max-w-sm">
        <div class="mb-6 flex items-center justify-center gap-2">
            <div class="flex h-8 w-8 items-center justify-center rounded bg-accent text-white">
                <span class="material-symbols-outlined text-[20px]">dns</span>
            </div>
            <span class="text-lg font-semibold">Panel Server</span>
        </div>

        @yield('content')

        <p class="mt-6 text-center text-xs text-muted">Panel Server &middot; mufarizal.my.id</p>
    </div>
</body>

</html>
