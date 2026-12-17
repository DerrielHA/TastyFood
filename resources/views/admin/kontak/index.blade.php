@extends('layouts.admin-app')

@section('title', 'Kontak')
@section('page-title', 'KONTAK')
@section('page-subtitle', 'Kelola informasi kontak yang ditampilkan pada website')

@section('content')
    <form method="POST" action="{{ route('admin.kontak.update') }}">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:24px;">
            <div class="card-header">
                <h3>Informasi Kontak</h3>
            </div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Alamat <span class="req">*</span></label>
                        <textarea name="alamat" class="form-control" style="min-height:100px;" required>{{ old('alamat', $kontak->alamat) }}</textarea>
                        @error('alamat')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Email <span class="req">*</span></label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $kontak->email) }}"
                            required>
                        @error('email')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Nomor Telepon <span class="req">*</span></label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $kontak->phone) }}"
                            required>
                        @error('phone')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h3>Lokasi / Maps</h3>
            </div>

            <div class="card-body" style="height: 500px;">
                @if(str_starts_with($kontak->maps ?? '', 'https://www.google.com/maps/embed'))
                    <iframe title="Pratinjau lokasi" src="{{ $kontak->maps }}" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                @else
                    <p class="form-hint">Masukkan tautan embed Google Maps untuk melihat pratinjau lokasi.</p>
                @endif
            </div>
            <div class="card-body">
                <div class="form-group">
                    <label>Google Maps (Embed Link) <span class="req">*</span></label>
                    <input type="text" name="maps" class="form-control" value="{{ old('maps', $kontak->maps) }}"
                        required>
                    <p class="form-hint">Tempel link "Embed a map" dari Google Maps &rarr; Share &rarr; Embed a map.</p>
                    @error('maps')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
