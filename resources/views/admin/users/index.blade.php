@extends('layouts.admin-app')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')
@section('page-subtitle', 'Lihat dan kelola semua akun yang terdaftar')

@section('content')

    <div class="card">
        <div class="card-header">
            <h3>Daftar User</h3>
            <span class="badge badge-muted"><i class="fa-solid fa-users"></i> {{ $users->count() }} user</span>
        </div>


        @if(session('error'))
            <div class="notice notice-error">{{ session('error') }}</div>
        @endif

        <div class="js-datatable" data-page-size="10">
            <div class="table-toolbar">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="js-table-search" placeholder="Cari nama atau email...">
                </div>
            </div>

            <div class="table-responsive">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th style="width:60px;">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Tanggal Daftar</th>
                            <th style="width:140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $i => $user)
                            <tr data-row>
                                <td>{{ $i + 1 }}</td>
                                <td class="cell-title">
                                    {{ $user->name }}
                                    @if(auth()->id() === $user->id)
                                        <span class="badge badge-success">Akun Anda</span>
                                    @endif
                                </td>
                                <td class="cell-muted">{{ $user->email }}</td>
                                <td class="cell-muted">{{ $user->created_at->format('d M Y, H:i') }}</td>
                                <td>
                                    <div class="action-group">
                                        <a href="{{ auth()->id() === $user->id ? route('admin.profile.edit') : route('admin.users.edit', $user) }}" class="btn-icon btn-edit" title="Edit">
                                            <i class="fa-solid fa-pen"></i>
                                        </a>

                                        @if(auth()->id() !== $user->id)
                                            <button type="button" class="btn-icon btn-delete js-delete-btn"
                                                data-action="{{ route('admin.users.destroy', $user) }}"
                                                data-name="{{ $user->name }}" title="Hapus">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <i class="fa-regular fa-folder-open"></i>
                                        <p>Belum ada user.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        <tr class="js-empty-row" style="display:none;">
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="fa-regular fa-folder-open"></i>
                                    <p>User yang dicari tidak ditemukan.</p>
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
