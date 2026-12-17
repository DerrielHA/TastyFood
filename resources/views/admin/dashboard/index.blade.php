@extends('layouts.admin-app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas admin Tasty Food')
@section('content')
    <section class="welcome-card">
        <div class="welcome-copy">
            <span class="welcome-kicker"><i class="fa-solid fa-seedling" aria-hidden="true"></i> TASTY FOOD CONTENT STUDIO</span>
            <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
            <p>Kelola cerita kuliner, galeri, dan pesan pelanggan dari satu tempat.</p>
            <div class="welcome-actions">
                <a href="{{ route('admin.berita.create') }}" class="btn btn-light"><i class="fa-solid fa-plus"></i> Tulis Berita</a>
                <a href="{{ route('admin.galeri.create') }}" class="btn btn-ghost-light"><i class="fa-solid fa-image"></i> Tambah Foto</a>
            </div>
        </div>
        <div class="welcome-art" aria-hidden="true"><span></span><span></span><i class="fa-solid fa-leaf"></i></div>
    </section>

    <section class="stat-grid" aria-label="Ringkasan data">
        <a class="stat-card stat-news" href="{{ route('admin.berita.index') }}">
            <div class="stat-icon"><i class="fa-solid fa-newspaper" aria-hidden="true"></i></div>
            <div class="stat-info"><span class="stat-label">Total Berita</span><strong class="stat-value">{{ $totalBerita }}</strong></div>
            <i class="fa-solid fa-arrow-up-right-from-square stat-arrow" aria-hidden="true"></i>
        </a>
        <a class="stat-card stat-gallery" href="{{ route('admin.galeri.index') }}">
            <div class="stat-icon"><i class="fa-solid fa-images" aria-hidden="true"></i></div>
            <div class="stat-info"><span class="stat-label">Foto Galeri</span><strong class="stat-value">{{ $totalGaleri }}</strong></div>
            <i class="fa-solid fa-arrow-up-right-from-square stat-arrow" aria-hidden="true"></i>
        </a>
        <a class="stat-card stat-messages" href="{{ route('admin.pesan.index') }}">
            <div class="stat-icon"><i class="fa-solid fa-envelope" aria-hidden="true"></i></div>
            <div class="stat-info"><span class="stat-label">Pesan Masuk</span><strong class="stat-value">{{ $totalPesan }}</strong></div>
            <i class="fa-solid fa-arrow-up-right-from-square stat-arrow" aria-hidden="true"></i>
        </a>
        <a class="stat-card stat-users" href="{{ route('admin.users.index') }}">
            <div class="stat-icon"><i class="fa-solid fa-users" aria-hidden="true"></i></div>
            <div class="stat-info"><span class="stat-label">Akun User</span><strong class="stat-value">{{ $totalUser }}</strong></div>
            <i class="fa-solid fa-arrow-up-right-from-square stat-arrow" aria-hidden="true"></i>
        </a>
    </section>

    <div class="dashboard-recent">
        <section class="card recent-card">
            <div class="card-header"><div><span class="section-eyebrow">INBOX</span><h3>Pesan terbaru</h3></div><a class="section-link" href="{{ route('admin.pesan.index') }}">Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <div class="card-body">
                @forelse($recentMessages as $item)
                    <a class="recent-row" href="{{ route('admin.pesan.show', $item) }}"><span class="recent-avatar">{{ mb_strtoupper(mb_substr($item->nama, 0, 1)) }}</span><span class="recent-text"><strong>{{ $item->nama }}</strong><small>{{ $item->subject }}</small></span><time>{{ $item->created_at->format('d M') }}</time></a>
                @empty
                    <div class="recent-empty"><i class="fa-regular fa-envelope-open"></i><p>Belum ada pesan masuk.</p></div>
                @endforelse
            </div>
        </section>
        <section class="card recent-card">
            <div class="card-header"><div><span class="section-eyebrow">PUBLIKASI</span><h3>Berita terbaru</h3></div><a class="section-link" href="{{ route('admin.berita.index') }}">Lihat semua <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
            <div class="card-body">
                @forelse($recentNews as $item)
                    <a class="recent-row" href="{{ route('admin.berita.edit', $item) }}"><span class="recent-news-icon"><i class="fa-regular fa-newspaper"></i></span><span class="recent-text"><strong>{{ $item->judul }}</strong><small>{{ $loop->first ? 'Berita utama' : 'Berita lainnya' }}</small></span><time>{{ $item->created_at->format('d M') }}</time></a>
                @empty
                    <div class="recent-empty"><i class="fa-regular fa-newspaper"></i><p>Belum ada berita.</p></div>
                @endforelse
            </div>
        </section>
    </div>

    <div class="dashboard-links">
        <span><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ $totalTentang }} bagian Tentang tersedia</span>
        <a href="{{ route('admin.tentang.index') }}">Kelola Tentang <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a>
    </div>
@endsection
