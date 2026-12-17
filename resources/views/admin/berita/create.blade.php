@extends('layouts.admin-app')

@section('title', 'Tambah Berita')
@section('page-title', 'Tambah Berita')
@section('page-subtitle', 'Publikasikan berita atau promo terbaru')

@section('content')

    <div class="card">
        <div class="card-body">
            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul <span class="req">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" maxlength="255" placeholder="Masukkan judul berita" required>
                        @error('judul')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <p class="form-hint">Berita terbaru otomatis tampil sebagai berita utama.</p>

                    <div class="form-group full">
                        <label>Isi Berita <span class="req">*</span></label>
                        <textarea name="isi" class="form-control" style="min-height:200px;" placeholder="Tuliskan isi berita di sini..." required>{{ old('isi') }}</textarea>
                        @error('isi')<small class="field-error">{{ $message }}</small>@enderror
                    </div>

                    <div class="form-group full">
                        <label>Upload Thumbnail <span class="req">*</span></label>
                        <label class="upload-box" for="thumbnailInput">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <p><span>Klik untuk unggah</span> atau seret gambar ke sini</p>
                            <p class="js-file-name form-hint"></p>
                            <input type="file" id="thumbnailInput" name="thumbnail" accept="image/jpeg,image/png,image/webp,image/gif" class="js-image-input" data-preview="#previewThumbnail" required>
                        </label>
                        @error('thumbnail')<small class="field-error">{{ $message }}</small>@enderror
                        <div class="image-preview" id="previewThumbnail">
                            <img src="" alt="Preview Thumbnail">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                    <a href="{{ route('admin.berita.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </form>
        </div>
    </div>

@endsection
