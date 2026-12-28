@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="admin-welcome">
    <div>
        <h1>Orders</h1>
        <p>All customer purchases across the marketplace.</p>
    </div>
</div>

@if (session('updated'))
    <div class="alert alert-success admin-alert">Order {{ session('updated') }} was updated.</div>
@endif

<div class="admin-card table-card">
    <div class="table-card-head"><h2>All orders</h2></div>
    @if ($orders->isEmpty())
        <div class="table-empty">
            <h3>No orders yet</h3>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0 align-middle admin-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Shipment</th>
                        <th>Date</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><strong>{{ $order->order_number }}</strong></td>
                            <td>{{ $order->user->name }}</td>
                            <td>Rs. {{ number_format((float) $order->total_amount, 2) }}</td>
                            <td>{{ ucfirst($order->payment_status) }}</td>
                            <td>{{ ucfirst($order->shipment_status) }}</td>
                            <td>{{ $order->created_at->format('M d, Y') }}</td>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="action-btn action-edit"><i class="fas fa-eye"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
