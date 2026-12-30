@extends('admin.layouts.app')

@section('title', 'Edit Beranda · Panel Admin')

@section('content')
    <header class="admin-page-heading">
        <p><a href="{{ route('admin.index') }}">Kelola Konten</a> / Beranda</p>
        <h1>Edit Beranda</h1>
        <span>Ubah teks, pimpinan, dan informasi yang tampil di halaman beranda.</span>
    </header>

    @if ($errors->any())
        <div class="admin-errors" role="alert">Periksa kembali isian yang ditandai.</div>
    @endif

    <form class="admin-form" method="POST" action="{{ route('admin.content.home.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <section class="admin-card admin-form-section">
            <h2>Judul beranda</h2>
            <div class="admin-form-grid">
                <label class="admin-field">
                    <span>Judul situs</span>
                    <input name="title" value="{{ old('title', $dashboard->title) }}" required>
                    @error('title') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field">
                    <span>Subjudul</span>
                    <input name="subtitle" value="{{ old('subtitle', $dashboard->subtitle) }}" required>
                    @error('subtitle') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field">
                    <span>Teks atas poster</span>
                    <input name="posterLabel" value="{{ old('posterLabel', $dashboard->posterLabel) }}" required>
                    @error('posterLabel') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field">
                    <span>Judul utama poster</span>
                    <input name="posterTitle" value="{{ old('posterTitle', $dashboard->posterTitle) }}" required>
                    @error('posterTitle') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field admin-field--full">
                    <span>Judul bagian pimpinan</span>
                    <input name="sectionTitle" value="{{ old('sectionTitle', $dashboard->sectionTitle) }}" required>
                    @error('sectionTitle') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="admin-card admin-form-section">
            <h2>Pimpinan</h2>
            @foreach ($dashboard->commissioners as $index => $commissioner)
                @php
                    $defaultPhoto = 'images/bawaslu/commissioner-'.str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT).'.webp';
                    $photo = array_key_exists('photo', $commissioner) ? $commissioner['photo'] : $defaultPhoto;
                    $photoUrl = $photo === null ? null : (str_starts_with($photo, 'bawaslu/people/') ? asset('storage/'.$photo) : asset($photo));
                @endphp
                <fieldset class="admin-person">
                    <legend>Anggota {{ $index + 1 }}</legend>
                    <div class="admin-photo-editor" data-photo-editor>
                        <img class="admin-photo-editor__preview" src="{{ $photoUrl ?? '' }}" alt="" data-photo-preview @if ($photoUrl === null) hidden @endif>
                        <div class="admin-photo-editor__controls">
                            <label class="admin-field">
                                <span>Ganti foto (JPG, PNG, atau WebP; maks. 4 MB)</span>
                                <input type="file" name="commissioners[{{ $index }}][photo]" accept="image/jpeg,image/png,image/webp" data-photo-input>
                                @error("commissioners.{$index}.photo") <span class="admin-field__error">{{ $message }}</span> @enderror
                            </label>
                            <label class="admin-checkbox">
                                <input type="checkbox" name="commissioners[{{ $index }}][removePhoto]" value="1" data-photo-remove @checked(old("commissioners.{$index}.removePhoto"))>
                                <span>Hapus foto</span>
                            </label>
                        </div>
                    </div>
                    <div class="admin-form-grid">
                        <label class="admin-field">
                            <span>Nama</span>
                            <input name="commissioners[{{ $index }}][name]" value="{{ old("commissioners.{$index}.name", $commissioner['name']) }}" required>
                            @error("commissioners.{$index}.name") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                        <label class="admin-field">
                            <span>Jabatan</span>
                            <input name="commissioners[{{ $index }}][role]" value="{{ old("commissioners.{$index}.role", $commissioner['role']) }}" required>
                            @error("commissioners.{$index}.role") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                        <label class="admin-field admin-field--full">
                            <span>Penugasan (satu baris per penugasan)</span>
                            <textarea name="commissioners[{{ $index }}][assignments]" rows="4">{{ old("commissioners.{$index}.assignments", implode("\n", $commissioner['assignments'] ?? [])) }}</textarea>
                            @error("commissioners.{$index}.assignments") <span class="admin-field__error">{{ $message }}</span> @enderror
                        </label>
                    </div>
                </fieldset>
            @endforeach
        </section>

        <section class="admin-card admin-form-section">
            <h2>Sekretariat</h2>
            @php
                $secretariatPhoto = array_key_exists('photo', $dashboard->secretariat) ? $dashboard->secretariat['photo'] : 'images/bawaslu/commissioner-08.webp';
                $secretariatPhotoUrl = $secretariatPhoto === null ? null : (str_starts_with($secretariatPhoto, 'bawaslu/people/') ? asset('storage/'.$secretariatPhoto) : asset($secretariatPhoto));
            @endphp
            <div class="admin-photo-editor" data-photo-editor>
                <img class="admin-photo-editor__preview" src="{{ $secretariatPhotoUrl ?? '' }}" alt="" data-photo-preview @if ($secretariatPhotoUrl === null) hidden @endif>
                <div class="admin-photo-editor__controls">
                    <label class="admin-field">
                        <span>Ganti foto (JPG, PNG, atau WebP; maks. 4 MB)</span>
                        <input type="file" name="secretariat[photo]" accept="image/jpeg,image/png,image/webp" data-photo-input>
                        @error('secretariat.photo') <span class="admin-field__error">{{ $message }}</span> @enderror
                    </label>
                    <label class="admin-checkbox">
                        <input type="checkbox" name="secretariat[removePhoto]" value="1" data-photo-remove @checked(old('secretariat.removePhoto'))>
                        <span>Hapus foto</span>
                    </label>
                </div>
            </div>
            <div class="admin-form-grid">
                <label class="admin-field">
                    <span>Nama</span>
                    <input name="secretariat[name]" value="{{ old('secretariat.name', $dashboard->secretariat['name']) }}" required>
                    @error('secretariat.name') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field">
                    <span>Jabatan</span>
                    <input name="secretariat[role]" value="{{ old('secretariat.role', $dashboard->secretariat['role']) }}" required>
                    @error('secretariat.role') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <section class="admin-card admin-form-section">
            <h2>Daftar informasi</h2>
            <div class="admin-form-grid">
                <label class="admin-field">
                    <span>Tugas dan peran (satu per baris)</span>
                    <textarea name="taskRoles" rows="5">{{ old('taskRoles', implode("\n", $dashboard->taskRoles)) }}</textarea>
                    @error('taskRoles') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field">
                    <span>Divisi (satu per baris)</span>
                    <textarea name="divisions" rows="5">{{ old('divisions', implode("\n", $dashboard->divisions)) }}</textarea>
                    @error('divisions') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
                <label class="admin-field admin-field--full">
                    <span>Tautan informasi poster (satu per baris)</span>
                    <textarea name="quickLinks" rows="6">{{ old('quickLinks', implode("\n", $dashboard->quickLinks)) }}</textarea>
                    @error('quickLinks') <span class="admin-field__error">{{ $message }}</span> @enderror
                </label>
            </div>
        </section>

        <div class="admin-form-actions">
            <a class="admin-button admin-button--secondary" href="{{ route('admin.index') }}">Batal</a>
            <button class="admin-button" type="submit">Simpan perubahan</button>
        </div>
    </form>
@endsection
