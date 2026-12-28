@extends('layouts.vendor')

@section('title', 'Orders')

@section('content')
<div class="admin-welcome vendor-welcome">
    <div>
        <h1>My orders</h1>
        <p>Orders that include your products. Update fulfillment as you ship.</p>
    </div>
</div>

@if (session('updated'))
    <div class="alert alert-success admin-alert">Fulfillment updated for {{ session('updated') }}.</div>
@endif

<div class="admin-card table-card">
    <div class="table-card-head"><h2>Incoming orders</h2></div>
    @if ($orders->isEmpty())
        <div class="table-empty">
            <h3>No orders yet</h3>
            <p>When a customer buys your product, it will appear here.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0 align-middle admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Your items</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->items->count() }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td><a href="{{ route('vendor.orders.show', $order) }}" class="action-btn action-edit"><i class="fas fa-eye"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
