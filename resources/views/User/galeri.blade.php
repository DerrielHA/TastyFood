@extends('layouts.app')

@section('pageTitle', 'GALERY KAMI')
@section('heroScroll', 'galeri')


@section('content')



    <div class="gallery-carousel">

        <div class="swiper mySwiper" data-aos="fade-up">



            <div class="swiper-wrapper">



                @foreach($galeriBesar as $item)

                    <div class="swiper-slide">

                        <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto galeri" loading="lazy">

                    </div>

                @endforeach



            </div>



            <div class="swiper-button-prev">

                <i class="fa-solid fa-chevron-left"></i>

            </div>



            <div class="swiper-button-next">

                <i class="fa-solid fa-chevron-right"></i>

            </div>





        </div>

    </div>

    <div class="galery2" data-aos="fade-up">

        @foreach($galeriKecil as $item)

            <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto galeri" loading="lazy">

        @endforeach

       

    </div>

@endsection

