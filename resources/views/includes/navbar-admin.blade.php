<header class="navbar">
    <div class="navbar-left">
        <button class="sidebar-toggle-btn" id="sidebarToggle" type="button" aria-label="Buka atau tutup navigasi" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>
        <div class="navbar-title">
            <div class="navbar-breadcrumb">Admin <i class="fa-solid fa-chevron-right" aria-hidden="true"></i> @yield('page-title', 'Dashboard')</div>
            <h1>@yield('page-title', 'Dashboard')</h1>
            <p>@yield('page-subtitle', 'Kelola konten website Tasty Food')</p>
        </div>
    </div>

    <div class="navbar-right">
        <button type="button" class="profile-link" id="profileTrigger" aria-haspopup="true" aria-controls="profileDropdown" aria-expanded="false" aria-label="Menu akun administrator">
            <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="profile-meta">
                <strong>{{ auth()->user()->name }}</strong>
                <small>{{ auth()->user()->email }}</small>
            </span>
            <i class="fa-solid fa-chevron-down profile-arrow"></i>
        </button>
        <div class="profile-dropdown" id="profileDropdown">
            <a href="{{ route('admin.profile.edit') }}"><i class="fa-solid fa-user-gear"></i> Profil Saya</a>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</button></form>
        </div>
    </div>
</header>
