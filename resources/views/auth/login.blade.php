<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk Admin | SELI</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-auth-body">
    <main class="admin-auth-shell">
        <section class="admin-login-card" aria-labelledby="login-title">
            <a class="admin-login-brand" href="{{ route('home') }}" aria-label="Kembali ke website SELI">
                <span aria-hidden="true">S</span>
                <strong>SELI Content Desk</strong>
            </a>
            <div class="admin-login-heading">
                <p>Area administrator</p>
                <h1 id="login-title">Kelola konten dengan tenang.</h1>
                <span>Masuk untuk memperbarui artikel, portofolio, dan komponen statis website.</span>
            </div>

            @if ($errors->any())
                <div class="admin-alert admin-alert--danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="admin-form admin-login-form">
                @csrf
                <div class="admin-field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                </div>
                <div class="admin-field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required>
                </div>
                <label class="admin-checkbox" for="remember">
                    <input id="remember" name="remember" type="checkbox" value="1">
                    <span>Ingat saya di perangkat ini</span>
                </label>
                <button class="admin-button admin-button--primary admin-button--wide" type="submit">Masuk ke dashboard</button>
            </form>
            <a class="admin-back-link" href="{{ route('home') }}">← Kembali ke website</a>
        </section>
        <aside class="admin-auth-note" aria-label="Informasi keamanan">
            <span>01 / Secure access</span>
            <p>Halaman ini hanya menerima akun yang memiliki hak administrator. Percobaan masuk dibatasi untuk melindungi sistem.</p>
        </aside>
    </main>
</body>
</html>
