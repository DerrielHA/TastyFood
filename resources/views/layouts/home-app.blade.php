<!DOCTYPE html>

<html lang="en">



<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $websiteSetting->judul_website ?? 'Tasty Food' }}</title>

    <link rel="icon" href="{{ asset('assets/logoweb.png') }}" type="image/png" style="width: 50px; height: 50px;">

    <link

        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <link

        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=20261216">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">



    {{-- aos animations --}}

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">



</head>

<body>



    @include('includes.navbar-home')

    <script>
        window.addEventListener("scroll", function() {



            const header = document.getElementById("headerSticky");



            if (window.scrollY > 150) {

                header.classList.add("show");

            } else {

                header.classList.remove("show");

            }



        });
    </script>



    @yield('content')









    @include('includes.footer')

    @include('includes.back-to-top')



    <script>
        const swiper = new Swiper(".mySwiper", {

            loop: true,



            navigation: {

                nextEl: ".swiper-button-next",

                prevEl: ".swiper-button-prev",

            },



            grabCursor: true,



            autoplay: {

                delay: 3000,

                disableOnInteraction: true,

            },

        });
    </script>



    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>



    <script>
        AOS.init({

            once: true,

            duration: 1000,

        });
    </script>



</body>



</html>
