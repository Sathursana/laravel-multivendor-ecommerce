@extends('layouts.frontend')

@section('title', $store->name)

@section('content')
<section class="shop-page">
    <div class="container">
        <div class="shop-page-header">
            <div class="d-flex align-items-center gap-3">
                @if ($store->logo_url)
                    <img src="{{ $store->logo_url }}" alt="{{ $store->name }}" class="shop-vendor-logo">
                @endif
                <div>
                    <p class="home-kicker">Vendor store</p>
                    <h1>{{ $store->name }}</h1>
                    <p>{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</p>
                </div>
            </div>
        </div>
        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-lg-3">
                    @include('partials.shop-product-card', ['product' => $product, 'wishlistItems' => $wishlistItems])
                </div>
            @empty
                <div class="col-12">
                    <div class="home-empty">
                        <h3>This vendor has no products yet</h3>
                    </div>
                </div>
            @endforelse
        </div>
        <div class="mt-4">{{ $products->links() }}</div>
        @include('partials.product-quantity-script')
    </div>
</section>
@endsection
