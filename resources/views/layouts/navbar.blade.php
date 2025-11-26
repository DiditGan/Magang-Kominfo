<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <button class="btn btn-link sidebar-toggle">
            <i class="bx bx-menu"></i>
        </button>

        <div class="navbar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="DiArsip" height="32">
        </div>

        <div class="ms-auto d-flex align-items-center gap-3">
            @auth
                <span class="text-muted">
                    {{ Auth::user()->name }}
                    @if(Auth::user()->isAdmin())
                        <span class="badge bg-danger">Admin</span>
                    @endif
                </span>
                <div class="dropdown">
                    <button class="btn btn-link dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown">
                        <i class="bx bx-user-circle fs-5"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('logout') }}">
                            <i class="bx bx-log-out me-2"></i> Logout
                        </a></li>
                    </ul>
                </div>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-log-in"></i> Login Admin
                </a>
            @endauth
        </div>
    </div>
</nav>