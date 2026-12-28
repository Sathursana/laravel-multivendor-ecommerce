<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">
            <div class="col-sm-12 col-md-6 col-lg-6">
                <a class="mb-3 text-white site-brand d-inline-flex" href="{{ route('home') }}">
                    <span class="site-brand-mark">E</span>
                    <span class="site-brand-text">Ecommerce</span>
                </a>
                <p class="">A modern multi-vendor marketplace for independent sellers and curious shoppers. Quality finds, trusted vendors, fast delivery.</p>
            </div>

            <div class="col-sm-12 col-md-3 col-lg-3">
                <h4>Shop</h4>
                <a href="{{ url('/products') }}">Products</a>
                <a href="{{ url('shop-by-category') }}">Categories</a>
                <a href="{{ route('home') }}">Deals</a>
            </div>
            {{-- <div class="col-6 col-md-3 col-lg-2">
                <h4>Account</h4>
                @auth
                    <a href="{{ Auth::user()->homeUrl() }}">Dashboard</a>
                    <a href="{{ route('profile.show') }}">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="footer-link-btn">Log out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}">Register</a>
                    @endif
                @endauth
            </div> --}}
            <div class="col-sm-12 col-md-3 col-lg-3">
                <h4>Contact</h4>
                <p><i class="fa-regular fa-envelope me-2"></i> sales@ecom.com</p>
                <p><i class="fa-solid fa-phone me-2"></i> 999xxxxxxx</p>
                <div class="home-social">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#" aria-label="X"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>
        </div>
        <div class="gap-2 home-footer-bottom d-flex flex-column flex-md-row justify-content-between">
            <p class="mb-0">&copy; {{ date('Y') }} Ecommerce. All rights reserved.</p>
            <p class="mb-0">Made for shoppers and sellers.</p>
        </div>
    </div>
</footer>
