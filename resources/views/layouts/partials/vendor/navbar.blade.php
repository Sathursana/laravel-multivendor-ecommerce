<nav class="sb-topnav navbar navbar-expand admin-topnav vendor-topnav">
    <a class="navbar-brand ps-3 d-flex align-items-center gap-2" href="{{ route('vendor.dashboard') }}">
        <span class="admin-brand-mark vendor-brand-mark">V</span>
        <span>Vendor</span>
    </a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0 text-white" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
    </button>
    <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0 admin-search">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search your products..." aria-label="Search">
            <button class="btn admin-search-btn vendor-search-btn" type="button"><i class="fas fa-search"></i></button>
        </div>
    </form>
    <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('home') }}" title="View store">
                <i class="fas fa-store"></i>
            </a>
        </li>
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-white d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="admin-avatar vendor-avatar">
                    @if (Auth::user()->logo_url)
                        <img src="{{ Auth::user()->logo_url }}" alt="{{ Auth::user()->name }}">
                    @else
                        {{ Auth::user()->initials() }}
                    @endif
                </span>
                <span class="d-none d-sm-inline">{{ Auth::user()->name ?? 'Vendor' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('vendor.store.show') }}"><i class="fas fa-store me-2"></i> Store profile</a></li>
                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-user me-2"></i> Profile</a></li>
                <li><a class="dropdown-item" href="{{ route('home') }}"><i class="fas fa-store me-2"></i> View store</a></li>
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
