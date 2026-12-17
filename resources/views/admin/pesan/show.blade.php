@extends('layouts.admin-app')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')
@section('page-subtitle', 'Rincian pesan masuk dari pelanggan')

@section('content')

    <div class="card" style="max-width:760px;">
        <div class="card-body">
            <div class="detail-list">
                <div class="detail-row">
                    <span class="d-label">Nama</span>
                    <span class="d-value">{{ $pesan->nama }}</span>
                </div>
                <div class="detail-row">
                    <span class="d-label">Email</span>
                    <span class="d-value">{{ $pesan->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="d-label">Subject</span>
                    <span class="d-value">{{ $pesan->subject }}</span>
                </div>
                <div class="detail-row">
                    <span class="d-label">Tanggal</span>
                    <span class="d-value">{{ $pesan->created_at->format('d M Y H:i') }}</span>
                </div>
                <div class="detail-row">
                    <span class="d-label">Isi Pesan</span>
                    <span class="d-value">
                        {{ $pesan->isi }}
                    </span>
                </div>
            </div>

            <div class="form-actions">
                <button type="button" class="btn btn-primary js-delete-btn" style="background:var(--danger)"
                    data-action="{{ route('admin.pesan.destroy', $pesan->id) }}"
                    data-name="pesan dari {{ $pesan->nama }}">
                    <i class="fa-solid fa-trash"></i> Hapus
                </button>
                <a href="{{ route('admin.pesan.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
            </div>
        </div>
    </div>

@endsection
