@extends('layouts.vendor')

@section('title', 'Vendor dashboard')

@section('content')
@if (session('error'))
    <div class="alert alert-danger admin-alert">{{ session('error') }}</div>
@endif
<div class="admin-welcome vendor-welcome">
    <div>
        <p class="admin-kicker">Vendor studio</p>
        <h1>Welcome back, {{ Auth::user()->name }}</h1>
        <p>Track your catalog, stock, and store performance from one place.</p>
    </div>
    <a href="{{ route('shop.products') }}" class="admin-btn-outline">View store</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <article class="admin-stat admin-stat-teal">
            <i class="fas fa-box-open"></i>
            <div>
                <span>My products</span>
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
            <i class="fas fa-triangle-exclamation"></i>
            <div>
                <span>Low stock</span>
                <strong>{{ $lowStockCount }}</strong>
            </div>
        </article>
    </div>
    <div class="col-md-4">
        <article class="admin-stat admin-stat-teal">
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
        <div class="admin-card">
            <div class="admin-card-head">
                <h2>Recent products</h2>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->category_name ?? '—' }}</td>
                                <td>${{ number_format((float) $product->price, 2) }}</td>
                                <td>
                                    <span class="admin-role {{ $product->stock_quantity <= 5 ? 'is-admin' : 'is-parent' }}">
                                        {{ $product->stock_quantity }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center">No products yet. Add your first item to start selling.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-head">
                <h2>Vendor Details</h2>
            </div>
            <div class="vendor-store-card">
                <div class="vendor-store-avatar">
                    @if (Auth::user()->logo_url)
                        <img src="{{ Auth::user()->logo_url }}" alt="{{ Auth::user()->name }}">
                    @else
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    @endif
                </div>
                <h3>{{ Auth::user()->name }}</h3>
                <p>{{ Auth::user()->email }}</p>
                <div class="admin-quick">
                    <a href="{{ route('vendor.orders.index') }}"><i class="fas fa-receipt"></i> Orders</a>
                    <a href="{{ route('vendor.store.show') }}"><i class="fas fa-store"></i> Store profile</a>
                    <a href="{{ route('profile.show') }}"><i class="fas fa-user"></i> Profile</a>
                    <a href="{{ route('shop.vendor', Auth::user()) }}"><i class="fas fa-store"></i> Open store</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
