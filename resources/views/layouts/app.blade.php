<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $websiteSetting->judul_website ?? 'Tasty Food - Informasi Kuliner Indonesia' }}</title>
    <meta name="description" content="Tasty Food merupakan website informasi kuliner Indonesia yang menyajikan berita, artikel, dan galeri seputar dunia kuliner.">

<meta name="keywords" content="Tasty Food, kuliner Indonesia, makanan Indonesia, berita kuliner, wisata kuliner, resep makanan">

    <link rel="icon" href="{{ asset('assets/logoweb.png') }}" type="image/png">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Montserrat:wght@100..900&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v=20261216">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">

    @hasSection('heroScroll')
    <style>
        /* Hero khusus halaman Tentang */
        .head-nav.hero-tentang-scroll {
            position: relative;
            height: 100vh;
            height: 100svh;
            isolation: isolate;
            overflow: hidden;
            overflow-anchor: none;

            transition: height 0.7s cubic-bezier(.22, 1, .36, 1);
        }

        /* Background terpisah agar navbar tidak ikut membesar */
        .head-nav.hero-tentang-scroll::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: -1;

            background-image: inherit;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            transform: scale(1);
            transition: transform 0.9s cubic-bezier(.22, 1, .36, 1);
        }

        .head-nav.hero-tentang-scroll.is-scrolled {
            height: 65vh;
            height: 65svh;
        }

        .head-nav.hero-tentang-scroll.is-scrolled::before {
            transform: scale(1.12);
        }

        .hero-tentang-scroll .Title {
            position: relative;
        }

        .hero-tentang-scroll .Title h2 {
            text-shadow: 0 4px 24px rgba(0, 0, 0, 0.35);
        }

        .tentang-scroll-hint {
            position: absolute;
            bottom: 28px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 2;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;

            width: calc(100% - 40px);
            margin: 0;

            color: #fff;
            font-size: 13px;
            text-align: center;
            text-shadow: 0 2px 8px rgba(0, 0, 0, .6);

            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .tentang-scroll-hint svg {
            width: 24px;
            height: 24px;
            animation: tentang-arrow 1.5s ease-in-out infinite;
        }

        .hero-tentang-scroll.is-scrolled .tentang-scroll-hint {
            opacity: 0;
        }

        @keyframes tentang-arrow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(7px);
            }
        }

        @media (max-width: 768px) {
            .hero-tentang-scroll .Title h2 {
                font-size: clamp(32px, 9vw, 48px);
            }

            .tentang-scroll-hint {
                bottom: 22px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .head-nav.hero-tentang-scroll,
            .head-nav.hero-tentang-scroll::before,
            .tentang-scroll-hint {
                transition: none;
            }

            .tentang-scroll-hint svg {
                animation: none;
            }

            .head-nav.hero-tentang-scroll.is-scrolled::before {
                transform: none;
            }
        }

        /* Pembungkus menjaga posisi konten tetap stabil */
        .tentang-hero-stage {
            position: relative;
            height: 100vh;
            height: 100svh;
            overflow-anchor: none;
        }

        /* Tinggi dan zoom sekarang dikendalikan langsung oleh scroll */
        .tentang-hero-stage>.head-nav.hero-tentang-scroll {
            position: relative;
            margin: 0;
            min-height: 0;
            max-height: none;
            transition: none;
        }

        .tentang-hero-stage>.head-nav.hero-tentang-scroll::before {
            transform: scale(var(--tentang-zoom, 1));
            transition: none;
        }

        .tentang-hero-stage .tentang-scroll-hint {
            transition: none;
        }

        @media (prefers-reduced-motion: reduce) {
            .tentang-hero-stage>.head-nav.hero-tentang-scroll::before {
                transform: none;
            }
        }

        /* Navbar sticky berdiri di atas seluruh konten */
        #headerSticky.tf-sticky-detached {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            margin: 0;
            z-index: 9999;

            background: #fff;
            overflow: visible;

            transform: translateY(-120%);
            visibility: hidden;
            pointer-events: none;

            transition:
                transform 0.3s ease,
                visibility 0.3s ease;
        }

        #headerSticky.tf-sticky-detached.show {
            transform: translateY(0);
            visibility: visible;
            pointer-events: auto;
        }

        /* Judul hero tepat di tengah */
        .head-nav.hero-tentang-scroll .Title {
            position: relative;
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0 24px;

            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .head-nav.hero-tentang-scroll .Title h2 {
            margin: 0;
            width: 100%;
            text-align: center;
        }

        .head-nav.hero-tentang-scroll .header {
            position: absolute;
            top: calc(0px - var(--tentang-offset, 0px));
            transition: none;
        }

        .head-nav.hero-tentang-scroll::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: linear-gradient(to bottom,
                    rgba(0, 0, 0, 0.4) 0%,
                    rgba(0, 0, 0, 0.4) 45%,
                    rgba(0, 0, 0, 0.65) 75%,
                    rgba(0, 0, 0, 0.95) 100%);
        }

        .head-nav.hero-tentang-scroll .Title {
            z-index: 1;
        }

        .tentang-hero-stage>.head-nav.hero-tentang-scroll::before {
            inset: 0;
            bottom: auto;

            /* Ukuran gambar tetap selama hero menyusut */
            height: var(--tentang-bg-height, 100%);

            transform:
                translateY(var(--tentang-bg-shift, 0px)) scale(var(--tentang-zoom, 1));

            transform-origin: center;
            transition: none;
            will-change: transform;
        }

        @media (prefers-reduced-motion: reduce) {
            .tentang-hero-stage>.head-nav.hero-tentang-scroll::before {
                transform: none;
                will-change: auto;
            }
        }

        .tentang-scroll-hint span,
        .tentang-scroll-hint svg {
            display: inline-block;
            animation: tentang-hint-bounce 1.5s ease-in-out infinite;
        }

        @keyframes tentang-hint-bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-6px);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .tentang-scroll-hint span,
            .tentang-scroll-hint svg {
                animation: none;
            }
        }
    </style>
    @endif
