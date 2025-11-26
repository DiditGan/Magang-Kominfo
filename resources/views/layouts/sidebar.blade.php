<aside class="sidebar">
    <div class="sidebar-header">
        <img src="{{ asset('images/logo.png') }}" alt="DiArsip Logo" height="40">
        <h4 class="mt-2">DiArsip</h4>
        <p class="text-muted small">Sistem Pengelolaan Arsip Digital</p>
    </div>

    <nav class="nav flex-column mt-4">
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            <i class="bx bx-home"></i> Dashboard
        </a>
        <a class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}" href="{{ route('documents.index') }}">
            <i class="bx bx-folder"></i> Dokumen
        </a>
        @auth
            @if(Auth::user()->isAdmin())
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="bx bx-category"></i> Kategori
                </a>
            @endif
        @endauth
    </nav>

    <div class="sidebar-footer">
        <div class="quick-menu">
            <div class="menu-label">Quick Menu</div>
            <div class="quick-actions">
                <a href="#" class="quick-action">
                    <i class="bx bx-data"></i>
                    <span>Backup Database</span>
                </a>
                <a href="#" class="quick-action">
                    <i class="bx bx-file"></i>
                    <span>Backup Dokumen</span>
                </a>
                <a href="#" class="quick-action">
                    <i class="bx bx-user"></i>
                    <span>Data User</span>
                </a>
            </div>
        </div>
    </div>
</aside>