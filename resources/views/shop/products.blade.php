@extends('layouts.frontend')

@section('title', 'Products')

@section('content')
<section class="shop-page">
    <div class="container">
        <div class="shop-page-header">
            <div>
                <p class="home-kicker">Marketplace</p>
                <h1>All products</h1>
                <p>Shop items from vendors across the marketplace.</p>
            </div>
        </div>

        @if (session('success') || session('error'))
            <div class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }} cart-alert">
                {{ session('success') ?? session('error') }}
            </div>
        @endif

        <form method="GET" action="{{ route('shop.products') }}" class="shop-filters">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products">
            <select name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                        {{ $category->category_name }}
                    </option>
                @endforeach
            </select>
            <select name="vendor">
                <option value="">All vendors</option>
                @foreach ($vendors as $vendor)
                    <option value="{{ $vendor->id }}" @selected(request('vendor') == $vendor->id)>
                        {{ $vendor->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="home-btn home-btn-accent">Filter</button>
        </form>

        <div class="row g-4">
            @forelse ($products as $product)
                <div class="col-6 col-lg-3">
                    @include('partials.shop-product-card', ['product' => $product, 'wishlistItems' => $wishlistItems])
                </div>
            @empty
                <div class="col-12">
                    <div class="home-empty">
                        <i class="fa-solid fa-box-open"></i>
                        <h3>No products found</h3>
                        <p>Try another search or browse categories.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
        @include('partials.product-quantity-script')
    </div>
</section>
@endsection
