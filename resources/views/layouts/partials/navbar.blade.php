<header class="site-header sticky-top">
    <div class="top-navbar">
        <div class="container">
            <div class="top-navbar-inner">
                <ul class="top-navbar-list">
                    <li>
                        <a href="https://wa.me/999xxxxxxx" class="top-nav-link">
                            <i class="fa-brands fa-whatsapp"></i>
                            <span>0785696300</span>
                        </a>
                    </li>
                    <li>
                        <a href="mailto:sales@ecom.com" class="top-nav-link">
                            <i class="fa-regular fa-envelope"></i>
                            <span>multivendor@gmail.com</span>
                        </a>
                    </li>
                    <li>
                        <a href="tel:999xxxxxxx" class="top-nav-link">
                            <i class="fa-solid fa-phone"></i>
                            <span>0658569263</span>
                        </a>
                    </li>
                </ul>
                <ul class="top-navbar-list top-navbar-social">
                    <li class="d-none d-md-inline">Follow us</li>
                    <li><a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a></li>
                    <li><a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a></li>
                    <li><a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a></li>
                    <li><a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a></li>
                </ul>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg site-navbar">
        <div class="container">
            <a class="navbar-brand site-brand" href="{{ route('home') }}">
                <span class="site-brand-mark">E</span>
                <span class="site-brand-text">Ecommerce</span>
            </a>

            <div class="gap-2 d-flex align-items-center order-lg-3">
                @if (! auth()->check() || auth()->user()->canShop())
                    <a href="{{ route('wishlist.index') }}" class="nav-action-icon" aria-label="Wishlist">
                        <i class="fa-regular fa-heart"></i>
                        @if (($wishlistCount ?? 0) > 0)
                            <span class="nav-count-badge">
                                {{ $wishlistCount > 99 ? '99+' : $wishlistCount }}
                            </span>
                        @endif
                    </a>
                    <a href="{{ route('cart.index') }}" class="nav-action-icon" aria-label="Shopping Cart">
                        <i class="fa-solid fa-basket-shopping"></i>
                        @if (($cartCount ?? 0) > 0)
                            <span class="nav-count-badge">
                                {{ $cartCount > 99 ? '99+' : $cartCount }}
                            </span>
                        @endif
                    </a>
                @endif
                <button class="navbar-toggler site-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse order-lg-2" id="navbarSupportedContent">
                    <form class="my-3 site-nav-search mx-lg-4 my-lg-0" action="{{ route('shop.products') }}" method="get">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" name="q" placeholder="Search products..." aria-label="Search products">
                    <button type="submit">Search</button>
                </form>

                <ul class="mb-2 navbar-nav ms-auto mb-lg-0 align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.categories', 'shop.category') ? 'active' : '' }}"
                            href="{{ route('shop.categories') }}">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('shop.products', 'shop.product') ? 'active' : '' }}"
                            href="{{ route('shop.products') }}">Products</a>
                    </li>

                    @auth
                        @if (Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                            </li>
                        @endif
                        @if (Auth::user()->isVendor())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('vendor.dashboard') }}">Vendor</a>
                            </li>
                        @endif
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle site-user-toggle" href="#" role="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="site-user-avatar">
                                    @if (Auth::user()->logo_url)
                                        <img src="{{ Auth::user()->logo_url }}" alt="{{ Auth::user()->name }}">
                                    @else
                                        {{ Auth::user()->initials() }}
                                    @endif
                                </span>
                                <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end site-dropdown">
                                <li>
                                    <a class="dropdown-item" href="{{ Auth::user()->homeUrl() }}">
                                        <i class="fa-solid fa-gauge-high me-2"></i> Dashboard
                                    </a>
                                </li>
                                @if (Auth::user()->canShop())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('orders.index') }}">
                                            <i class="fa-solid fa-box me-2"></i> My orders
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.show') }}">
                                        <i class="fa-regular fa-user me-2"></i> Profile
                                    </a>
                                </li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fa-solid fa-right-from-bracket me-2"></i> Log out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('login') }}" class="nav-link">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a href="{{ route('vendor.register') }}" class="nav-link">Sell</a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('register') }}" class="nav-btn">
                                    <i class="fa-solid fa-user-plus me-1"></i> Register
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>
</header>
