@extends('layouts.vendor')

@section('title', 'Store profile')

@section('content')
@if (session('updated'))
    <div class="alert alert-success admin-alert">
        <strong>{{ session('updated') }}</strong> was updated successfully.
    </div>
@endif
@if (session('error'))
    <div class="alert alert-danger admin-alert">{{ session('error') }}</div>
@endif

<section class="store-profile">
    <div class="store-profile-hero">
        <div class="store-profile-hero-main">
            <div class="store-profile-logo">
                @if ($vendor->logo_url)
                    <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}">
                @else
                    <span>{{ $vendor->initials() }}</span>
                @endif
            </div>
            <div>
                <p class="admin-kicker">Your public store</p>
                <h1>{{ $vendor->name }}</h1>
                <p class="store-profile-meta">
                    <span><i class="fas fa-envelope me-2"></i>{{ $vendor->email }}</span>
                    <span><i class="fas fa-calendar me-2"></i>Joined {{ $vendor->created_at?->format('M Y') }}</span>
                </p>
            </div>
        </div>
        <div class="store-profile-hero-actions">
            <a href="{{ route('vendor.store.edit') }}" class="admin-btn-solid">
                <i class="fas fa-pen me-2"></i> Edit store
            </a>
            <a href="{{ route('shop.vendor', $vendor) }}" class="admin-btn-outline">
                <i class="fas fa-external-link-alt me-2"></i> View store
            </a>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <article class="admin-stat admin-stat-teal">
                <i class="fas fa-box-open"></i>
                <div>
                    <span>Products</span>
                    <strong>{{ $productCount }}</strong>
                </div>
            </article>
        </div>
        <div class="col-md-4">
            <article class="admin-stat admin-stat-gold">
                <i class="fas fa-cubes"></i>
                <div>
                    <span>Total stock</span>
                    <strong>{{ $stockCount }}</strong>
                </div>
            </article>
        </div>
        <div class="col-md-4">
            <article class="admin-stat admin-stat-red">
                <i class="fas fa-receipt"></i>
                <div>
                    <span>Orders</span>
                    <strong>{{ $orderCount }}</strong>
                </div>
            </article>
        </div>
    </div>

    <div class="mt-1 row g-4">
        <div class="col-lg-8">
            <div class="admin-card store-profile-card">
                <div class="admin-card-head">
                    <h2>Store details</h2>
                    <a href="{{ route('vendor.store.edit') }}" class="admin-btn-ghost">
                        <i class="fas fa-pen me-2"></i> Edit
                    </a>
                </div>
                <dl class="store-profile-list">
                    <div>
                        <dt>Store name</dt>
                        <dd>{{ $vendor->name }}</dd>
                    </div>
                    <div>
                        <dt>Account email</dt>
                        <dd>{{ $vendor->email }}</dd>
                    </div>
                    <div>
                        <dt>Member since</dt>
                        <dd>{{ $vendor->created_at?->format('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt>Store logo</dt>
                        <dd>{{ $vendor->logo_url ? 'Uploaded' : 'Not uploaded yet' }}</dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card store-profile-preview">
                <div class="admin-card-head">
                    <h2>Shopper preview</h2>
                </div>
                <div class="store-profile-preview-body">
                    <div class="store-profile-logo is-preview">
                        @if ($vendor->logo_url)
                            <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}">
                        @else
                            <span>{{ $vendor->initials() }}</span>
                        @endif
                    </div>
                    <h3>{{ $vendor->name }}</h3>
                    <p>This is how shoppers see your store on the marketplace.</p>
                    <a href="{{ route('vendor.store.edit') }}" class="admin-btn-solid w-100">
                        <i class="fas fa-image me-2"></i> Update logo
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
