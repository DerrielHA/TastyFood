@extends('layouts.admin-app')

@section('title', 'Edit Foto Galeri')
@section('page-title', 'Edit Foto Galeri')
@section('page-subtitle', 'Perbarui judul atau foto galeri')

@section('content')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.galeri.update', $galeri->id ?? 1) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group">
                        <label>Jenis Galeri</label>
                        <select name="status" class="form-control">
                            <option value="" disabled>Pilih jenis galeri</option>
                            <option value="galeri_besar" @selected(old('status', $galeri->status) === 'galeri_besar')>Slider</option>
                            <option value="galeri_kecil" @selected(old('status', $galeri->status) === 'galeri_kecil')>Biasa</option>
                        </select>
                        @error('status')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-group full">
                        <label>Upload Foto</label>
                        <label class="upload-box" for="fotoInput">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p><span>Klik untuk unggah</span> foto baru (opsional)</p>
                            <p class="js-file-name form-hint"></p>
                            <input type="file" id="fotoInput" name="foto" accept="image/jpeg,image/png,image/webp,image/gif" class="js-image-input" data-preview="#previewFoto" {{ $galeri->foto ? '' : 'required' }}>
                        </label>
                        @error('foto')<small class="field-error">{{ $message }}</small>@enderror
                        <div class="image-preview active" id="previewFoto">
                            <img src="{{ asset('storage/' . $galeri->foto) }}" alt="Preview Foto">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
