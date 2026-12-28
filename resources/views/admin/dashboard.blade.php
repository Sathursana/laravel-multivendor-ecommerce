@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@if (session('error'))
    <div class="alert alert-danger admin-alert">{{ session('error') }}</div>
@endif
<div class="admin-welcome">
    <div>
        <p class="admin-kicker">Control panel</p>
        <h1>Welcome back, {{ Auth::user()->name }}</h1>
        <p>Manage catalog, vendors, and marketplace performance from one place.</p>
    </div>
    <a href="{{ route('home') }}" class="admin-btn-outline">View store</a>
</div>

<div class="row g-4">
    <div class="col-md-4">
        <article class="admin-stat admin-stat-teal">
            <i class="fas fa-users"></i>
            <div>
                <span>Users</span>
                <strong>{{ $userCount }}</strong>
            </div>
        </article>
    </div>
    <div class="col-md-4">
        <article class="admin-stat admin-stat-red">
            <i class="fas fa-box-open"></i>
            <div>
                <span>Products</span>
                <strong>{{ $productCount }}</strong>
            </div>
        </article>
    </div>
    <div class="col-md-4">
        <article class="admin-stat admin-stat-gold">
            <i class="fas fa-layer-group"></i>
            <div>
                <span>Categories</span>
                <strong>{{ $categoryCount }}</strong>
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
                <h2>Recent users</h2>
            </div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle admin-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentUsers as $member)
                            <tr>
                                <td>{{ $member->name }}</td>
                                <td>{{ $member->email }}</td>
                                <td>
                                    <span class="admin-role {{ $member->isAdmin() ? 'is-admin' : '' }}">
                                        {{ $member->role->name ?? 'user' }}
                                    </span>
                                </td>
                                <td>{{ $member->created_at?->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-4 text-center">No users yet.</td>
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
                <h2>Quick links</h2>
            </div>
            <div class="admin-quick">
                <a href="{{ url('admin/categories/create') }}"><i class="fas fa-plus"></i> Add category</a>
                <a href="{{ url('admin/products/create') }}"><i class="fas fa-plus"></i> Add product</a>
                <a href="{{ route('admin.shipping.edit') }}"><i class="fas fa-truck"></i> Shipping amounts</a>
                <a href="{{ route('home') }}"><i class="fas fa-store"></i> Open store</a>
            </div>
        </div>
    </div>
</div>
@endsection
