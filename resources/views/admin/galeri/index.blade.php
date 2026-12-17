@extends('layouts.admin-app')

@section('title', 'Galeri')
@section('page-title', 'Galeri')
@section('page-subtitle', 'Kelola foto galeri restoran Tasty Food')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>Daftar Foto Galeri</h3>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Foto
            </a>
        </div>

        <div class="js-datatable" data-page-size="10">

            <div class="table-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="js-table-search" placeholder="Cari foto galeri...">
                </div>

                <div class="filter-box">
                    <i class="fa-solid fa-filter"></i>
                    <select class="js-table-filter" aria-label="Filter jenis galeri">
                        <option value="">Semua foto ({{ $galeri->count() }})</option>
                        <option value="galeri_besar">Slider ({{ $galeri->where('status', 'galeri_besar')->count() }})</option>
                        <option value="galeri_kecil">Biasa ({{ $galeri->where('status', 'galeri_kecil')->count() }})</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th style="width:90px;">Foto</th>
                            <th>Jenis Galeri</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($galeri as $i => $item)
                            <tr data-row data-filter="{{ $item->status }}">
                                <td>{{ $i + 1 }}</td>
                                <td><button type="button" class="js-lightbox" data-src="{{ asset('storage/' . $item->foto) }}" data-alt="Foto galeri {{ $item->status === 'galeri_besar' ? 'slider' : 'biasa' }}" aria-label="Perbesar foto galeri"><img src="{{ asset('storage/' . $item->foto) }}" class="table-thumb" alt="Foto galeri" loading="lazy"></button></td>
                                <td class="cell-title"><span class="badge {{ $item->status === 'galeri_besar' ? 'badge-success' : '' }}">{{ $item->status === 'galeri_besar' ? 'Slider' : 'Biasa' }}</span></td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.galeri.edit', $item) }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit foto galeri">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn-icon btn-delete js-delete-btn"
                                            data-action="{{ route('admin.galeri.destroy', $item) }}"
                                            data-name="Foto galeri" title="Hapus" aria-label="Hapus foto galeri">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <p>Belum ada foto galeri.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr class="js-empty-row" style="display:none;">
                            <td colspan="4">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Belum ada foto pada jenis galeri ini.</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="entries-select">
                    <span>Tampilkan</span>
                    <select class="js-page-size">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                    <span class="js-table-count">data</span>
                </div>
                <div class="js-table-pagination pagination"></div>
            </div>

        </div>
    </div>

@endsection
