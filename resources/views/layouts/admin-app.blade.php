<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') Admin - Tasty Food</title>
    <link rel="icon" href="{{ asset('assets/logoweb.png') }}" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=20261216-tropical">
    @yield('page-css')
</head>

<body>

    <div class="admin-wrapper">
        <div class="sidebar-backdrop" id="sidebarBackdrop" aria-hidden="true"></div>
        @include('includes.sidebar')

        <div class="main-area">
            @include('includes.navbar-admin')
            <main class="page-content">
                @if(session('success'))<div class="notice notice-success" role="status">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="notice notice-error" role="alert">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="notice notice-error" role="alert">Periksa kembali isian formulir. @foreach($errors->all() as $error)<span>{{ $error }}</span> @endforeach</div>@endif
                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal-overlay" id="deleteModal" role="presentation">
        <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="deleteTitle" aria-describedby="deleteDescription" tabindex="-1">
            <i class="fa-solid fa-triangle-exclamation"></i>
            <h3 id="deleteTitle">Hapus Data?</h3>
            <p id="deleteDescription">Apakah Anda yakin ingin menghapus <strong class="js-delete-name">data ini</strong>? Tindakan ini tidak
                dapat dibatalkan.</p>
            <form id="deleteForm" method="POST" action="#">
                @csrf
                @method('DELETE')
                <div class="modal-actions">
                    <button type="button" class="btn btn-outline js-modal-cancel">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </form>
        </div>
    </div>

    <div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-label="Pratinjau foto" hidden>
        <button type="button" class="lightbox-close" aria-label="Tutup pratinjau foto"><i class="fa-solid fa-xmark"></i></button>
        <img src="" alt="">
    </div>

    <script src="{{ asset('js/admin.js') }}"></script>
    @yield('page-js')
</body>

</html>
