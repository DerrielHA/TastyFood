@extends('layouts.app')
@section('pageTitle', 'BERITA KAMI')
@section('heroScroll', 'berita')

@section('content')

    <section class="content-berita" data-aos="fade-up">
        @if ($beritaBesar)
            <div class="tentang-berita">
                <h1>{{ $beritaBesar->judul }}</h1>
                <p class="berita-ringkas">{{ $beritaBesar->isi }}</p>
                <a class="btn-berita-ctn" href="{{ route('berita.detail', $beritaBesar->slug) }}">BACA SELENGKAPNYA</a>
            </div>
            <div class="produk-berita">
                <img src="{{ $beritaBesar->thumbnail ? asset('storage/' . $beritaBesar->thumbnail) : asset('assets/sate.png') }}"
                    alt="{{ $beritaBesar->judul }}">
            </div>
        @else
            <div class="tentang-berita">
                <h1>BELUM ADA BERITA UTAMA</h1>
                <p>Berita utama akan tampil di sini.</p>
            </div>
        @endif
    </section>

 <section class="container-berita-u">

    <div class="berita-wrapper">
        <h1>BERITA LAINYA</h1>
        <div class="berita" data-aos="fade-up">
            
            <div class="right">
                @forelse($beritaKecil as $item)
                    <div class="card">
                        <div class="card-image">
                            <img src="{{ $item->thumbnail ? asset('storage/' . $item->thumbnail) : asset('assets/sate.png') }}" alt="{{ $item->judul }}" loading="lazy">
                        </div>

                        <div class="card-content">
                            <h3>{{ $item->judul }}</h3>
                            <p class="berita-ringkas">{{ $item->isi }}</p>
                            <div class="card-footer">
                                <a href="{{ route('berita.detail', $item->slug) }}">Baca selengkapnya</a>
                                    <span class="dots">•••</span>
                                
                            </div>

                        </div>

                    </div>

                @empty

                    <p>Belum ada berita lainnya.</p>

                @endforelse

            </div>

        </div>

    </div>

</section>
@endsection
