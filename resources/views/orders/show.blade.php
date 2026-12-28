@extends('layouts.frontend')

@section('title', 'Order '.$order->order_number)

@section('content')
<section class="shop-page">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success cart-alert">{{ session('success') }}</div>
        @endif

        <div class="shop-page-header">
            <div>
                <p class="home-kicker">Order placed</p>
                <h1>{{ $order->order_number }}</h1>
                <p>{{ $order->created_at->format('M d, Y H:i') }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="cart-continue-link">All orders</a>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="cart-items-card">
                    <div class="cart-items-head"><h2>Items</h2></div>
                    <div class="p-4">
                        @foreach ($order->items as $item)
                            <div class="gap-3 py-3 d-flex justify-content-between border-bottom">
                                <div>
                                    <strong>{{ $item->product->name ?? 'Product' }}</strong>
                                    <p class="mb-0 text-muted">{{ $item->vendor->name ?? 'Vendor' }} · Qty {{ $item->quantity }}</p>
                                    <small>Fulfillment: {{ ucfirst($item->fulfillment_status) }}</small>
                                </div>
                                <strong>Rs. {{ number_format($item->price * $item->quantity, 2) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <aside class="cart-summary">
                    <div class="cart-summary-head"><h2>Summary</h2></div>
                    <div class="cart-summary-body">
                        @if ($order->discount_amount > 0)
                            <div class="cart-summary-row">
                                <span>Discount</span>
                                <strong>- Rs. {{ number_format((float) $order->discount_amount, 2) }}</strong>
                            </div>
                        @endif
                        <div class="cart-summary-row">
                            <span>Shipping</span>
                            <strong>Rs. {{ number_format((float) ($order->shipping->shipping_cost ?? 0), 2) }}</strong>
                        </div>
                        <div class="cart-summary-row cart-summary-total">
                            <span>Total</span>
                            <strong>Rs. {{ number_format((float) $order->total_amount, 2) }}</strong>
                        </div>
                        <p><strong>Payment:</strong> {{ str_replace('_', ' ', $order->payment->payment_method ?? 'pending') }} ({{ $order->payment_status }})</p>
                        <p><strong>Ship to:</strong><br>{{ $order->shipping_name }}<br>{{ $order->shipping_phone }}<br>{{ $order->shipping_address }}</p>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
@endsection
