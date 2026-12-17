<aside class="sidebar" id="adminSidebar">
  <div class="sidebar-inner">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">TF</span>
        <div class="brand-text">
            <span class="brand-title">TASTY FOOD<span class="brand-dot">.</span></span>
            <span class="brand-subtitle">CONTENT STUDIO</span>
        </div>
        <button type="button" class="sidebar-close" id="sidebarClose" aria-label="Tutup navigasi"><i class="fa-solid fa-xmark"></i></button>
    </div>

    <nav class="sidebar-menu" aria-label="Navigasi admin">
        <span class="sidebar-section-label">Menu Utama</span>

        <ul>
            <li class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}" class="menu-link">
                    <i class="fa-solid fa-house"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.tentang.*') ? 'active' : '' }}">
                <a href="{{ route('admin.tentang.index') }}" class="menu-link">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Tentang</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}">
                <a href="{{ route('admin.berita.index') }}" class="menu-link">
                    <i class="fa-solid fa-newspaper"></i>
                    <span>Berita</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <a href="{{ route('admin.galeri.index') }}" class="menu-link">
                    <i class="fa-solid fa-images"></i>
                    <span>Galeri</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.kontak.*') ? 'active' : '' }}">
                <a href="{{ route('admin.kontak.index') }}" class="menu-link">
                    <i class="fa-solid fa-address-book"></i>
                    <span>Kontak</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.pesan.*') ? 'active' : '' }}">
                <a href="{{ route('admin.pesan.index') }}" class="menu-link">
                    <i class="fa-solid fa-envelope"></i>
                    <span>Pesan Masuk</span>
                    @if (isset($unreadMessages) && $unreadMessages > 0)
                        <span class="badge badge-warning" style="margin-left:auto;">{{ $unreadMessages }}</span>
                    @endif
                </a>
            </li>

             <li class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <a href="{{ route('admin.users.index') }}" class="menu-link">
                    <i class="fa-solid fa-users"></i>
                    <span>Kelola User</span>
                </a>
            </li>

            <li class="menu-item">
                <a href="/home" class="menu-link">
                    <i class="fa-solid fa-house-tsunami"></i>
                    <span>Lihat Website</span>
                </a>
            </li>

        </ul>
        <div class="sidebar-divider"></div>
        <span class="sidebar-section-label">Menu Lainnya</span>
        <ul>

            <li class="menu-item {{ request()->routeIs('admin.setting-website.*') ? 'active' : '' }}">
                <a href="{{ route('admin.setting-website.edit') }}" class="menu-link">
                    <i class="fa-solid fa-gear"></i>
                    <span>Setting Website</span>
                </a>
            </li>

            <li class="menu-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                <a href="{{ route('admin.profile.edit') }}" class="menu-link">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Profil Saya</span>
                </a>
            </li>

        </ul>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="menu-link sidebar-logout">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
  </div>
</aside>