</head>

<body>
    @include('includes.navbar')
    @hasSection('heroScroll')
    <script>
        (() => {
            const hero = document.querySelector('.head-nav');

            if (!hero) return;

            hero.classList.add('hero-tentang-scroll');
            hero.classList.remove('is-scrolled');

            const stage = document.createElement('div');
            stage.className = 'tentang-hero-stage';

            hero.parentNode.insertBefore(stage, hero);
            stage.appendChild(hero);

            const hint = document.createElement('p');
            hint.className = 'tentang-scroll-hint';
            hint.setAttribute('aria-hidden', 'true');

            hint.innerHTML = `
                <span>Scroll ke bawah untuk mengenal Tasty Food </span>
                <svg viewBox="0 0 24 24" fill="none">
                    <path
                        d="M6 9l6 6 6-6"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            `;

            hero.appendChild(hint);

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            );

            let fullHeight = 0;
            let stageTop = 0;
            let currentOffset = 0;
            let frameId = null;
            let lastTime = 0;

            // Waktu perhalusan dalam milidetik.
            const smoothing = 85;

            function getTargetOffset() {
                return Math.min(
                    Math.max(window.scrollY - stageTop, 0),
                    fullHeight * 0.35
                );
            }

            function paintHero(offset) {
                const shrinkDistance = fullHeight * 0.35;
                const progress = shrinkDistance > 0 ?
                    offset / shrinkDistance :
                    0;

                hero.style.top = `${offset}px`;
                hero.style.height = `${fullHeight - offset}px`;

                // Navbar transparan tetap mengikuti scroll halaman.
                hero.style.setProperty(
                    '--tentang-offset',
                    `${offset}px`
                );

                // Crop gambar tetap berada di tengah.
                hero.style.setProperty(
                    '--tentang-bg-shift',
                    `${-offset * 0.5}px`
                );

                hero.style.setProperty('--tentang-zoom', (1.6 - progress * 0.6).toFixed(5));

                hint.style.opacity = String(
                    Math.max(0, 1 - progress * 3)
                );
            }

            function animateHero(time) {
                const targetOffset = getTargetOffset();

                const deltaTime = lastTime ?
                    Math.min(time - lastTime, 64) :
                    16;

                lastTime = time;

                // Perhalusan tetap konsisten pada refresh rate berbeda.
                const blend = reducedMotion.matches ?
                    1 :
                    1 - Math.exp(-deltaTime / smoothing);

                currentOffset +=
                    (targetOffset - currentOffset) * blend;

                if (Math.abs(targetOffset - currentOffset) < 0.1) {
                    currentOffset = targetOffset;
                    paintHero(currentOffset);

                    frameId = null;
                    lastTime = 0;
                    return;
                }

                paintHero(currentOffset);
                frameId = requestAnimationFrame(animateHero);
            }

            function requestUpdate() {
                if (frameId !== null) return;

                lastTime = 0;
                frameId = requestAnimationFrame(animateHero);
            }

            function measureHero() {
                if (frameId !== null) {
                    cancelAnimationFrame(frameId);
                    frameId = null;
                }

                fullHeight = stage.clientHeight;

                stageTop =
                    stage.getBoundingClientRect().top + window.scrollY;

                hero.style.setProperty(
                    '--tentang-bg-height',
                    `${fullHeight}px`
                );

                currentOffset = getTargetOffset();
                lastTime = 0;

                paintHero(currentOffset);

                if (window.AOS) {
                    window.AOS.refresh();
                }
            }

            window.addEventListener('scroll', requestUpdate, {
                passive: true
            });

            window.addEventListener('resize', measureHero);
            window.addEventListener('pageshow', measureHero);
            window.addEventListener('load', measureHero);

            measureHero();
        })();
    </script>
    @endif

    @yield('content')

    @include('includes.footer')
    @include('includes.back-to-top')

    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Navbar sticky.
        (() => {
            const header = document.getElementById('headerSticky');

            if (!header) return;

            function updateHeader() {
                header.classList.toggle('show', window.scrollY > 180);
            }

            window.addEventListener('scroll', updateHeader, {
                passive: true
            });

            updateHeader();
        })();

        // Slider galeri.
        if (window.Swiper && document.querySelector('.mySwiper')) {
            const swiper = new Swiper('.mySwiper', {
                loop: true,

                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },

                grabCursor: true,

                autoplay: {
                    delay: 3000,
                    disableOnInteraction: true,
                },
            });
        }

        // Animasi konten.
        if (window.AOS) {
            AOS.init({
                once: true,
                duration: 1000,
            });
        }
    </script>

    <script>
        (() => {
            const header = document.getElementById('headerSticky');

            if (!header) return;

            // Pindahkan navbar yang sudah ada, tanpa membuat duplikat.
            document.body.prepend(header);
            header.classList.add('tf-sticky-detached');

            header.classList.toggle('show', window.scrollY > 150);
        })();
    </script>

    <script>
        (() => {
            const stage = document.querySelector('.tentang-hero-stage');
            if (!stage) return;

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            );

            let lastY = Math.max(0, window.scrollY);
            let timer;
            let ready = true;

            window.addEventListener('scroll', () => {
                const currentY = Math.max(0, window.scrollY);
                const scrollingUp = currentY < lastY;
                const triggerDistance = stage.clientHeight * 0.55;

                // Aktif lagi setelah pengguna scroll turun.
                if (currentY > lastY) ready = true;

                lastY = currentY;
                clearTimeout(timer);

                if (
                    !ready ||
                    !scrollingUp ||
                    currentY <= 0 ||
                    currentY > triggerDistance
                ) return;

                // Tunggu gerakan scroll mereda agar tarikannya halus.
                timer = setTimeout(() => {
                    ready = false;

                    window.scrollTo({
                        top: 0,
                        behavior: reducedMotion.matches ? 'instant' : 'smooth'
                    });
                }, 120);
            }, {
                passive: true
            });
        })();
    </script>

    <script>
        (() => {
            const stage = document.querySelector('.tentang-hero-stage');
            if (!stage) return;

            const root = document.documentElement;
            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            );

            let lastY = Math.max(0, window.scrollY);
            let scrollingUp = false;
            let touching = false;
            let frame = null;
            let timer = null;
            let originalBehavior = '';

            function nearTop() {
                const y = Math.max(0, window.scrollY);
                return scrollingUp && y > 2 &&
                    y <= stage.clientHeight * 0.35;
            }

            function cancelSnap() {
                clearTimeout(timer);
                timer = null;

                if (frame !== null) {
                    cancelAnimationFrame(frame);
                    frame = null;
                    root.style.scrollBehavior = originalBehavior;
                }

                lastY = Math.max(0, window.scrollY);
            }

            function snapToTop() {
                if (touching || frame !== null || !nearTop()) return;

                const startY = Math.max(0, window.scrollY);
                const duration = reducedMotion.matches ? 0 : 650;
                let startTime = null;

                scrollingUp = false;
                originalBehavior = root.style.scrollBehavior;
                root.style.scrollBehavior = 'auto';

                function animate(time) {
                    if (startTime === null) startTime = time;

                    const progress = duration === 0 ? 1 :
                        Math.min((time - startTime) / duration, 1);

                    const ease = 1 - Math.pow(1 - progress, 3);

                    window.scrollTo({
                        top: startY * (1 - ease),
                        behavior: 'instant'
                    });

                    if (progress < 1) {
                        frame = requestAnimationFrame(animate);
                    } else {
                        frame = null;
                        lastY = Math.max(0, window.scrollY);
                        root.style.scrollBehavior = originalBehavior;
                    }
                }

                frame = requestAnimationFrame(animate);
            }

            function scheduleSnap() {
                if (timer !== null || touching || !nearTop()) return;

                timer = setTimeout(() => {
                    timer = null;
                    snapToTop();
                }, 80);
            }

            window.addEventListener('scroll', () => {
                if (frame !== null) return;

                const y = Math.max(0, window.scrollY);

                if (Math.abs(y - lastY) > 0.5) {
                    scrollingUp = y < lastY;
                }

                lastY = y;

                if (!nearTop()) {
                    clearTimeout(timer);
                    timer = null;
                    return;
                }

                scheduleSnap();
            }, {
                passive: true
            });

            window.addEventListener('touchstart', () => {
                cancelSnap();
                touching = true;
                scrollingUp = false;
            }, {
                passive: true
            });

            window.addEventListener('touchend', () => {
                touching = false;
                scheduleSnap();
            }, {
                passive: true
            });

            window.addEventListener('touchcancel', () => {
                touching = false;
                scrollingUp = false;
                cancelSnap();
            }, {
                passive: true
            });

            window.addEventListener('wheel', cancelSnap, {
                passive: true
            });

            window.addEventListener('keydown', event => {
                if (['ArrowUp', 'ArrowDown', 'PageUp', 'PageDown',
                        'Home', 'End', ' '
                    ].includes(event.key)) {
                    cancelSnap();
                }
            });
        })();
    </script>
</body>

</html>
