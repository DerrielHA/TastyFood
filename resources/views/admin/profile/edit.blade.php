@extends('layouts.admin-app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')
@section('page-subtitle', 'Kelola informasi akun yang sedang digunakan')

@section('content')

    <div class="profile-page-grid">
        <div class="card profile-summary-card">
            <div class="card-body">
                <div class="profile-summary-avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                <h3>{{ $user->name }}</h3>
                <p>{{ $user->email }}</p>
                <span class="badge badge-success"><i class="fa-solid fa-user-shield"></i> Admin</span>
                <div class="profile-joined">
                    Bergabung sejak {{ $user->created_at->format('d M Y') }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Edit Profil</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('admin.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="name">Nama <span class="req">*</span></label>
                            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email <span class="req">*</span></label>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group full profile-password-title">
                            <h4>Ganti Password</h4>
                            <p>Kosongkan bagian ini jika password tidak ingin diubah.</p>
                        </div>

                        <div class="form-group full">
                            <label for="current_password">Password Saat Ini</label>
                            <input id="current_password" type="password" name="current_password" class="form-control">
                            @error('current_password') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Password Baru</label>
                            <input id="password" type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                            @error('password') <small class="field-error">{{ $message }}</small> @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Profil</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection
