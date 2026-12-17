<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#064E3B">
    <title>Masuk Admin — Tasty Food</title>
    <link rel="icon" href="{{ asset('assets/logoweb.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v=20261216-center">
</head>
<body class="login-page">
<div class="login-stage">
    <div class="login-photo" style="background-image: url('{{ asset('assets/makanan2.png') }}')" aria-hidden="true"></div>
    <div class="login-tint" aria-hidden="true"></div>
    <div class="login-decor" aria-hidden="true">
        <span class="glow glow-one"></span>
        <span class="glow glow-two"></span>
        <span class="leaf leaf-one"></span>
        <span class="leaf leaf-two"></span>
        <span class="organic-ring"></span>
    </div>

    <main class="login-layout">
        <section class="login-card" aria-labelledby="login-heading">
            <div class="login-brand"><span class="brand-symbol" aria-hidden="true">T</span><span>TASTY FOOD<span class="brand-dot">.</span></span></div>
            <div class="login-eyebrow"><span class="eyebrow-dot" aria-hidden="true"></span> AREA ADMINISTRATOR</div>
            <h1 id="login-heading">Selamat datang kembali</h1>

            @if(session('error'))
                <div class="login-alert" role="alert">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="login-alert" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.proses') }}" method="post" class="login-form" id="adminLoginForm">
                @csrf
                <div class="form-field">
                    <label for="email">Alamat email</label>
                    <div class="input-wrap">
                        <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="nama@contoh.com" autocomplete="username" inputmode="email" maxlength="254" required autofocus aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}">
                    </div>
                </div>

                <div class="form-field">
                    <label for="password">Kata sandi</label>
                    <div class="input-wrap">
                        <svg class="field-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                        <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                        <button type="button" class="password-toggle" id="passwordToggle" aria-label="Tampilkan kata sandi" aria-pressed="false" aria-controls="password">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/><path class="eye-slash" d="M4 20 20 4"/></svg>
                        </button>
                    </div>
                </div>

                <label class="remember-option"><input type="checkbox" name="remember" value="1" @checked(old('remember'))><span>Ingat saya</span></label>

                <button type="submit" class="login-submit" id="loginSubmit">
                    <span class="submit-label">Masuk ke dashboard</span>
                    <svg class="submit-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    <span class="submit-spinner" aria-hidden="true"></span>
                </button>
            </form>

            <a class="back-link" href="{{ route('home') }}"><span aria-hidden="true">←</span> Kembali ke website</a>
        </section>
    </main>
</div>
<script>
(() => {
    const password = document.getElementById('password');
    const toggle = document.getElementById('passwordToggle');
    const form = document.getElementById('adminLoginForm');
    const submit = document.getElementById('loginSubmit');
    let submitting = false;

    toggle.addEventListener('click', () => {
        const visible = password.type === 'password';
        password.type = visible ? 'text' : 'password';
        toggle.classList.toggle('is-visible', visible);
        toggle.setAttribute('aria-pressed', String(visible));
        toggle.setAttribute('aria-label', visible ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    });

    form.addEventListener('submit', event => {
        if (submitting) {
            event.preventDefault();
            return;
        }
        submitting = true;
        submit.classList.add('is-loading');
        submit.setAttribute('aria-busy', 'true');
        submit.querySelector('.submit-label').textContent = 'Memproses...';
        setTimeout(() => { submit.disabled = true; }, 0);
    });

    window.addEventListener('pageshow', () => {
        submitting = false;
        submit.disabled = false;
        submit.classList.remove('is-loading');
        submit.removeAttribute('aria-busy');
        submit.querySelector('.submit-label').textContent = 'Masuk ke dashboard';
    });
})();
</script>
</body>
</html>
