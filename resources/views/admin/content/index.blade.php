@extends('admin.layouts.app')

@section('title', 'Kelola Konten · Panel Admin')

@section('content')
    <header class="admin-page-heading">
        <p>Pengelolaan situs</p>
        <h1>Kelola Konten</h1>
        <span>Pilih bagian yang ingin diperbarui.</span>
    </header>

    <section class="admin-card admin-content-list">
        <h2>Beranda</h2>
        <p>Judul, pimpinan, tugas dan wewenang, serta tautan informasi.</p>
        <a class="admin-button" href="{{ route('admin.content.home') }}">Edit beranda</a>
    </section>

    @foreach ($dashboard->categories as $category)
        <section class="admin-card admin-content-list">
            <h2>{{ $category['title'] }}</h2>
            <div class="admin-content-list__items">
                @foreach ($category['items'] as $item)
                    <a href="{{ route('admin.content.page', $item['slug']) }}">{{ $item['name'] }}</a>
                @endforeach
            </div>
        </section>
    @endforeach
@endsection
