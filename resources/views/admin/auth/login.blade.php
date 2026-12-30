<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#a91e27">
    <title>Login Admin · Satu Data Bawaslu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-app">
    <main class="admin-auth">
        <form class="admin-card admin-auth__card" method="POST" action="{{ route('admin.login.store') }}">
            @csrf
            <a class="admin-back-link" href="{{ route('home') }}">Kembali ke situs</a>
            <h1>Login Admin</h1>
            <p>Masuk untuk mengelola konten Satu Data Bawaslu.</p>

            <label class="admin-field">
                <span>Email</span>
                <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                @error('email')
                    <span class="admin-field__error">{{ $message }}</span>
                @enderror
            </label>

            <label class="admin-field">
                <span>Kata sandi</span>
                <input type="password" name="password" autocomplete="current-password" required>
                @error('password')
                    <span class="admin-field__error">{{ $message }}</span>
                @enderror
            </label>

            <label class="admin-checkbox">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </label>

            <button class="admin-button" type="submit">Masuk</button>
        </form>
    </main>
</body>
</html>
