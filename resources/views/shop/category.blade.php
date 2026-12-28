@extends('layouts.frontend')

@section('title', $category->category_name)

@section('content')
<section class="shop-page">
    <div class="container">
        <div class="shop-page-header">
            <div>
                <p class="home-kicker">Category</p>
                <h1>{{ $category->category_name }}</h1>
            </div>
            <a href="{{ route('shop.categories') }}" class="cart-continue-link">All categories</a>
        </div>
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-lg-3">
                    @include('partials.shop-product-card', ['product' => $product, 'wishlistItems' => $wishlistItems])
                </div>
            @empty
                <div class="col-12">
                    <div class="home-empty">
                        <h3>No products in this category</h3>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
        @include('partials.product-quantity-script')
    </div>
</section>
@endsection
