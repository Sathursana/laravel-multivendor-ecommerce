@extends('layouts.frontend')

@section('content')
    {{-- Hero --}}
    <section class="home-hero">
        <div class="home-hero-orb home-hero-orb-1"></div>
        <div class="home-hero-orb home-hero-orb-2"></div>
        <div class="container position-relative">
            <div class="row align-items-center gy-5">
                <div class="col-lg-6">
                    <span class="home-chip"><i class="fa-solid fa-store me-2"></i> Multi-vendor marketplace</span>
                    <h1 class="home-hero-title">Discover unique finds from trusted sellers worldwide</h1>
                    <p class="home-hero-lead">Fashion, electronics, home and more — curated by independent vendors, delivered
                        with care. Shop smarter, support real stores.</p>

                    <form class="home-search" action="{{ route('shop.products') }}" method="get">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        <input type="search" name="q" placeholder="Search products, brands or vendors..."
                            aria-label="Search products">
                        <button type="submit" class="home-btn home-btn-accent">Search</button>
                    </form>

                    <div class="flex-wrap gap-3 mt-4 d-flex">
                        <a href="{{ route('shop.products') }}" class="home-btn home-btn-light">Shop now <i
                                class="fa-solid fa-arrow-right ms-2"></i></a>
                        <a href="{{ route('shop.categories') }}" class="home-btn home-btn-ghost">Browse categories</a>
                    </div>

                    <div class="home-stats">
                        <div>
                            <strong>{{ $productCount > 0 ? number_format($productCount) : '0' }}</strong>
                            <span>Products</span>
                        </div>
                        <div>
                            <strong>{{ $vendorCount > 0 ? number_format($vendorCount) : '0' }}</strong>
                            <span>Vendors</span>
                        </div>
                        <div>
                            <strong>4.9</strong>
                            <span>Customer rating</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="home-hero-gallery">
                        @php
                            $heroProducts = $featuredProducts->take(3);
                        @endphp
                        @forelse ($heroProducts as $heroProduct)
                            <article class="home-hero-card {{ $loop->first ? 'home-hero-card-lg' : '' }}">
                                @if ($heroProduct->image_url)
                                    <img src="{{ $heroProduct->image_url }}" alt="{{ $heroProduct->name }}">
                                @else
                                    <div class="home-media-fallback"><i class="fa-solid fa-bag-shopping"></i></div>
                                @endif
                                <div class="home-hero-card-meta">
                                    <span>{{ $heroProduct->category->category_name ?? 'Featured' }}</span>
                                    <h3>{{ $heroProduct->name }}</h3>
                                    <p>From LKR {{ number_format((float) $heroProduct->price, 2) }}</p>
                                </div>
                            </article>
                        @empty
                            <article class="home-hero-card home-hero-card-lg">
                                <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80"
                                    alt="Featured sneakers">
                                <div class="home-hero-card-meta">
                                    <span>Hot drop</span>
                                    <h3>Urban Pulse Sneakers</h3>
                                    <p>From LKR 89</p>
                                </div>
                            </article>
                            <article class="home-hero-card">
                                <img src="https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=600&q=80"
                                    alt="Classic watch">
                                <div class="home-hero-card-meta">
                                    <span>New</span>
                                    <h3>Lumen Watch</h3>
                                </div>
                            </article>
                            <article class="home-hero-card">
                                <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80"
                                    alt="Wireless headphones">
                                <div class="home-hero-card-meta">
                                    <span>Deal</span>
                                    <h3>Aero Headphones</h3>
                                </div>
                            </article>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trust bar --}}
    <section class="home-trust">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="home-trust-item">
                        <i class="fa-solid fa-truck-fast"></i>
                        <div>
                            <h4>Free shipping</h4>
                            <p>
                                @if ($freeShippingFrom)
                                    On orders over LKR. {{ number_format($freeShippingFrom, 0) }}
                                @else
                                    Fast island-wide delivery
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="home-trust-item">
                        <i class="fa-solid fa-shield-halved"></i>
                        <div>
                            <h4>Secure checkout</h4>
                            <p>Encrypted payments</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="home-trust-item">
                        <i class="fa-solid fa-rotate-left"></i>
                        <div>
                            <h4>Easy returns</h4>
                            <p>30-day money back</p>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="home-trust-item">
                        <i class="fa-solid fa-headset"></i>
                        <div>
                            <h4>24/7 support</h4>
                            <p>Vendors + marketplace</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Categories --}}
    <section class="home-section">
        <div class="container">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">Explore</p>
                    <h2>Shop by category</h2>
                </div>
                <a href="{{ route('shop.categories') }}" class="home-link">View all <i
                        class="fa-solid fa-chevron-right"></i></a>
            </div>
            <div class="row g-3 g-lg-4">
                @php
                    $catColors = ['#0d6063', '#dc2126', '#1a7a7e', '#c45c26', '#1e5f8a', '#6b3fa0'];
                @endphp
                @forelse ($categories as $category)
                    <div class="col-6 col-md-4 col-lg-2">
                        <a href="{{ route('shop.category', $category) }}" class="home-cat">
                            <span class="home-cat-icon {{ $category->image_url ? 'has-image' : '' }}"
                                style="--cat-color: {{ $catColors[$loop->index % count($catColors)] }}">
                                @if ($category->image_url)
                                    <img src="{{ $category->image_url }}" alt="{{ $category->category_name }}">
                                @else
                                    <i class="fa-solid fa-layer-group"></i>
                                @endif
                            </span>
                            <h3>{{ $category->category_name }}</h3>
                            <p>{{ $category->products_count }} {{ Str::plural('item', $category->products_count) }}</p>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="home-empty">
                            <i class="fa-solid fa-layer-group"></i>
                            <h3>No categories yet</h3>
                            <p>Categories added by admin or vendors will appear here.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Featured products --}}
    <section class="home-section home-section-soft">
        <div class="container">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">
                        Handpicked
                    </p>

                    <h2>
                        Featured products
                    </h2>
                </div>

                <a href="{{ route('shop.products') }}" class="home-link">
                    See all products
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            {{-- Messages --}}
            @if (session('success'))
                <div class="mb-4 alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <div class="row g-4">
                @forelse ($featuredProducts as $product)
                    <div class="col-6 col-lg-3">
                        <article class="home-product">
                            {{-- Product Image --}}
                            <div class="home-product-media">
                                @if ($product->created_at && $product->created_at->gt(now()->subDays(14)))
                                    <span class="home-badge">
                                        New
                                    </span>
                                @endif

                                @auth

                                    @if (auth()->user()->canShop())
                                        @php

                                            $wishlistItem = $wishlistItems->get($product->id);

                                        @endphp


                                        @if ($wishlistItem)
                                            <form action="{{ route('wishlist.destroy', $wishlistItem) }}" method="POST"
                                                class="home-wishlist-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="home-wish is-wishlisted"
                                                    title="Remove from wishlist"
                                                    aria-label="Remove {{ $product->name }} from wishlist">

                                                    <i class="fa-solid fa-heart"></i>
                                                </button>
                                            </form>
                                        @else
                                            <form action="{{ route('wishlist.store', $product) }}" method="POST"
                                                class="home-wishlist-form">
                                                @csrf
                                                <button type="submit" class="home-wish" title="Add to wishlist"
                                                    aria-label="Add {{ $product->name }} to wishlist">
                                                    <i class="fa-regular fa-heart"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="home-wish" title="Login to add to wishlist">
                                        <i class="fa-regular fa-heart"></i>
                                    </a>
                                @endauth

                                {{-- Image --}}
                                @if ($product->image_url)
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                @else
                                    <div class="home-media-fallback">
                                        <i class="fa-solid fa-image"></i>
                                    </div>
                                @endif

                                {{-- Add To Cart --}}
                                @auth
                                    @if (auth()->user()->canShop())
                                        <form action="{{ route('cart.store', $product) }}" method="POST"
                                            class="home-cart-form">
                                            @csrf
                                            <div class="product-quantity" data-max="{{ $product->stock_quantity }}">
                                                <button type="button" class="quantity-btn quantity-minus"
                                                    aria-label="Decrease quantity">
                                                    <i class="fa-solid fa-minus"></i>
                                                </button>
                                                <input type="number" name="quantity" class="quantity-input" value="1"
                                                    min="1" max="{{ $product->stock_quantity }}" readonly>
                                                <button type="button" class="quantity-btn quantity-plus"
                                                    aria-label="Increase quantity">
                                                    <i class="fa-solid fa-plus"></i>
                                                </button>
                                            </div>

                                            <div class="product-selected-total">Total:
                                                <strong class="selected-total" data-price="{{ $product->price }}">
                                                    LKR.
                                                    {{ number_format((float) $product->price, 2) }}
                                                </strong>
                                            </div>

                                            <button type="submit" class="home-cart-btn"
                                                {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                                                <i class="fa-solid fa-bag-shopping me-2"></i>
                                                {{ $product->stock_quantity > 0 ? 'Add to cart' : 'Out of stock' }}
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="home-cart-btn">
                                        <i class="fa-solid fa-bag-shopping me-2"></i>
                                        Login to add to cart
                                    </a>
                                @endauth
                            </div>


                            <div class="home-product-body">
                                <p class="home-vendor">
                                    {{ $product->vendor->name ?? ($product->user->name ?? 'Marketplace') }}
                                </p>
                                <h3>
                                    {{ $product->name }}
                                </h3>

                                @php
                                    $averageRating = $product->reviews->avg('rating') ?? 0;
                                    $reviewCount = $product->reviews->count();
                                @endphp

                                <div class="home-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= floor($averageRating))
                                            <i class="fa-solid fa-star"></i>
                                        @elseif ($i - 0.5 <= $averageRating)
                                            <i class="fa-solid fa-star-half-stroke"></i>
                                        @else
                                            <i class="fa-regular fa-star"></i>
                                        @endif
                                    @endfor

                                    <span>
                                        {{ number_format($averageRating, 1) }}
                                        ({{ $reviewCount }})
                                    </span>
                                </div>
                                <div class="home-price">
                                    <strong>
                                        LKR.
                                        {{ number_format((float) $product->price, 2) }}
                                    </strong>
                                </div>

                                <div class="product-card-footer">
                                    <div class="product-stock">
                                        @if ($product->stock_quantity > 0)
                                            <span class="stock-badge in-stock">
                                                <i class="fa-solid fa-circle-check"></i>
                                                {{ $product->stock_quantity }} in stock
                                            </span>
                                        @else
                                            <span class="stock-badge out-stock">
                                                <i class="fa-solid fa-circle-xmark"></i>
                                                Out of stock
                                            </span>
                                        @endif
                                    </div>

                                    <a href="{{ route('shop.product', $product) }}" class="home-product-view">
                                        <span>View Product</span>
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty

                    <div class="col-12">
                        <div class="home-empty">
                            <i class="fa-solid fa-box-open"></i>
                            <h3>
                                No products yet
                            </h3>
                            <p>
                                Products added by admin or vendors
                                will appear here.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Promo banners --}}
    <section class="home-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7">
                    <a href="{{ route('shop.products') }}" class="home-banner home-banner-dark">
                        <div>
                            <span>Weekend flash sale</span>
                            <h3>Up to 40% off electronics</h3>
                            <p>Headphones, wearables and smart home — limited time from verified vendors.</p>
                            <em>Shop the sale <i class="fa-solid fa-arrow-right"></i></em>
                        </div>
                        <img src="https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=700&q=80"
                            alt="Electronics sale">
                    </a>
                </div>
                <div class="col-lg-5">
                    <a href="{{ route('vendor.register') }}" class="home-banner home-banner-accent">
                        <div>
                            <span>Become a seller</span>
                            <h3>Open your store in minutes</h3>
                            <p>Reach thousands of shoppers. Low fees, fast payouts.</p>
                            <em>Start selling <i class="fa-solid fa-arrow-right"></i></em>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Vendors --}}
    <section class="home-section home-section-soft">
        <div class="container">
            <div class="home-section-head">
                <div>
                    <p class="home-kicker">Marketplace</p>
                    <h2>Top vendors this week</h2>
                </div>
            </div>
            <div class="row g-4">
                @forelse ($vendors as $vendor)
                    <div class="col-md-6 col-lg-3">
                        <article class="home-vendor-card">
                            @if ($vendor->logo_url)
                                <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }} store">
                            @else
                                <div class="home-vendor-fallback">{{ strtoupper(substr($vendor->name, 0, 1)) }}</div>
                            @endif
                            <div>
                                <h3>{{ $vendor->name }}</h3>
                                <p>{{ $vendor->products_count }} {{ Str::plural('product', $vendor->products_count) }}</p>
                                <a href="{{ route('shop.vendor', $vendor) }}">Visit store</a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="home-empty">
                            <i class="fa-solid fa-store"></i>
                            <h3>No vendors yet</h3>
                            <p>Registered vendors will appear here.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="home-section">
        <div class="container">
            <div class="text-center home-section-head justify-content-center">
                <div>
                    <p class="home-kicker">Love from shoppers</p>
                    <h2>What customers are saying</h2>
                </div>
            </div>
            <div class="row g-4">
                @forelse ($customerReviews as $review)
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="home-review-card">
                            <div class="home-review-stars">
                                @for ($i = 1; $i <= 5; $i++)
                                    @if ($i <= $review->rating)
                                        <i class="fa-solid fa-star"></i>
                                    @else
                                        <i class="fa-regular fa-star"></i>
                                    @endif
                                @endfor
                            </div>

                            <p class="home-review-text">
                                “{{ $review->review }}”
                            </p>

                            @if ($review->product)
                                <a href="{{ route('shop.product', $review->product) }}" class="home-review-product">
                                    <i class="fa-solid fa-bag-shopping"></i>

                                    {{ $review->product->name }}
                                </a>
                            @endif

                            <div class="home-review-user">
                                <div>
                                    <strong>
                                        {{ $review->user->name ?? 'Customer' }}
                                    </strong>
                                    <span>
                                        Verified customer
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="text-center home-empty">
                            <i class="fa-regular fa-star"></i>
                            <h3>No customer reviews yet</h3>
                            <p>
                                Customer reviews will appear here.
                            </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Newsletter --}}
    <section class="home-newsletter">
        <div class="container">
            <div class="home-newsletter-box row">
                <div class="col-md-6 col-lg-6 col-sm-12">
                    <p class="home-kicker text-white-50">Stay in the loop</p>
                    <h2>Get drops, deals and vendor stories</h2>
                    <p>Join 20,000+ shoppers. No spam — just the good stuff, once a week.</p>
                </div>

                <div class="col-md-5 col-lg-5 col-sm-12">
                     <form action="{{ route('newsletter.subscribe') }}" method="POST" class="home-newsletter-form">
                        @csrf

                        <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}"
                            placeholder="Enter your email" aria-label="Email address" required>

                        <button type="submit" class="home-btn home-btn-accent">
                            Subscribe
                        </button>
                    </form>
                    @if (session('newsletter_success'))
                        <div class="mt-3 text-white">
                            <i class="fa-solid fa-circle-check me-1"></i>
                            {{ session('newsletter_success') }}
                        </div>
                    @endif

                    @if (session('newsletter_info'))
                        <div class="mt-3 text-warning">
                            <i class="fa-solid fa-circle-info me-1"></i>
                            {{ session('newsletter_info') }}
                        </div>
                    @endif

                    @error('email')
                        <div class="mt-3 text-warning">
                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>
        </div>
    </section>


    {{-- model popup --}}

    @if (session('success') || session('error') || session('info') || $errors->any())

        @php

            if (session('error') || $errors->any()) {
                $modalType = 'error';
                $modalTitle = 'Something went wrong';

                $modalMessage = session('error') ?? $errors->first();
            } elseif (session('info')) {
                $modalType = 'info';
                $modalTitle = 'Notice';
                $modalMessage = session('info');
            } else {
                $modalType = 'success';
                $modalTitle = 'Success';
                $modalMessage = session('success');
            }

        @endphp


        <div class="modal fade" id="shopStatusModal" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">

                <div class="modal-content shop-status-modal">

                    <div class="modal-body">

                        <button type="button" class="btn-close shop-modal-close" data-bs-dismiss="modal"></button>


                        <div class="shop-modal-icon
                        shop-modal-{{ $modalType }}">

                            @if ($modalType === 'success')
                                <i class="fa-solid fa-check"></i>
                            @elseif($modalType === 'error')
                                <i class="fa-solid fa-xmark"></i>
                            @else
                                <i class="fa-solid fa-info"></i>
                            @endif

                        </div>


                        <h3>
                            {{ $modalTitle }}
                        </h3>


                        <p>
                            {{ $modalMessage }}
                        </p>


                        @if ($errors->count() > 1)
                            <div class="shop-modal-errors">

                                @foreach ($errors->all() as $error)
                                    <div>
                                        <i class="fa-solid fa-circle-exclamation"></i>

                                        {{ $error }}
                                    </div>
                                @endforeach

                            </div>
                        @endif


                        <button type="button" class="shop-modal-btn" data-bs-dismiss="modal">
                            OK
                        </button>

                    </div>

                </div>

            </div>

        </div>

    @endif
    {{-- end of model popup --}}

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const quantityContainers =
                document.querySelectorAll('.product-quantity');


            quantityContainers.forEach(function(container) {

                const minusButton =
                    container.querySelector('.quantity-minus');

                const plusButton =
                    container.querySelector('.quantity-plus');

                const quantityInput =
                    container.querySelector('.quantity-input');

                const form =
                    container.closest('.home-cart-form');

                const totalElement =
                    form.querySelector('.selected-total');

                const price =
                    parseFloat(totalElement.dataset.price);

                const maxStock =
                    parseInt(container.dataset.max);


                function updateTotal() {

                    const quantity =
                        parseInt(quantityInput.value);

                    const total =
                        price * quantity;

                    totalElement.textContent =
                        'Rs. ' +
                        total.toLocaleString(
                            undefined, {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }
                        );


                    minusButton.disabled =
                        quantity <= 1;

                    plusButton.disabled =
                        quantity >= maxStock;
                }


                minusButton.addEventListener(
                    'click',
                    function() {

                        let quantity =
                            parseInt(quantityInput.value);

                        if (quantity > 1) {
                            quantity--;
                            quantityInput.value = quantity;
                            updateTotal();
                        }
                    }
                );


                plusButton.addEventListener(
                    'click',
                    function() {

                        let quantity =
                            parseInt(quantityInput.value);

                        if (quantity < maxStock) {
                            quantity++;
                            quantityInput.value = quantity;
                            updateTotal();
                        }
                    }
                );


                updateTotal();

            });

        });
    </script>
@endpush
