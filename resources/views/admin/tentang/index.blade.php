@extends('layouts.admin-app')

@section('title', 'Tentang')
@section('page-title', 'TENTANG')
@section('page-subtitle', 'Kelola informasi halaman Tentang Tasty Food')

@section('content')
    <form method="POST" action="{{ route('admin.tentang.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @php
            $sections = [
                'profil' => ['heading' => 'Profil Perusahaan', 'images' => 2],
                'visi' => ['heading' => 'Visi Kami', 'images' => 2],
                'misi' => ['heading' => 'Misi Kami', 'images' => 1],
            ];
        @endphp

        @foreach ($sections as $section => $config)
            <div class="card" style="margin-bottom:24px;">
                <div class="card-header">
                    <h3>{{ $config['heading'] }}</h3>
                </div>
                <div class="card-body">
                    <div class="form-grid">
                        @for ($imageNumber = 1; $imageNumber <= $config['images']; $imageNumber++)
                            @php
                                $imageField = 'gambar'.$imageNumber;
                                $previewId = 'preview'.ucfirst($section).$imageNumber;
                                $currentImage = $tentang[$section]->{$imageField};
                            @endphp
                            <div class="form-group">
                                <label>Gambar {{ $config['images'] > 1 ? ($imageNumber === 1 ? 'Pertama' : 'Kedua') : '' }}</label>

                                @if ($currentImage)
                                    <p class="form-hint">Gambar saat ini</p>
                                    <div class="image-preview active" id="{{ $previewId }}">
                                        <img src="{{ asset('storage/'.$currentImage) }}" alt="Gambar {{ $config['heading'] }}">
                                    </div>
                                @else
                                    <div class="image-preview" id="{{ $previewId }}">
                                        <img src="" alt="Preview gambar {{ $config['heading'] }}">
                                    </div>
                                @endif

                                <label class="upload-box" for="{{ $section.$imageField }}" style="margin-top:16px;">
                                    <i class="fa-solid fa-cloud-arrow-up"></i>
                                    <p><span>Klik untuk unggah</span> gambar {{ $currentImage ? 'baru (opsional)' : '(wajib)' }}</p>
                                    <p class="js-file-name form-hint"></p>
                                    <input
                                        type="file"
                                        id="{{ $section.$imageField }}"
                                        name="{{ $section }}[{{ $imageField }}]"
                                        accept="image/jpeg,image/png,image/webp,image/gif"
                                        class="js-image-input"
                                        data-preview="#{{ $previewId }}"
                                    >
                                </label>
                                <p class="form-hint">JPG, PNG, WebP, atau GIF; maksimal 5 MB. {{ $currentImage ? 'Kosongkan untuk tetap memakai gambar saat ini.' : 'Gambar wajib diunggah.' }}</p>
                                @error($section.'.'.$imageField)
                                    <small class="field-error">{{ $message }}</small>
                                @enderror
                            </div>
                        @endfor

                        <div class="form-group full">
                            <label>Deskripsi <span class="req">*</span></label>
                            <textarea name="{{ $section }}[deskripsi]" class="form-control" required>{{ old($section.'.deskripsi', $tentang[$section]->deskripsi) }}</textarea>
                            @error($section.'.deskripsi')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    @if ($loop->last)
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    </form>
@endsection
