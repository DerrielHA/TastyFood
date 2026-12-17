<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Admin - Tasty Food</title>
    <link rel="stylesheet" href="/css/loginadmin.css">
</head>

<body>
    <div class="login-container">
        <div class="login-header">
            <h1>Register Admin</h1>
            <p>Buat akun untuk mengelola website Tasty Food</p>
        </div>

        <form action="{{ route('admin.register.proses') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama" required autofocus>
                @error('name')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" required>
                @error('email')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" required>
                @error('password')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="login-button">Daftar</button>
        </form>

        <p class="auth-switch">Sudah punya akun? <a href="{{ route('admin.login') }}">Masuk di sini</a></p>

        <div class="footer">
            &copy; {{ date('Y') }} Tasty Food
        </div>
    </div>
</body>
</html>
