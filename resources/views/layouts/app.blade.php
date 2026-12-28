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
            <span class="report-brand__mark" aria-hidden="true">B</span>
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
        <span class="report-toolbar__page">Halaman {{ str_pad((string) $currentPageNumber, 2, '0', STR_PAD_LEFT) }} <span>/ 18</span></span>
    </header>

    <div class="report-workspace">
        <aside class="report-sidebar" id="report-sidebar">
            <div class="report-sidebar__heading">
                <span>HALAMAN LAPORAN</span>
                <span>{{ str_pad((string) ($dashboard->pageCount() + 1), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <nav class="report-navigation" id="report-navigation" aria-label="Navigasi halaman dashboard">
                <a class="report-navigation__link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">
                    <span class="report-navigation__number">01</span>
                    <span class="report-navigation__label">Beranda</span>
                </a>
                @foreach ($navigationPages as $navPage)
                    @if ($loop->first || $navigationPages[$loop->index - 1]['category'] !== $navPage['category'])
                        <p class="report-navigation__group">{{ $navPage['category'] }}</p>
                    @endif
                    <a class="report-navigation__link {{ request()->routeIs('dashboard.page') && request()->route('slug') === $navPage['slug'] ? 'is-active' : '' }}" href="{{ route('dashboard.page', $navPage['slug']) }}">
                        <span class="report-navigation__number">{{ str_pad((string) $navPage['pageNumber'], 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="report-navigation__label">{{ $navPage['name'] }}</span>
                    </a>
                @endforeach
            </nav>
            <div class="report-sidebar__footer">
                <span class="report-sidebar__status"></span>
                <span>Portal data kelembagaan</span>
            </div>
        </aside>
        <button class="report-sidebar__backdrop" type="button" aria-label="Tutup navigasi" hidden></button>
        <main class="report-stage">
            @yield('content')
        </main>
    </div>
</body>
</html>
