@extends('layouts.admin-app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Perbarui data akun ' . $user->name)

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>Data User</h3>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user) }}">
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

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input id="password" type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak diubah">
                        @error('password') <small class="field-error">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
