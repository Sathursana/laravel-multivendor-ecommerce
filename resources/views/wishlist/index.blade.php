@extends('layouts.frontend')

@section('title', 'My Wishlist')

@section('content')

<section class="wishlist-page">
    <div class="container">
        {{-- Breadcrumb --}}
        <div class="wishlist-breadcrumb">
            <a href="{{ route('home') }}">
                Home
            </a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>
                Wishlist
            </span>
        </div>


        {{-- Page Header --}}
        <div class="wishlist-header">

            <div class="wishlist-heart">

                <i class="fa-regular fa-heart"></i>

            </div>

            <span class="wishlist-kicker">
                Saved for later
            </span>

            <h1>
                My Wishlist
            </h1>

            <p>
                Keep track of products you love and add them
                to your cart whenever you're ready.
            </p>

        </div>


        {{-- Messages --}}
        @if(session('success'))

            <div class="alert alert-success wishlist-alert">

                <i class="fa-solid fa-circle-check me-2"></i>

                {{ session('success') }}

            </div>

        @endif


        @if(session('info'))

            <div class="alert alert-info wishlist-alert">

                <i class="fa-solid fa-circle-info me-2"></i>

                {{ session('info') }}

            </div>

        @endif


        @if(session('error'))

            <div class="alert alert-danger wishlist-alert">

                <i class="fa-solid fa-circle-exclamation me-2"></i>

                {{ session('error') }}

            </div>

        @endif



        @if($wishlist && $wishlist->items->count())


            {{-- Wishlist Top --}}
            <div class="wishlist-topbar">

                <div>

                    <h2>
                        Saved Products
                    </h2>

                    <p>
                        {{ $wishlist->items->count() }}
                        {{ Str::plural(
                            'product',
                            $wishlist->items->count()
                        ) }}
                    </p>

                </div>


                <form
                    action="{{ route('wishlist.clear') }}"
                    method="POST"
                >

                    @csrf
                    @method('DELETE')


                    <button
                        type="submit"
                        class="wishlist-clear-btn"
                        onclick="return confirm(
                            'Are you sure you want to clear your wishlist?'
                        )"
                    >

                        <i class="fa-solid fa-trash-can"></i>

                        Clear Wishlist

                    </button>

                </form>

            </div>


            {{-- Desktop / Tablet Table --}}
            <div class="wishlist-table-card">

                <div class="table-responsive">

                    <table class="wishlist-table">

                        <thead>

                            <tr>

                                <th>
                                    Product
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Stock Status
                                </th>

                                <th>
                                    Added Date
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($wishlist->items as $item)

                                @php

                                    $product =
                                        $item->product;

                                @endphp


                                <tr>


                                    {{-- Product --}}
                                    <td>

                                        <div class="wishlist-product">

                                            {{-- Remove --}}
                                            <form
                                                action="{{ route(
                                                    'wishlist.destroy',
                                                    $item
                                                ) }}"
                                                method="POST"
                                            >

                                                @csrf
                                                @method('DELETE')


                                                <button
                                                    type="submit"
                                                    class="wishlist-remove-btn"
                                                    aria-label="Remove {{ $product->name }}"
                                                    title="Remove"
                                                >

                                                    <i class="fa-solid fa-xmark"></i>

                                                </button>

                                            </form>


                                            {{-- Image --}}
                                            <div class="wishlist-product-image">

                                                @if($product->image_url)

                                                    <img
                                                        src="{{ $product->image_url }}"
                                                        alt="{{ $product->name }}"
                                                    >

                                                @else

                                                    <div class="wishlist-image-placeholder">

                                                        <i class="fa-solid fa-image"></i>

                                                    </div>

                                                @endif

                                            </div>


                                            {{-- Info --}}
                                            <div class="wishlist-product-info">

                                                <span class="wishlist-vendor">

                                                    {{ $product->user?->name
                                                        ?? 'Marketplace'
                                                    }}

                                                </span>

                                                <h3>
                                                    {{ $product->name }}
                                                </h3>

                                                <p>

                                                    {{ $product->category?->category_name
                                                        ?? 'Product'
                                                    }}

                                                </p>

                                            </div>

                                        </div>

                                    </td>



                                    {{-- Price --}}
                                    <td>

                                        <strong class="wishlist-price">

                                            Rs.
                                            {{ number_format(
                                                (float) $product->price,
                                                2
                                            ) }}

                                        </strong>

                                    </td>



                                    {{-- Stock --}}
                                    <td>

                                        @if($product->stock_quantity > 0)

                                            <span class="wishlist-stock in-stock">

                                                <i class="fa-solid fa-circle-check"></i>

                                                In Stock

                                            </span>

                                        @else

                                            <span class="wishlist-stock out-stock">

                                                <i class="fa-solid fa-circle-xmark"></i>

                                                Out of Stock

                                            </span>

                                        @endif

                                    </td>



                                    {{-- Added Date --}}
                                    <td>

                                        <span class="wishlist-date">

                                            {{ $item->created_at?->format(
                                                'M d, Y'
                                            ) }}

                                        </span>

                                    </td>



                                    {{-- Cart Action --}}
                                    <td>

                                        @if($product->stock_quantity > 0)

                                            @if(
                                                $product->user_id
                                                === auth()->id()
                                            )

                                                <button
                                                    type="button"
                                                    class="wishlist-own-product"
                                                    disabled
                                                >

                                                    Own Product

                                                </button>

                                            @else

                                                <form
                                                    action="{{ route(
                                                        'cart.store',
                                                        $product
                                                    ) }}"
                                                    method="POST"
                                                >

                                                    @csrf


                                                    <input
                                                        type="hidden"
                                                        name="quantity"
                                                        value="1"
                                                    >


                                                    <button
                                                        type="submit"
                                                        class="wishlist-cart-btn"
                                                    >

                                                        <i class="fa-solid fa-bag-shopping"></i>

                                                        Add to Cart

                                                    </button>

                                                </form>

                                            @endif

                                        @else

                                            <button
                                                type="button"
                                                class="wishlist-cart-btn disabled"
                                                disabled
                                            >

                                                Out of Stock

                                            </button>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>


        @else


            {{-- Empty Wishlist --}}
            <div class="wishlist-empty">

                <div class="wishlist-empty-icon">

                    <i class="fa-regular fa-heart"></i>

                </div>


                <span>
                    Your favourites
                </span>


                <h2>
                    Your wishlist is empty
                </h2>


                <p>
                    Save products you love and they'll appear here
                    so you can easily find them later.
                </p>


                <a
                    href="{{ route('home') }}"
                    class="wishlist-shop-btn"
                >

                    <i class="fa-solid fa-store"></i>

                    Start Shopping

                </a>

            </div>


        @endif

    </div>

</section>

@endsection
