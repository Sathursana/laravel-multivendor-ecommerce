@extends('layouts.vendor')

@section('title', 'Order '.$order->order_number)

@section('content')
<div class="admin-welcome vendor-welcome">
    <div>
        <h1>{{ $order->order_number }}</h1>
        <p>Customer: {{ $order->user->name }} · {{ $order->shipping_address }}</p>
    </div>
    <a href="{{ route('vendor.orders.index') }}" class="admin-btn-outline">Back</a>
</div>

@if (session('updated'))
    <div class="alert alert-success admin-alert">Updated {{ session('updated') }}.</div>
@endif

<div class="admin-card table-card">
    <div class="table-card-head"><h2>Your items in this order</h2></div>
    <div class="table-responsive">
        <table class="table mb-0 align-middle admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Update</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item->product->name ?? 'Product' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                        <td>{{ ucfirst($item->fulfillment_status) }}</td>
                        <td>
                            <form method="POST" action="{{ route('vendor.orders.update', $item) }}" class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                <select name="fulfillment_status" class="form-select form-select-sm">
                                    @foreach (['pending', 'processing', 'shipped', 'delivered'] as $status)
                                        <option value="{{ $status }}" @selected($item->fulfillment_status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                                <button class="admin-btn-solid" type="submit">Save</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
