@extends('layouts.admin-app')

@section('title', 'Setting Website')
@section('page-title', 'SETTING WEBSITE')
@section('page-subtitle', 'Atur identitas website, susunan navbar, dan isi footer')

@section('content')
    <form method="POST" action="{{ route('admin.setting-website.update') }}">
        @csrf
        @method('PUT')

        <div class="card" style="margin-bottom:24px;">
            <div class="card-header"><h3>Identitas Website</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label>Judul Website <span class="req">*</span></label>
                    <input type="text" name="judul_website" class="form-control" value="{{ old('judul_website', $setting->judul_website) }}" required>
                    <p class="form-hint">Ditampilkan sebagai nama website di navbar dan judul tab browser.</p>
                    @error('judul_website') <small>{{ $message }}</small> @enderror
                </div>
            </div>
        </div>

        <div class="card" style="margin-bottom:24px;">
            <div class="card-header">
                <h3>Menu Navbar</h3>
                <button type="button" class="btn btn-primary" id="tambahMenu"><i class="fa-solid fa-plus"></i> Tambah Menu</button>
            </div>
            <div class="card-body">
                <p class="form-hint" style="margin-bottom:18px;">Urutan baris menjadi urutan menu pada navbar dan Useful Links di footer.</p>
                <div id="daftarMenu">
                    @foreach (old('navbar', $navbarItems->map(fn ($item) => ['nama' => $item->nama, 'url' => $item->url])->all()) as $index => $item)
                        <div class="form-grid menu-row" style="align-items:end; margin-bottom:15px;">
                            <div class="form-group">
                                <label>Nama Menu</label>
                                <input type="text" name="navbar[{{ $index }}][nama]" class="form-control input-nama" value="{{ $item['nama'] }}" placeholder="Contoh: MENU" required>
                            </div>
                            <div class="form-group">
                                <label>Link Menu</label>
                                <input type="text" name="navbar[{{ $index }}][url]" class="form-control input-url" value="{{ $item['url'] }}" placeholder="Contoh: /menu" required>
                            </div>
                            <div class="form-group" style="flex-direction:row; gap:8px;">
                                <button type="button" class="btn btn-outline pindah-atas" title="Pindah ke atas"><i class="fa-solid fa-arrow-up"></i></button>
                                <button type="button" class="btn btn-outline pindah-bawah" title="Pindah ke bawah"><i class="fa-solid fa-arrow-down"></i></button>
                                <button type="button" class="btn btn-outline hapus-menu" title="Hapus menu"><i class="fa-solid fa-trash"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('navbar') <small>{{ $message }}</small> @enderror
                @error('navbar.*.nama') <small>{{ $message }}</small> @enderror
                @error('navbar.*.url') <small>{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="card">
            <div class="card-header"><h3>Footer</h3></div>
            <div class="card-body">
                <div class="form-grid">
                    <div class="form-group full">
                        <label>Judul Footer <span class="req">*</span></label>
                        <input type="text" name="judul_footer" class="form-control" value="{{ old('judul_footer', $setting->judul_footer) }}" required>
                        @error('judul_footer') <small>{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group full">
                        <label>Deskripsi Footer</label>
                        <textarea name="deskripsi_footer" class="form-control" style="min-height:120px;">{{ old('deskripsi_footer', $setting->deskripsi_footer) }}</textarea>
                        @error('deskripsi_footer') <small>{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group full">
                        <label>Copyright <span class="req">*</span></label>
                        <input type="text" name="copyright" class="form-control" value="{{ old('copyright', $setting->copyright) }}" required>
                        @error('copyright') <small>{{ $message }}</small> @enderror
                    </div>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan Setting</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('page-js')
<script>
    const daftarMenu = document.getElementById('daftarMenu');

    function perbaruiIndex() {
        daftarMenu.querySelectorAll('.menu-row').forEach(function (row, index) {
            row.querySelector('.input-nama').name = `navbar[${index}][nama]`;
            row.querySelector('.input-url').name = `navbar[${index}][url]`;
        });
    }

    document.getElementById('tambahMenu').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'form-grid menu-row';
        row.style.cssText = 'align-items:end; margin-bottom:15px;';
        row.innerHTML = `
            <div class="form-group"><label>Nama Menu</label><input type="text" class="form-control input-nama" placeholder="Contoh: MENU BARU" required></div>
            <div class="form-group"><label>Link Menu</label><input type="text" class="form-control input-url" placeholder="Contoh: /menu-baru" required></div>
            <div class="form-group" style="flex-direction:row; gap:8px;">
                <button type="button" class="btn btn-outline pindah-atas" title="Pindah ke atas"><i class="fa-solid fa-arrow-up"></i></button>
                <button type="button" class="btn btn-outline pindah-bawah" title="Pindah ke bawah"><i class="fa-solid fa-arrow-down"></i></button>
                <button type="button" class="btn btn-outline hapus-menu" title="Hapus menu"><i class="fa-solid fa-trash"></i></button>
            </div>`;
        daftarMenu.appendChild(row);
        perbaruiIndex();
    });

    daftarMenu.addEventListener('click', function (event) {
        const row = event.target.closest('.menu-row');
        if (!row) return;
        if (event.target.closest('.hapus-menu')) row.remove();
        if (event.target.closest('.pindah-atas') && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
        if (event.target.closest('.pindah-bawah') && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
        perbaruiIndex();
    });
</script>
@endsection
