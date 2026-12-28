@extends('layouts.frontend')

@section('title', 'My profile')

@section('content')
<section class="profile-page">
    <div class="container">
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success cart-alert">Profile updated successfully.</div>
        @endif
        @if (session('status') === 'password-updated')
            <div class="alert alert-success cart-alert">Password updated successfully.</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger cart-alert">{{ session('error') }}</div>
        @endif

        <div class="profile-hero">
            <div class="profile-hero-main">
                <div class="profile-avatar">
                    @if ($user->logo_url)
                        <img src="{{ $user->logo_url }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ $user->initials() }}</span>
                    @endif
                </div>
                <div>
                    <p class="home-kicker">Account</p>
                    <h1>{{ $user->name }}</h1>
                    <p class="profile-hero-meta">
                        <span><i class="fa-regular fa-envelope me-2"></i>{{ $user->email }}</span>
                        <span class="profile-role">{{ ucfirst($user->role?->name ?? 'member') }}</span>
                    </p>
                </div>
            </div>
            <a href="{{ route('profile.edit') }}" class="home-btn home-btn-accent">
                <i class="fa-solid fa-pen me-2"></i> Edit profile
            </a>
        </div>

        @if ($user->canShop())
            <div class="row g-4">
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
        @endif

        <div class="row g-4 mt-1">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="profile-card-head">
                        <div>
                            <h2>Profile details</h2>
                            <p>This is how your account appears in the marketplace.</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="profile-edit-link">
                            <i class="fa-solid fa-pen me-2"></i> Edit
                        </a>
                    </div>
                    <dl class="profile-list">
                        <div>
                            <dt>Full name</dt>
                            <dd>{{ $user->name }}</dd>
                        </div>
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $user->email }}</dd>
                        </div>
                        <div>
                            <dt>Role</dt>
                            <dd>{{ ucfirst($user->role?->name ?? 'member') }}</dd>
                        </div>
                        <div>
                            <dt>Member since</dt>
                            <dd>{{ $user->created_at?->format('d M Y') }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="profile-card profile-side">
                    <h2>Quick actions</h2>
                    @if ($user->canShop())
                        <a class="user-action" href="{{ route('orders.index') }}">
                            <i class="fa-solid fa-box"></i>
                            <span>My orders</span>
                        </a>
                        <a class="user-action" href="{{ route('wishlist.index') }}">
                            <i class="fa-regular fa-heart"></i>
                            <span>Wishlist</span>
                        </a>
                        <a class="user-action" href="{{ route('cart.index') }}">
                            <i class="fa-solid fa-bag-shopping"></i>
                            <span>Cart</span>
                        </a>
                    @endif
                    @if ($user->isVendor())
                        <a class="user-action" href="{{ route('vendor.store.show') }}">
                            <i class="fa-solid fa-store"></i>
                            <span>Store profile</span>
                        </a>
                    @endif
                    <a class="user-action" href="{{ $user->homeUrl() }}">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                    <a class="user-action" href="{{ route('profile.edit') }}">
                        <i class="fa-regular fa-user"></i>
                        <span>Edit profile</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
