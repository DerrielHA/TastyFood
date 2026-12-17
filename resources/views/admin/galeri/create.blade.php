@extends('layouts.admin-app')

@section('title', 'Tambah Foto Galeri')
@section('page-title', 'Tambah Foto Galeri')
@section('page-subtitle', 'Unggah foto baru untuk galeri restoran')

@section('content')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group">
                        <label>Jenis Galeri <span class="req">*</span></label>
                        <select name="status" class="form-control" required>
                            <option value="" disabled selected>Pilih jenis galeri</option>
                            <option value="galeri_besar" @selected(old('status') === 'galeri_besar')>Slider</option>
                            <option value="galeri_kecil" @selected(old('status') === 'galeri_kecil')>Biasa</option>
                        </select>
                        @error('status')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-group full">
                        <label>Upload Foto <span class="req">*</span></label>
                        <label class="upload-box" for="fotoInput">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p><span>Klik untuk unggah</span> atau seret foto ke sini</p>
                            <p class="js-file-name form-hint"></p>
                            <input type="file" id="fotoInput" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" class="js-image-input" data-preview="#previewFoto" required>
                        </label>
                        <p class="form-hint">JPG, PNG, WebP, atau GIF; maksimal 5 MB.</p>
                        @error('foto')<small class="field-error">{{ $message }}</small>@enderror
                        <div class="image-preview" id="previewFoto">
                            <img src="" alt="Preview Foto">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
