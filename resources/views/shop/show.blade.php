@extends('layouts.frontend')

@section('title', $product->name)

@section('content')

<section class="shop-page product-details-page">

    <div class="container">

        {{-- Messages --}}
        @if (session('success') || session('error'))
            <div class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} cart-alert">
                {{ session('success') ?? session('error') }}
            </div>
        @endif



        <div class="product-detail-card">

            <div class="row g-4 g-lg-5 align-items-start">

                <div class="col-12 col-md-6">

                    <div class="product-detail-image">

                        @if ($product->image_url)

                            <img
                                src="{{ $product->image_url }}"
                                alt="{{ $product->name }}"
                            >

                        @else

                            <div class="home-media-fallback">
                                <i class="fa-solid fa-image"></i>
                            </div>

                        @endif

                    </div>

                </div>


                {{-- Product Information --}}
                <div class="col-12 col-md-6">

                    <div class="product-detail-info">

                        <p class="home-kicker">
                            {{ $product->category->category_name ?? 'Product' }}
                        </p>

                        <h1 class="product-detail-title">
                            {{ $product->name }}
                        </h1>


                        {{-- Vendor --}}
                        <p class="shop-detail-vendor">

                            Sold by

                            <a href="{{ route('shop.vendor', $product->vendor ?? $product->user) }}">
                                {{ $product->vendor->name ?? $product->user->name ?? 'Marketplace' }}
                            </a>

                        </p>


                        {{-- Rating --}}
                        @php
                            $averageRating = $product->reviews->avg('rating') ?? 0;
                            $reviewCount = $product->reviews->count();
                        @endphp

                        <div class="product-rating-summary">

                            <div class="product-rating-stars">

                                @for ($i = 1; $i <= 5; $i++)

                                    @if ($i <= floor($averageRating))

                                        <i class="fa-solid fa-star"></i>

                                    @elseif ($i - 0.5 <= $averageRating)

                                        <i class="fa-solid fa-star-half-stroke"></i>

                                    @else

                                        <i class="fa-regular fa-star"></i>

                                    @endif

                                @endfor

                            </div>

                            <strong>
                                {{ number_format($averageRating, 1) }}
                            </strong>

                            <span>
                                {{ $reviewCount }}
                                {{ Str::plural('review', $reviewCount) }}
                            </span>

                        </div>


                        {{-- Price --}}
                        <div class="product-detail-price">

                            Rs.
                            {{ number_format((float) $product->price, 2) }}

                        </div>


                        {{-- Description --}}
                        <p class="product-detail-description">
                            {{ $product->description }}
                        </p>


                        {{-- Attributes --}}
                        @if ($product->attributes->isNotEmpty())

                            <div class="product-attributes">
                                @foreach ($product->attributes as $attribute)
                                    <div class="product-attribute">
                                        <span>
                                            {{ $attribute->attribute_name }}
                                        </span>

                                        <strong>
                                            {{ $attribute->attribute_value }}
                                        </strong>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        {{-- Stock --}}
                        <div class="product-stock-area">

                            @if ($product->stock_quantity > 0)

                                <span class="product-stock in-stock">

                                    <i class="fa-solid fa-circle-check"></i>

                                    {{ $product->stock_quantity }} in stock

                                </span>

                            @else

                                <span class="product-stock out-stock">

                                    <i class="fa-solid fa-circle-xmark"></i>

                                    Out of stock

                                </span>

                            @endif

                        </div>


                        {{-- Cart --}}
                        @auth

                            @if (auth()->user()->canShop() && $product->user_id !== auth()->id())

                                <form
                                    action="{{ route('cart.store', $product) }}"
                                    method="POST"
                                    class="product-detail-cart"
                                >

                                    @csrf


                                    <div class="product-quantity"
                                         data-max="{{ $product->stock_quantity }}">

                                        <button
                                            type="button"
                                            class="quantity-btn quantity-minus"
                                        >

                                            <i class="fa-solid fa-minus"></i>

                                        </button>

                                        <input
                                            type="number"
                                            name="quantity"
                                            class="quantity-input"
                                            value="1"
                                            min="1"
                                            max="{{ max(1, $product->stock_quantity) }}"
                                            readonly
                                        >

                                        <button
                                            type="button"
                                            class="quantity-btn quantity-plus"
                                        >

                                            <i class="fa-solid fa-plus"></i>

                                        </button>

                                    </div>


                                    <div class="product-selected-total">

                                        <span>Total</span>

                                        <strong
                                            class="selected-total"
                                            data-price="{{ $product->price }}"
                                        >
                                            Rs. {{ number_format((float) $product->price, 2) }}
                                        </strong>

                                    </div>


                                    <button
                                        type="submit"
                                        class="home-btn home-btn-accent product-add-cart"
                                        {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}
                                    >

                                        <i class="fa-solid fa-bag-shopping"></i>

                                        {{ $product->stock_quantity > 0
                                            ? 'Add to cart'
                                            : 'Out of stock'
                                        }}

                                    </button>

                                </form>


                            @elseif ($product->user_id === auth()->id())

                                <div class="product-info-message">

                                    <i class="fa-solid fa-circle-info"></i>

                                    This is your product. Customers can purchase it
                                    from the storefront.

                                </div>
                            @elseif (auth()->user()->isVendor())
                                <div class="product-info-message">
                                    Vendors cannot place orders.
                                    Only customers can buy products.
                                </div>
                            @endif
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="home-btn home-btn-accent"
                            >
                                <i class="fa-solid fa-right-to-bracket me-2"></i>

                                Login to buy
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>


        <section class="product-review-section">
            <div class="product-review-heading">
                <div>
                    <p class="home-kicker">
                        Customer Feedback
                    </p>
                    <h2>
                        Product Reviews
                    </h2>
                </div>

                <div class="review-header-rating">
                    <strong>
                        {{ number_format($averageRating, 1) }}
                    </strong>
                    <span>/ 5</span>
                    <small>
                        Based on {{ $reviewCount }}
                        {{ Str::plural('review', $reviewCount) }}
                    </small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-7">
                    <div class="review-list-card">
                        <h3 class="review-section-title">
                            Customer Reviews
                        </h3>
                        @forelse ($product->reviews as $review)
                            <div class="customer-review">
                                <div class="review-user">
                                    <div class="review-avatar">
                                        {{ strtoupper(
                                            substr(
                                                $review->user->name ?? 'U',
                                                0,
                                                1
                                            )
                                        ) }}
                                    </div>

                                    <div>
                                        <strong>
                                            {{ $review->user->name ?? 'Customer' }}
                                        </strong>
                                        <small>
                                            {{ $review->created_at->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>

                                <div class="review-stars">
                                    @for ($i = 1; $i <= 5; $i++)
                                        @if ($i <= $review->rating)
                                            <i class="fa-solid fa-star"></i>
                                        @else
                                            <i class="fa-regular fa-star"></i>
                                        @endif
                                    @endfor
                                </div>

                                <p>
                                    {{ $review->review }}
                                </p>
                            </div>
                        @empty
                            <div class="review-empty">
                                <i class="fa-regular fa-star"></i>
                                <h4>No reviews yet</h4>
                                <p>
                                    Be the first customer to review this product.
                                </p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="col-12 col-lg-5">
                    <div class="write-review-card">
                        <div class="write-review-icon">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </div>
                        <h3>
                            Write a Review
                        </h3>
                        <p>
                            Share your experience with other customers.
                        </p>
                        @auth
                            @if(auth()->user()->canShop())
                                <form
                                    action="{{ route('product.review.store') }}"
                                    method="POST"
                                >
                                    @csrf
                                    <input
                                        type="hidden"
                                        name="product_id"
                                        value="{{ $product->id }}"
                                    >
                                    <div class="mb-3">
                                        <label class="review-label">
                                            Your Rating
                                        </label>
                                        <select
                                            name="rating"
                                            class="form-select review-input"
                                            required
                                        >
                                            <option value="">Select rating</option>
                                            <option value="5">★★★★★ Excellent</option>
                                            <option value="4">★★★★☆ Very Good</option>
                                            <option value="3">★★★☆☆ Good</option>
                                            <option value="2">★★☆☆☆ Average</option>
                                            <option value="1">★☆☆☆☆ Poor</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="review-label">
                                            Your Review
                                        </label>
                                        <textarea
                                            name="review"
                                            class="form-control review-input"
                                            rows="5"
                                            maxlength="1000"
                                            placeholder="Tell us what you liked about this product..."
                                            required
                                        >{{ old('review') }}</textarea>
                                    </div>

                                    <button type="submit" class="review-submit-btn">
                                        Submit Review
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </form>
                            @else
                                <div class="review-login-message">
                                    Only customers can submit product reviews.
                                </div>
                            @endif
                        @else
                            <div class="review-login-message">
                                <p>
                                    Please login to leave a review.
                                </p>
                                <a
                                    href="{{ route('login') }}"
                                    class="review-login-btn"
                                >
                                    Login to Review
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>
        </section>


        @if ($related->isNotEmpty())
            <section class="related-products-section">

                <div class="product-review-heading">

                    <div>

                        <p class="home-kicker">
                            You may also like
                        </p>

                        <h2>
                            Related Products
                        </h2>

                    </div>

                </div>


                <div class="row g-3 g-md-4">

                    @foreach ($related as $relatedProduct)

                        <div class="col-6 col-md-4 col-lg-3">

                            @include(
                                'partials.shop-product-card',
                                [
                                    'product' => $relatedProduct,
                                    'wishlistItems' => $wishlistItems
                                ]
                            )

                        </div>

                    @endforeach

                </div>

            </section>

        @endif


        @include('partials.product-quantity-script')

    </div>

</section>

@endsection
