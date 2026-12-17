@extends('layouts.app')
@section('pageTitle', 'TENTANG KAMI')
@section('heroScroll', 'tentang')
@section('content')

    <section class="content" >
        <div class="tentang" data-aos="fade-right">
            <h1>{{ $profil->judul ?? 'TASTY FOOD' }}</h1>
            <p class="paragraf1">{{ $profil->deskripsi ?? 'Informasi tentang Tasty Food akan tampil di sini.' }}</p>
        </div>
        <div class="produk" data-aos="fade-up">
            @if($profil && $profil->gambar1)
                <img src="{{ asset('storage/' . $profil->gambar1) }}" alt="Profil">
            @endif
            @if($profil && $profil->gambar2)
                <img src="{{ asset('storage/' . $profil->gambar2) }}" alt="Profil">
            @endif
        </div>
    </section>

    <section class="content2" data-aos="fade-up">
        <div class="tentang2" data-aos="fade-left">
            <h1>{{ $visi->judul ?? 'VISI' }}</h1>
            <p>{{ $visi->deskripsi ?? 'Visi Tasty Food akan tampil di sini.' }}</p>
        </div>
        <div class="produk2">
            @if($visi && $visi->gambar1)
                <img src="{{ asset('storage/' . $visi->gambar1) }}" alt="Visi">
            @endif
            @if($visi && $visi->gambar2)
                <img src="{{ asset('storage/' . $visi->gambar2) }}" alt="Visi">
            @endif
        </div>
    </section>

    <section class="content3" data-aos="fade-up">
        <div class="tentang3" data-aos="fade-right">
            <h1>{{ $misi->judul ?? 'MISI' }}</h1>
            <p>{{ $misi->deskripsi ?? 'Misi Tasty Food akan tampil di sini.' }}</p>
        </div>
        <div class="produk3">
            @if($misi && $misi->gambar1)
                <img src="{{ asset('storage/' . $misi->gambar1) }}" alt="Misi">
            @endif
        </div>
    </section>
@endsection
