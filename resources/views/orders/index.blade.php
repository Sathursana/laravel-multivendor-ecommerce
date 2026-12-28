@extends('layouts.frontend')

@section('title', 'My orders')

@section('content')
<section class="shop-page">
    <div class="container">
        <div class="shop-page-header">
            <div>
                <p class="home-kicker">Account</p>
                <h1>My orders</h1>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success cart-alert">{{ session('success') }}</div>
        @endif

        @forelse ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="order-row">
                <div>
                    <strong>{{ $order->order_number }}</strong>
                    <p>{{ $order->created_at->format('M d, Y') }} · {{ $order->items->count() }} items</p>
                </div>
                <div class="text-end">
                    <strong>LKR. {{ number_format((float) $order->total_amount, 2) }}</strong>
                    <p class="mb-0">{{ ucfirst($order->payment_status) }} · {{ ucfirst($order->shipment_status) }}</p>
                </div>
            </a>
        @empty
            <div class="home-empty">
                <h3>No orders yet</h3>
                <p>When you purchase a product, it will show up here.</p>
                <a href="{{ route('shop.products') }}" class="mt-3 home-btn home-btn-accent">Browse products</a>
            </div>
        @endforelse
    </div>
</section>
@endsection
