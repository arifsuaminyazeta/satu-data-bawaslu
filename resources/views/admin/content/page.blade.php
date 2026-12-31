@extends('admin.layouts.app')

@section('title', 'Edit '.$page['name'].' · Panel Admin')

@section('content')
    <header class="admin-page-heading">
        <p><a href="{{ route('admin.index') }}">Kelola Konten</a> / {{ $page['category'] }}</p>
        <h1>Edit Halaman</h1>
        <span>Ubah isi halaman dan data yang ditampilkan pada grafik.</span>
    </header>

    @if ($errors->any())
        <div class="admin-errors" role="alert">Periksa kembali isian yang ditandai.</div>
    @endif

    <div class="admin-page-editor">
        <form class="admin-form" method="POST" action="{{ route('admin.content.page.update', $page['slug']) }}">
            @csrf
            @method('PUT')

            <section class="admin-card admin-form-section">
                <h2>Informasi halaman</h2>
                <div class="admin-form-grid">
                    <label class="admin-field">
                        <span>Nama di navigasi</span>
                        <input name="navigationName" value="{{ old('navigationName', $page['name']) }}" data-preview-navigation-name required>
                        @error('navigationName') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                    <label class="admin-field">
                        <span>Kategori</span>
                        <input name="category" value="{{ old('category', $page['category']) }}" data-preview-category-input required>
                        @error('category') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                    <label class="admin-field admin-field--full">
                        <span>Deskripsi kategori</span>
                        <input name="categoryDescription" value="{{ old('categoryDescription', $categoryDescription) }}">
                        @error('categoryDescription') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                    <label class="admin-field admin-field--full">
                        <span>Judul halaman</span>
                        <input name="title" value="{{ old('title', $page['title']) }}" data-preview-title-input required>
                        @error('title') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                    <label class="admin-field admin-field--full">
                        <span>Label ringkasan (satu per baris)</span>
                        <textarea name="metrics" rows="4" data-preview-metrics-input>{{ old('metrics', implode("\n", $page['metrics'])) }}</textarea>
                        @error('metrics') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                </div>
            </section>

            @foreach ($page['blocks'] as $index => $block)
                <section class="admin-card admin-form-section">
                    @if ($block['type'] === 'chart')
                        <h2>Grafik {{ $index + 1 }}</h2>
                        <label class="admin-field">
                            <span>Judul grafik</span>
                            <input name="blocks[{{ $index }}][title]" value="{{ old("blocks.{$index}.title", $block['title']) }}" data-preview-chart-title-input="{{ $index }}" required>
                            @error("blocks.{$index}.title") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                        @php($chartTypes = ['bar' => 'Batang', 'bar-horizontal' => 'Batang horizontal', 'pie' => 'Lingkaran (pie)', 'line' => 'Garis', 'table' => 'Tabel'])
                        <label class="admin-field">
                            <span>Tipe grafik</span>
                            <select name="blocks[{{ $index }}][chartType]" data-chart-type="{{ $index }}">
                                @foreach ($chartTypes as $value => $labelText)
                                    <option value="{{ $value }}" @selected(old("blocks.{$index}.chartType", $block['chartType'] ?? 'bar') === $value)>{{ $labelText }}</option>
                                @endforeach
                            </select>
                        </label>
                        <input type="hidden" name="blocks[{{ $index }}][data]" data-chart-data="{{ $index }}" value="{{ old("blocks.{$index}.data", json_encode(['columns' => $block['columns'] ?? ['Kategori', 'Jumlah'], 'rows' => $block['rows'] ?? []])) }}">
                        <label class="admin-field admin-field--spaced">
                            <span>Unggah data (Excel/CSV)</span>
                            <input type="file" accept=".xlsx,.xls,.csv" data-chart-upload="{{ $index }}" data-parse-url="{{ route('admin.content.chart.parse', ['slug' => $page['slug'], 'index' => $index]) }}" data-csrf="{{ csrf_token() }}">
                            <small>Baris pertama berisi judul kolom (Kategori, lalu nama seri), baris berikutnya berisi data. <a href="{{ route('admin.content.chart.template', ['slug' => $page['slug'], 'index' => $index]) }}">Unduh template</a></small>
                            @error("blocks.{$index}.data") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                        <label class="admin-field admin-field--spaced">
                            <span>Atau tempel data CSV (opsional)</span>
                            <textarea rows="4" placeholder="Kategori,Jumlah&#10;Lampung Tengah,25" data-chart-paste="{{ $index }}"></textarea>
                        </label>
                    @else
                        <h2>Catatan {{ $index + 1 }}</h2>
                        <label class="admin-field">
                            <span>Isi catatan</span>
                            <textarea name="blocks[{{ $index }}][body]" rows="5" data-preview-note-input="{{ $index }}" required>{{ old("blocks.{$index}.body", $block['body']) }}</textarea>
                            @error("blocks.{$index}.body") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                    @endif
                </section>
            @endforeach

            <div class="admin-form-actions">
                <a class="admin-button admin-button--secondary" href="{{ route('admin.index') }}">Batal</a>
                <button class="admin-button" type="submit">Simpan perubahan</button>
            </div>
        </form>

        <aside class="admin-preview">
            <section class="admin-card admin-preview__card">
                <header class="admin-preview__heading">
                    <h2>Pratinjau langsung</h2>
                    <p>Berubah mengikuti isian form, belum disimpan.</p>
                    <strong data-preview-navigation-label>{{ $page['name'] }}</strong>
                </header>
                @include('dashboard.partials.report-page', ['page' => $page, 'isAdminPreview' => true])
            </section>
        </aside>
    </div>
@endsection
