@extends('layouts.app')
@section('pageTitle', 'DETAIL BERITA')
@section('heroScroll', 'detail-berita')

@section('content')

<a href="{{ route('berita') }}" class="btn-kembali">
    ← Kembali
</a>
    <article class="detail-berita">
        @if ($berita->thumbnail)
            <img src="{{ asset('storage/' . $berita->thumbnail) }}" alt="{{ $berita->judul }}">
        @endif

        <h1>{{ $berita->judul }}</h1>
        <p>{!! nl2br(e($berita->isi)) !!}</p>    </article>
@endsection
