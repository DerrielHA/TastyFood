@extends('layouts.admin-app')

@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')
@section('page-subtitle', 'Pesan yang dikirim pelanggan melalui form website')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>Daftar Pesan Masuk</h3>
        </div>

        <div class="js-datatable" data-page-size="10">

            <div class="table-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="js-table-search" placeholder="Cari nama / subjek...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Tanggal</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pesan as $i => $item)
                            <tr data-row>
                                <td>{{ $i + 1 }}</td>
                                <td class="cell-title">{{ $item->nama }}</td>
                                <td class="cell-muted">{{ $item->email }}</td>
                                <td class="cell-muted">{{ $item->subject }}</td>
                                <td class="cell-muted">{{ $item->created_at->format('d M Y') }}</td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ route('admin.pesan.show', $item->id) }}" class="btn-icon btn-view" title="Lihat">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn-icon btn-delete js-delete-btn"
                                            data-action="{{ route('admin.pesan.destroy', $item->id) }}"
                                            data-name="pesan dari {{ $item->nama }}" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6"><div class="empty-state"><i class="fa-regular fa-folder-open"></i><p>Belum ada pesan masuk.</p></div></td>
                            </tr>
                        @endforelse
                        <tr class="js-empty-row" style="display:none;">
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>Belum ada pesan yang cocok ditemukan.</p>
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
