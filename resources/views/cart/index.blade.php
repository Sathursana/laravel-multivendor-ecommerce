@extends('layouts.frontend')

@section('content')

    <section class="cart-page">
        <div class="container">
            <div class="cart-page-header">
                <div>
                    <span class="cart-eyebrow">
                        <i class="fa-solid fa-bag-shopping"></i>
                        Your Shopping Bag
                    </span>
                    <h1>Shopping Cart</h1>
                    <p>
                        Review your items, update quantities and continue to checkout.
                    </p>
                </div>
                <a href="{{ route('home') }}" class="cart-continue-link">
                    <i class="fa-solid fa-arrow-left"></i>
                    Continue Shopping
                </a>
            </div>

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="alert alert-success cart-alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger cart-alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    {{ session('error') }}
                </div>
            @endif


            @if ($cart && $cart->items->count())
                <div class="row g-4">
                    {{-- Cart Items --}}
                    <div class="col-lg-8">
                        <div class="cart-items-card">
                            <div class="cart-items-head">
                                <div>
                                    <h2>Cart Items</h2>
                                    <p>
                                        {{ $cart->items->count() }}
                                        {{ Str::plural('item', $cart->items->count()) }}
                                        in your cart
                                    </p>
                                </div>
                            </div>

                            <div class="cart-products">
                                @foreach ($cart->items as $item)
                                    @php
                                        $product = $item->product;
                                        $itemSubtotal = $product->price * $item->quantity;
                                    @endphp
                                    <article class="cart-product">
                                        {{-- Product Image --}}
                                        <div class="cart-product-image">
                                            @if ($product->image_url)
                                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                                            @else
                                                <div class="cart-image-placeholder">
                                                    <i class="fa-solid fa-image"></i>
                                                </div>
                                            @endif
                                        </div>

                                        {{-- Product Main Info --}}
                                        <div class="cart-product-main">
                                            <div class="cart-product-top">
                                                <div class="cart-product-info">
                                                    <span class="cart-vendor">
                                                        <i class="fa-solid fa-store"></i>
                                                        {{ $product->user?->name ?? 'Marketplace' }}
                                                    </span>
                                                    <h3>
                                                        {{ $product->name }}
                                                    </h3>
                                                    <span class="cart-category">
                                                        {{ $product->category?->category_name ?? 'Product' }}
                                                    </span>
                                                </div>

                                                {{-- Remove --}}
                                                <form action="{{ route('cart.destroy', $item) }}" method="POST">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="cart-remove-btn"
                                                        aria-label="Remove {{ $product->name }}" title="Remove product">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>

                                            <div class="cart-product-bottom">
                                                <div class="cart-price-block">
                                                    <span>Price</span>
                                                    <strong>Rs.{{ number_format((float) $product->price, 2) }}</strong>
                                                    <small>{{ $product->stock_quantity }} available</small>
                                                </div>

                                                <div class="cart-quantity-block">
                                                    <span>Quantity</span>
                                                    <form action="{{ route('cart.update', $item) }}" method="POST"
                                                        class="cart-quantity-form">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="cart-qty-control">
                                                            <button type="button" class="cart-qty-btn cart-minus"
                                                                aria-label="Decrease quantity">
                                                                <i class="fa-solid fa-minus"></i>
                                                            </button>
                                                            <input type="number" name="quantity"
                                                                value="{{ $item->quantity }}" min="1"
                                                                max="{{ $product->stock_quantity }}" class="cart-qty-input"
                                                                readonly>
                                                            <button type="button" class="cart-qty-btn cart-plus"
                                                                aria-label="Increase quantity">
                                                                <i class="fa-solid fa-plus"></i>
                                                            </button>
                                                        </div>
                                                        <button type="submit" class="cart-update-btn">
                                                            Update
                                                        </button>
                                                    </form>
                                                </div>
                                                <div class="cart-total-block">
                                                    <span>Subtotal</span>
                                                    <strong class="cart-line-total" data-price="{{ $product->price }}">
                                                        Rs.
                                                        {{ number_format((float) $itemSubtotal, 2) }}
                                                    </strong>
                                                </div>
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="col-lg-4">
                        <aside class="cart-summary">
                            <div class="cart-summary-head">
                                <span class="cart-summary-icon">
                                    <i class="fa-solid fa-receipt"></i>
                                </span>
                                <div>
                                    <h2>Order Summary</h2>
                                    <p>Review your totals</p>
                                </div>
                            </div>

                            <div class="cart-summary-body">
                                <div class="cart-summary-row">
                                    <span>
                                        Subtotal
                                    </span>
                                    <strong>
                                        Rs.
                                        {{ number_format((float) $subtotal, 2) }}
                                    </strong>
                                </div>
                                <div class="cart-discount-box">
                                    <label for="discount_code">
                                        <i class="fa-solid fa-ticket me-1"></i>
                                        Have a discount code?
                                    </label>


                                    @if (!session('discount'))
                                        <form action="{{ route('discount.apply') }}" method="POST"
                                            class="cart-discount-form">
                                            @csrf

                                            <input type="text" name="discount_code" id="discount_code"
                                                value="{{ old('discount_code') }}" placeholder="Enter coupon code"
                                                autocomplete="off">
                                            <button type="submit">
                                                Apply
                                            </button>
                                        </form>
                                    @else
                                        <div class="cart-applied-discount">
                                            <div>
                                                <span class="cart-discount-code">
                                                    {{ session('discount.code') }}
                                                </span>
                                                <small>
                                                    Coupon applied
                                                </small>
                                            </div>


                                            <form action="{{ route('discount.remove') }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="cart-remove-discount" title="Remove coupon">
                                                    <i class="fa-solid fa-xmark"></i>
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>


                                @if ($discountAmount > 0)
                                    <div class="cart-summary-row cart-discount-row">
                                        <span>
                                            Discount
                                        </span>
                                        <strong>
                                            - Rs.
                                            {{ number_format((float) $discountAmount, 2) }}
                                        </strong>
                                    </div>
                                @endif


                                {{-- <div class="cart-summary-row">
                                    <span>
                                        Shipping
                                    </span>
                                    <span class="cart-summary-muted">
                                        Calculated at checkout
                                    </span>
                                </div> --}}


                                <div class="cart-summary-divider"></div>


                                <div class="cart-summary-row cart-summary-total">
                                    <span>
                                        Total
                                    </span>

                                    <strong>
                                        Rs.
                                        {{ number_format((float) $total, 2) }}
                                    </strong>
                                </div>


                                <a href="{{ route('checkout.index') }}" class="cart-checkout-btn">
                                    Proceed to Checkout
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>


                                <div class="cart-payment-note">
                                    <div>
                                        <i class="fa-solid fa-lock"></i>
                                    </div>
                                    <div>
                                        <strong>Secure checkout</strong>
                                        <span>Your payment information is protected.</span>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            @else
                {{-- Empty Cart --}}
                <div class="cart-empty">

                    <div class="cart-empty-icon">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>

                    <span class="cart-empty-label">
                        Nothing here yet
                    </span>

                    <h2>Your cart is empty</h2>

                    <p>
                        Browse products from our marketplace and add your favourites
                        to the cart.
                    </p>

                    <a href="{{ route('shop.products') }}" class="cart-empty-btn">
                        <i class="fa-solid fa-store"></i>
                        Start Shopping
                    </a>

                </div>
            @endif

        </div>
    </section>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const forms =
                document.querySelectorAll('.cart-quantity-form');
            forms.forEach(function(form) {

                const minus =
                    form.querySelector('.cart-minus');

                const plus =
                    form.querySelector('.cart-plus');

                const input =
                    form.querySelector('.cart-qty-input');

                const productRow =
                    form.closest('.cart-product');

                const totalElement =
                    productRow.querySelector('.cart-line-total');

                const price =
                    parseFloat(totalElement.dataset.price);

                const max =
                    parseInt(input.max);


                function updateDisplay() {

                    let quantity =
                        parseInt(input.value);

                    quantity =
                        Math.max(
                            1,
                            Math.min(quantity, max)
                        );

                    input.value = quantity;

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

                    minus.disabled =
                        quantity <= 1;

                    plus.disabled =
                        quantity >= max;
                }


                minus.addEventListener(
                    'click',
                    function() {

                        let quantity =
                            parseInt(input.value);

                        if (quantity > 1) {

                            input.value =
                                quantity - 1;

                            updateDisplay();
                        }

                    }
                );


                plus.addEventListener(
                    'click',
                    function() {

                        let quantity =
                            parseInt(input.value);

                        if (quantity < max) {

                            input.value =
                                quantity + 1;

                            updateDisplay();
                        }

                    }
                );


                updateDisplay();

            });

        });
    </script>
@endpush
