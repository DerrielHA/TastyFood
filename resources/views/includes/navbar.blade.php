<section class="head-nav">
    <header class="header tf-nav">
        <div class="header-page">
            <div class="logo">
                <a href="{{ url('/home') }}">
                    {{ $websiteSetting->judul_website ?? 'TASTY FOOD' }}
                </a>
            </div>

            <button
                class="menu-toggle tf-toggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="tfMenuMain"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav
                class="nav-link"
                id="tfMenuMain"
                aria-label="Navigasi utama"
            >
                @foreach ($navbarItems as $menu)
                    <a href="{{ url($menu->url) }}">
                        {{ $menu->nama }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <header class="header-sticky tf-nav" id="headerSticky">
        <div class="header-page">
            <div class="logo">
                <a href="{{ url('/home') }}">
                    {{ $websiteSetting->judul_website ?? 'TASTY FOOD' }}
                </a>
            </div>

            <button
                class="menu-toggle tf-toggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="tfMenuSticky"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav
                class="nav-link"
                id="tfMenuSticky"
                aria-label="Navigasi saat scroll"
            >
                @foreach ($navbarItems as $menu)
                    <a href="{{ url($menu->url) }}">
                        {{ $menu->nama }}
                    </a>
                @endforeach
            </nav>
        </div>
    </header>

    <section class="Title" data-aos="fade-up">
        @hasSection('pageTitle')
            <h2>@yield('pageTitle')</h2>
        @endif
    </section>
</section>

<style>
    @media (max-width: 768px) {
        .tf-nav .header-page {
            position: relative;
            gap: 12px;
        }

        .tf-nav .logo {
            flex: 1;
            min-width: 0;
        }

        .tf-nav .logo a {
            display: inline-block;
            font-size: clamp(18px, 5vw, 24px);
            line-height: 1.2;
        }

        /* Tombol hamburger */
        .tf-nav .tf-toggle {
            position: relative;
            display: block;
            flex: 0 0 44px;
            width: 44px;
            height: 44px;
            padding: 0;

            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 12px;

            background: rgba(255, 255, 255, .1);
            color: #fff;
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;

            transition:
                background-color .2s ease,
                transform .2s ease;
        }

        .tf-nav.header-sticky .tf-toggle {
            color: #111;
            background: #f3f3f3;
            border-color: #e5e5e5;
        }

        .tf-nav .tf-toggle:active {
            transform: scale(.93);
        }

        .tf-nav .tf-toggle:focus-visible {
            outline: 2px solid currentColor;
            outline-offset: 3px;
        }

        .tf-nav .tf-toggle span {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 2px;
            margin-top: -1px;
            margin-left: -10px;

            border-radius: 2px;
            background: currentColor;
            pointer-events: none;

            transition:
                transform .3s cubic-bezier(.22, 1, .36, 1),
                opacity .2s ease;
        }

        .tf-nav .tf-toggle span:nth-child(1) {
            transform: translateY(-6px);
        }

        .tf-nav .tf-toggle span:nth-child(2) {
            transform: scaleX(1);
        }

        .tf-nav .tf-toggle span:nth-child(3) {
            transform: translateY(6px);
        }

        /* Hamburger berubah menjadi X */
        .tf-nav .tf-toggle[aria-expanded="true"] span:nth-child(1) {
            transform: rotate(45deg);
        }

        .tf-nav .tf-toggle[aria-expanded="true"] span:nth-child(2) {
            opacity: 0;
            transform: scaleX(0);
        }

        .tf-nav .tf-toggle[aria-expanded="true"] span:nth-child(3) {
            transform: rotate(-45deg);
        }

        /* Panel menu */
        .tf-nav .nav-link {
            display: flex;
            position: absolute;
            top: calc(100% + 8px);
            left: 12px;
            right: 12px;
            z-index: 10;

            width: auto;
            margin: 0;
            padding: 8px;
            gap: 2px;
            flex-direction: column;

            max-height: 60vh;
            max-height: 60svh;
            overflow-y: auto;
            overscroll-behavior: contain;

            background: #fff;
            border: 1px solid rgba(0, 0, 0, .06);
            border-radius: 16px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, .18);

            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-8px) scale(.98);
            transform-origin: top right;

            transition:
                opacity .22s ease,
                transform .3s cubic-bezier(.22, 1, .36, 1),
                visibility .3s ease;
        }

        .tf-nav .nav-link.is-open {
            display: flex;
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        .tf-nav .nav-link a {
            display: flex;
            align-items: center;
            min-height: 44px;
            padding: 10px 14px;

            color: #171717 !important;
            font-size: 13px;
            font-weight: 500;
            border-radius: 10px;

            transform: none;
            transition: background-color .2s ease;
        }

        .tf-nav .nav-link a:hover,
        .tf-nav .nav-link a:focus-visible {
            background: #f2f2f2;
            transform: none;
        }
    }

    @media (max-width: 768px) and (prefers-reduced-motion: reduce) {
        .tf-nav .tf-toggle,
        .tf-nav .tf-toggle span,
        .tf-nav .nav-link {
            transition: none;
        }
    }
</style>

<script>
    (() => {
        const mobile = window.matchMedia('(max-width: 768px)');

        const items = Array.from(
            document.querySelectorAll('.tf-nav .tf-toggle')
        ).map(button => ({
            button,
            menu: document.getElementById(
                button.getAttribute('aria-controls')
            ),
            header: button.closest('.tf-nav'),
        })).filter(item => item.menu);

        function setOpen(item, open) {
            item.menu.classList.toggle('is-open', open);

            item.button.setAttribute(
                'aria-expanded',
                String(open)
            );

            item.button.setAttribute(
                'aria-label',
                open
                    ? 'Tutup menu navigasi'
                    : 'Buka menu navigasi'
            );

            // Menu tertutup tidak bisa difokuskan lewat keyboard.
            item.menu.inert = mobile.matches && !open;
        }

        function closeAll() {
            items.forEach(item => setOpen(item, false));
        }

        items.forEach(item => {
            setOpen(item, false);

            item.button.addEventListener('click', () => {
                if (!mobile.matches) return;

                const shouldOpen =
                    item.button.getAttribute('aria-expanded') !== 'true';

                closeAll();
                setOpen(item, shouldOpen);
            });

            item.menu.addEventListener('click', event => {
                if (event.target.closest('a')) {
                    setOpen(item, false);
                }
            });
        });

        // Tutup ketika menekan area di luar navbar.
        document.addEventListener('click', event => {
            items.forEach(item => {
                if (!item.header.contains(event.target)) {
                    setOpen(item, false);
                }
            });
        });

        // Escape menutup menu dan mengembalikan fokus ke tombol.
        document.addEventListener('keydown', event => {
            if (event.key !== 'Escape') return;

            const opened = items.find(item =>
                item.button.getAttribute('aria-expanded') === 'true'
            );

            if (!opened) return;

            setOpen(opened, false);
            opened.button.focus();
        });

        // Tutup menu navbar yang menghilang saat berganti ke sticky.
        window.addEventListener('scroll', () => {
            if (!mobile.matches) return;

            const stickyVisible = window.scrollY > 150;

            items.forEach(item => {
                const isSticky = item.header.id === 'headerSticky';
                const isOpen =
                    item.button.getAttribute('aria-expanded') === 'true';

                if (isOpen && isSticky !== stickyVisible) {
                    setOpen(item, false);
                }
            });
        }, { passive: true });

        mobile.addEventListener('change', closeAll);
    })();
</script>