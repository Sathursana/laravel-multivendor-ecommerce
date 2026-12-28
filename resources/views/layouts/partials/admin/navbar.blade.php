<nav class="sb-topnav navbar navbar-expand admin-topnav">
    <a class="gap-2 navbar-brand ps-3 d-flex align-items-center" href="{{ route('admin.dashboard') }}">
        <span class="admin-brand-mark">E</span>
        <span>Admin</span>
    </a>
    <button class="order-1 text-white btn btn-link btn-sm order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
    </button>
    <form class="my-2 d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-md-0 admin-search">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search catalog..." aria-label="Search">
            <button class="btn admin-search-btn" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item">
            <a class="text-white nav-link" href="{{ route('home') }}" title="View store">
                <i class="fas fa-store"></i>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="gap-2 text-white nav-link dropdown-toggle d-flex align-items-center" id="navbarDropdown" href="#" role="button"
                data-bs-toggle="dropdown" aria-expanded="false">
                <span class="admin-avatar">{{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}</span>
                <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">
                            <i class="fas fa-sign-out-alt me-2"></i> Log out
                        </button>
                    </form>
                </li>
            </ul>
        </li>
    </ul>
</nav>
