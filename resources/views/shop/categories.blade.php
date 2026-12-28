@extends('layouts.frontend')

@section('title', 'Categories')

@section('content')
<section class="shop-page">
    <div class="container">
        <div class="shop-page-header">
            <div>
                <p class="home-kicker">Explore</p>
                <h1>Shop by category</h1>
            </div>
        </div>
        <div class="row g-3 g-lg-4">
            @php $catColors = ['#0d6063', '#dc2126', '#1a7a7e', '#c45c26', '#1e5f8a', '#6b3fa0']; @endphp
            @forelse ($categories as $category)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('shop.category', $category) }}" class="home-cat">
                        <span class="home-cat-icon {{ $category->image_url ? 'has-image' : '' }}" style="--cat-color: {{ $catColors[$loop->index % count($catColors)] }}">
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
                        <h3>No categories yet</h3>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
