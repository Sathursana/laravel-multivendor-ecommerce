@extends('layouts.frontend')

@section('title', 'PayHere Payment')

@section('content')

<section class="cart-page">
    <div class="container">
        <div class="cart-items-card">
            <div class="cart-items-head">
                <h2>Complete Payment</h2>
            </div>

            <div class="p-4">
                <p>
                    Order:
                    <strong>{{ $order->order_number }}</strong>
                </p>
                <p>
                    Amount:
                    <strong>
                        LKR. {{ number_format($amount, 2) }}
                    </strong>
                </p>

                <form
                    method="POST"
                    action="{{ $payhereUrl }}"
                >
                    <input
                        type="hidden"
                        name="merchant_id"
                        value="{{ $merchantId }}"
                    >
                    <input
                        type="hidden"
                        name="return_url"
                        value="{{ route('payhere.success', $order) }}"
                    >
                    <input
                        type="hidden"
                        name="cancel_url"
                        value="{{ route('payhere.cancel', $order) }}"
                    >
                    <input
                        type="hidden"
                        name="notify_url"
                        value="{{ route('payhere.notify') }}"
                    >
                    <input
                        type="hidden"
                        name="order_id"
                        value="{{ $payhereOrderId }}"
                    >
                    <input
                        type="hidden"
                        name="items"
                        value="Order {{ $order->order_number }}"
                    >
                    <input
                        type="hidden"
                        name="currency"
                        value="{{ $currency }}"
                    >
                    <input
                        type="hidden"
                        name="amount"
                        value="{{ number_format($amount, 2, '.', '') }}"
                    >
                    <input
                        type="hidden"
                        name="first_name"
                        value="{{ $order->shipping_name }}"
                    >
                    <input
                        type="hidden"
                        name="last_name"
                        value=""
                    >
                    <input
                        type="hidden"
                        name="email"
                        value="{{ $order->shipping_email }}"
                    >
                    <input
                        type="hidden"
                        name="phone"
                        value="{{ $order->shipping_phone }}"
                    >
                    <input
                        type="hidden"
                        name="address"
                        value="{{ $order->shipping_address }}"
                    >
                    <input
                        type="hidden"
                        name="city"
                        value="Colombo"
                    >
                    <input
                        type="hidden"
                        name="country"
                        value="Sri Lanka"
                    >
                    <input
                        type="hidden"
                        name="hash"
                        value="{{ $hash }}"
                    >
                    <button
                        type="submit"
                        class="cart-checkout-btn"
                    >
                        Pay with PayHere
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
