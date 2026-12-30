<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#a91e27">
    <title>@yield('title', 'Panel Admin · Satu Data Bawaslu')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-app">
    <header class="admin-toolbar">
        <a class="admin-toolbar__brand" href="{{ route('admin.index') }}">Panel Admin Bawaslu</a>
        <nav class="admin-toolbar__actions" aria-label="Navigasi admin">
            <a href="{{ route('home') }}">Lihat situs</a>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
    </header>
    <main class="admin-main">
        @if (session('status'))
            <p class="admin-notice" role="status">{{ session('status') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
