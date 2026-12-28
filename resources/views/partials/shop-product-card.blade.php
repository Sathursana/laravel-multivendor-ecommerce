@php
    $wishlistItems = $wishlistItems ?? collect();
    $wishlistItem = $wishlistItems->get($product->id);
@endphp

<article class="home-product">
    <div class="home-product-media">
        @if ($product->created_at && $product->created_at->gt(now()->subDays(14)))
            <span class="home-badge">New</span>
        @endif

        @auth
            @if (auth()->user()->canShop())
                @if ($wishlistItem)
                    <form action="{{ route('wishlist.destroy', $wishlistItem) }}" method="POST" class="home-wishlist-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="home-wish is-wishlisted" title="Remove from wishlist">
                            <i class="fa-solid fa-heart"></i>
                        </button>
                    </form>
                @else
                    <form action="{{ route('wishlist.store', $product) }}" method="POST" class="home-wishlist-form">
                        @csrf
                        <button type="submit" class="home-wish" title="Add to wishlist">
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

        <a href="{{ route('shop.product', $product) }}">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            @else
                <div class="home-media-fallback"><i class="fa-solid fa-image"></i></div>
            @endif
        </a>

        @auth
            @if (auth()->user()->canShop() && $product->user_id !== auth()->id())
                <form action="{{ route('cart.store', $product) }}" method="POST" class="home-cart-form">
                    @csrf
                    <div class="product-quantity" data-max="{{ $product->stock_quantity }}">
                        <button type="button" class="quantity-btn quantity-minus" aria-label="Decrease quantity">
                            <i class="fa-solid fa-minus"></i>
                        </button>
                        <input type="number" name="quantity" class="quantity-input" value="1" min="1"
                            max="{{ max(1, $product->stock_quantity) }}" readonly>
                        <button type="button" class="quantity-btn quantity-plus" aria-label="Increase quantity">
                            <i class="fa-solid fa-plus"></i>
                        </button>
                    </div>
                    <div class="product-selected-total">Total:
                        <strong class="selected-total" data-price="{{ $product->price }}">
                            Rs. {{ number_format((float) $product->price, 2) }}
                        </strong>
                    </div>
                    <button type="submit" class="home-cart-btn" {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}>
                        <i class="fa-solid fa-bag-shopping me-2"></i>
                        {{ $product->stock_quantity > 0 ? 'Add to cart' : 'Out of stock' }}
                    </button>
                </form>
            @elseif (auth()->user()->isVendor() && $product->user_id === auth()->id())
                <span class="home-cart-btn">Your product</span>
            @endif
        @else
            <a href="{{ route('login') }}" class="home-cart-btn">
                <i class="fa-solid fa-bag-shopping me-2"></i>
                Login to buy
            </a>
        @endauth
    </div>


    <div class="home-product-body">
        <p class="home-vendor">{{ $product->vendor->name ?? ($product->user->name ?? 'Marketplace') }}</p>
        <h3><a href="{{ route('shop.product', $product) }}">{{ $product->name }}</a></h3>
        <div class="home-stars">
            <span>{{ $product->category->category_name ?? 'Product' }}</span>
        </div>
        <div class="home-price">
            <strong>LKR. {{ number_format((float) $product->price, 2) }}</strong>
        </div>
        <div class="mt-2">
            @if ($product->stock_quantity > 0)
                <small class="text-success">{{ $product->stock_quantity }} in stock</small>
            @else
                <small class="text-danger">Out of stock</small>
            @endif
        </div>
    </div>
</article>
