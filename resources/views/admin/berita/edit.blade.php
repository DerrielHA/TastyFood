@extends('layouts.admin-app')

@section('title', 'Edit Berita')
@section('page-title', 'Edit Berita')
@section('page-subtitle', 'Perbarui isi berita yang sudah dipublikasikan')

@section('content')

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.berita.update', $berita->id ?? 1) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul <span class="req">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" maxlength="255" required>
                        @error('judul')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <p class="form-hint">Urutan berita ditentukan otomatis dari tanggal publikasi.</p>

                    <div class="form-group full">
                        <label>Isi Berita <span class="req">*</span></label>
                        <textarea name="isi" class="form-control" style="min-height:200px;" required>{{ old('isi', $berita->isi) }}</textarea>
                        @error('isi')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-group full">
                        <label>Upload Thumbnail</label>
                        <label class="upload-box" for="thumbnailInput">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p><span>Klik untuk unggah</span> thumbnail baru (opsional)</p>
                            <p class="js-file-name form-hint"></p>
                            <input type="file" id="thumbnailInput" name="thumbnail" accept="image/*" class="js-image-input" data-preview="#previewThumbnail">
                        </label>
                        @error('thumbnail')<small class="field-error">{{ $message }}</small>@enderror
                        <div class="image-preview active" id="previewThumbnail">
                            <img src="{{ $berita->thumbnail ? asset('storage/' . $berita->thumbnail) : asset('assets/sate.png') }}" alt="Preview Thumbnail">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
