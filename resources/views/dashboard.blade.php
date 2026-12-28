@extends('layouts.frontend')

@section('title', 'My dashboard')

@section('content')
<section class="user-dash">
    <div class="container">
        <div class="user-dash-hero">
            <div>
                <p class="mb-2 home-kicker">Welcome back</p>
                <h1>Hello, {{ Auth::user()->name }}</h1>
                <p>Track orders, manage your profile, and keep shopping from trusted vendors.</p>
            </div>
            <a href="{{ route('shop.products') }}" class="home-btn home-btn-accent">Continue shopping</a>
        </div>

        <div class="mt-1 row g-4">
            <div class="col-md-4">
                <article class="user-stat">
                    <i class="fa-solid fa-box-open"></i>
                    <div>
                        <h3>{{ $orderCount }}</h3>
                        <p>Orders</p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="user-stat">
                    <i class="fa-regular fa-heart"></i>
                    <div>
                        <h3>{{ $wishlistCount }}</h3>
                        <p>Wishlist items</p>
                    </div>
                </article>
            </div>
            <div class="col-md-4">
                <article class="user-stat">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <div>
                        <h3>{{ $cartCount }}</h3>
                        <p>Cart items</p>
                    </div>
                </article>
            </div>
        </div>

        <div class="mt-1 row g-4">
            <div class="col-lg-8">
                <div class="user-panel">
                    <h2>Recent orders</h2>
                    @forelse ($recentOrders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="mb-2 user-action">
                            <i class="fa-solid fa-receipt"></i>
                            <span>{{ $order->order_number }} · LKR. {{ number_format((float) $order->total_amount, 2) }}</span>
                        </a>
                    @empty
                        <p class="mb-3 text-muted">No orders yet. Browse products and checkout when you are ready.</p>
                    @endforelse
                    <div class="mt-1 row g-3">
                        <div class="col-sm-6">
                            <a class="user-action" href="{{ route('orders.index') }}">
                                <i class="fa-solid fa-box"></i>
                                <span>All orders</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="user-action" href="{{ route('shop.products') }}">
                                <i class="fa-solid fa-store"></i>
                                <span>Browse products</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="user-action" href="{{ route('cart.index') }}">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>View cart</span>
                            </a>
                        </div>
                        <div class="col-sm-6">
                            <a class="user-action" href="{{ route('profile.show') }}">
                                <i class="fa-regular fa-user"></i>
                                <span>My profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="user-panel">
                    <h2>Account</h2>
                    <p class="mb-2"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="home-btn home-btn-accent w-100">Log out</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
