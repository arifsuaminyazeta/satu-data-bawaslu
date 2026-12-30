<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#a91e27">
    <meta name="description" content="Portal Data dan Informasi Kelembagaan Bawaslu Provinsi Lampung.">
    <title>@yield('title', 'Satu Data Bawaslu Provinsi Lampung')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="report-app">
    <header class="report-toolbar">
        <button class="report-menu-toggle" id="report-navigation-toggle" type="button" aria-controls="report-sidebar" aria-expanded="false" aria-label="Buka navigasi halaman">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="2"></path>
            </svg>
        </button>
        <a class="report-brand" href="{{ route('home') }}" aria-label="Kembali ke beranda Satu Data Bawaslu Lampung">
            <img class="report-brand__mark" src="{{ asset('images/bawaslu/bawaslu-logo.webp') }}" alt="">
            <span class="report-brand__copy">
                <strong>SATU DATA</strong>
                <span>BAWASLU PROVINSI LAMPUNG</span>
            </span>
        </a>
        <span class="report-toolbar__divider" aria-hidden="true"></span>
        <div class="report-toolbar__title">
            <span>Portal Data dan Informasi Kelembagaan</span>
            <strong>{{ $currentPageTitle }}</strong>
        </div>
    </header>

    <div class="report-workspace">
        <aside class="report-sidebar" id="report-sidebar">
            <nav class="report-navigation" id="report-navigation" aria-label="Navigasi halaman dashboard">
                <a class="report-navigation__link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">
                    <span class="report-navigation__label">Beranda</span>
                </a>
                @foreach ($navigationGroups as $category => $categoryPages)
                    <details class="report-navigation__category" data-navigation-category="{{ $category }}" @if (request()->routeIs('dashboard.page') && $categoryPages->contains('slug', request()->route('slug'))) open @endif>
                        <summary class="report-navigation__group">{{ $category }}</summary>
                        @foreach ($categoryPages as $navPage)
                            <a class="report-navigation__link {{ request()->routeIs('dashboard.page') && request()->route('slug') === $navPage['slug'] ? 'is-active' : '' }}" href="{{ route('dashboard.page', $navPage['slug']) }}">
                                <span class="report-navigation__label">{{ $navPage['name'] }}</span>
                            </a>
                        @endforeach
                    </details>
                @endforeach
            </nav>
            <div class="report-sidebar__footer">
                <span class="report-sidebar__status"></span>
                <span>Portal data kelembagaan</span>
                <a class="report-sidebar__admin-login" href="{{ route('admin.login') }}">Login Admin</a>
            </div>
        </aside>
        <button class="report-sidebar__backdrop" type="button" aria-label="Tutup navigasi" hidden></button>
        <main class="report-stage">
            @yield('content')
        </main>
    </div>
</body>
</html>
