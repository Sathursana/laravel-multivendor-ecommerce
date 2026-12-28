<nav class="sb-sidenav accordion sb-sidenav-dark admin-sidenav vendor-sidenav" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Store</div>
            <a class="nav-link {{ request()->routeIs('vendor.dashboard') ? 'active' : '' }}" href="{{ route('vendor.dashboard') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('vendor.store.*') ? 'active' : '' }}" href="{{ route('vendor.store.show') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                Store profile
            </a>
            <a class="nav-link" href="{{ url('/vendor/categories') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-layer-group"></i></div>
                 Categories
            </a>
            <a class="nav-link" href="{{ url('/vendor/products') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                My products
            </a>
            {{-- <a class="nav-link" href="{{ route('profile.edit') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                Store profile
            </a> --}}
            <a class="nav-link {{ request()->routeIs('vendor.orders.*') ? 'active' : '' }}" href="{{ route('vendor.orders.index') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-receipt"></i></div>
                Orders
            </a>
            <div class="sb-sidenav-menu-heading">Marketplace</div>
            <a class="nav-link" href="{{ route('home') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-globe"></i></div>
                View store
            </a>
        </div>
    </div>
    <div class="sb-sidenav-footer admin-sidenav-footer">
        <div class="small">Selling as</div>
        {{ Auth::user()->name ?? 'Vendor' }}
    </div>
</nav>
