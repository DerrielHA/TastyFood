@extends('layouts.admin-app')

@section('title', 'Berita')
@section('page-title', 'Berita')
@section('page-subtitle', 'Kelola berita dan promo terbaru Tasty Food')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>Daftar Berita</h3>
            <a href="{{ route('admin.berita.create') }}" class="btn btn-primary">
                <i class="fa-solid fa-plus"></i> Tambah Berita
            </a>
        </div>

        <div class="js-datatable" data-page-size="10">

            <div class="table-toolbar">     
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="js-table-search" placeholder="Cari judul berita...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th style="width:90px;">Thumbnail</th>
                            <th>Judul</th>
                            <th>Jenis Berita</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($berita as $i => $item)
                            <tr data-row>
                                <td>{{ $i + 1 }}</td>
                                <td>
                                    <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('assets/sate.png') }}" class="table-thumb" alt="Thumbnail" loading="lazy">
                                </td>
                                <td class="cell-title">{{ $item->judul }}</td>
                                <td>
                                    @if($loop->first)
                                        <span class="badge badge-success">Berita Utama</span>
                                    @else
                                        <span class="badge">Berita Lainnya</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.berita.edit', $item->id) }}" class="btn-icon btn-edit" title="Edit" aria-label="Edit {{ $item->judul }}">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>
                                        <button type="button" class="btn-icon btn-delete js-delete-btn"
                                            data-action="{{ route('admin.berita.destroy', $item->id) }}"
                                            data-name="{{ $item->judul }}" title="Hapus" aria-label="Hapus {{ $item->judul }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <p>Belum ada berita.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr class="js-empty-row" style="display:none;">
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Belum ada berita yang cocok ditemukan.</p>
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
