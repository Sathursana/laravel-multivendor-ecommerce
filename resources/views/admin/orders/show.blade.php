@extends('layouts.admin')

@section('title', 'Order '.$order->order_number)

@section('content')
<div class="admin-welcome">
    <div>
        <h1>{{ $order->order_number }}</h1>
        <p>{{ $order->user->name }} · {{ $order->shipping_email }} · {{ $order->shipping_phone }}</p>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="admin-btn-outline">Back</a>
</div>

@if (session('updated'))
    <div class="alert alert-success admin-alert">Order {{ session('updated') }} was updated.</div>
@endif

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card table-card">
            <div class="table-card-head"><h2>Items</h2></div>
            <div class="table-responsive">
                <table class="table mb-0 align-middle admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Vendor</th>
                            <th>Qty</th>
                            <th>Line total</th>
                            <th>Fulfillment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name ?? 'Product' }}</td>
                                <td>{{ $item->vendor->name ?? '—' }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                                <td>{{ ucfirst($item->fulfillment_status) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="admin-card form-card">
            <h2>Update status</h2>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="admin-form mt-3">
                @csrf
                @method('PUT')
                <div class="admin-field">
                    <label>Payment status</label>
                    <div class="admin-input">
                        <select name="payment_status">
                            @foreach (['pending', 'paid', 'failed'] as $status)
                                <option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="admin-field">
                    <label>Shipment status</label>
                    <div class="admin-input">
                        <select name="shipment_status">
                            @foreach (['pending', 'processing', 'shipped', 'delivered'] as $status)
                                <option value="{{ $status }}" @selected($order->shipment_status === $status)>{{ ucfirst($status) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <p class="admin-field-hint">{{ $order->shipping_address }}</p>
                <button class="admin-btn-solid" type="submit">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection
