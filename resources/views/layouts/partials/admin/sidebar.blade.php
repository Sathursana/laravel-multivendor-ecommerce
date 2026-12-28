<nav class="sb-sidenav accordion sb-sidenav-dark admin-sidenav" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading">Overview</div>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                href="{{ route('admin.dashboard') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                Dashboard
            </a>


            <a class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}"
                href="{{ url('admin/categories') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-layer-group"></i></div>
                Categories
            </a>

            {{-- <a class="nav-link" href="#"
                >
                <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                Products

            </a> --}}

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseProduct"
                aria-expanded="false" aria-controls="collapseProduct">

                <div class="sb-nav-link-icon">
                    <i class="fas fa-box-open"></i>
                </div>

                Products

                <div class="sb-sidenav-collapse-arrow">
                    <i class="fas fa-angle-down"></i>
                </div>
            </a>


            <div class="collapse {{ request()->is('admin/products*') ? 'show' : '' }}" id="collapseProduct"
                data-bs-parent="#sidenavAccordion">

                <nav class="sb-sidenav-menu-nested nav">

                    {{-- Product --}}
                    <a class="nav-link {{ request()->is('admin/products') || request()->is('admin/products/create') ? 'active' : '' }}"
                        href="{{ url('admin/products') }}">
                        Product
                    </a>

                    {{-- Reviews --}}
                    <a class="nav-link {{ request()->is('admin/products/reviews*') ? 'active' : '' }}"
                        href="{{ url('admin/products/reviews') }}">
                        Reviews
                    </a>

                    {{-- Attributes --}}
                    <a class="nav-link {{ request()->is('admin/product-attributes*') ? 'active' : '' }}"
                        href="{{ url('admin/product-attributes') }}">
                        Attributes
                    </a>

                </nav>
            </div>

            <a
                class="nav-link {{ request()->routeIs('admin.discounts.*') ? 'active' : '' }}"
                href="{{ route('admin.discounts.index') }}"
            >
                <div class="sb-nav-link-icon">
                    <i class="fas fa-ticket"></i>
                </div>
                Coupons
            </a>
            <a
                class="nav-link {{ request()->routeIs('admin.shipping.*') ? 'active' : '' }}"
                href="{{ route('admin.shipping.edit') }}"
            >
                <div class="sb-nav-link-icon">
                    <i class="fas fa-truck"></i>
                </div>
                Shipping
            </a>
            <a
                class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
                href="{{ route('admin.orders.index') }}"
            >
                <div class="sb-nav-link-icon">
                    <i class="fas fa-receipt"></i>
                </div>
                Orders
            </a>

            <div class="sb-sidenav-menu-heading">Store</div>
            <a class="nav-link" href="{{ route('home') }}">
                <div class="sb-nav-link-icon"><i class="fas fa-store"></i></div>
                View store
            </a>
        </div>
    </div>
    <div class="sb-sidenav-footer admin-sidenav-footer">
        <div class="small">Signed in as</div>
        {{ Auth::user()->name ?? 'Admin' }}
    </div>
</nav>
