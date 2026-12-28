@extends('layouts.frontend')

@section('title', 'Checkout')

@section('content')
    <section class="cart-page">
        <div class="container">
            <div class="cart-page-header">
                <div>
                    <span class="cart-eyebrow"><i class="fa-solid fa-lock"></i> Secure checkout</span>
                    <h1>Checkout</h1>
                    <p>Enter delivery details and place your order.</p>
                </div>
                <a href="{{ route('cart.index') }}" class="cart-continue-link">
                    <i class="fa-solid fa-arrow-left"></i> Back to cart
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger cart-alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" class="row g-4">
                @csrf
                <div class="col-lg-8">
                    <div class="mb-4 cart-items-card">
                        <div class="cart-items-head">
                            <h2>Shipping details</h2>
                        </div>
                        <div class="p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Full name</label>
                                    <input class="form-control" type="text" name="shipping_name"
                                        value="{{ old('shipping_name', $user->name) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Email</label>
                                    <input class="form-control" type="email" name="shipping_email"
                                        value="{{ old('shipping_email', $user->email) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Phone</label>
                                    <input class="form-control" type="text" name="shipping_phone"
                                        value="{{ old('shipping_phone') }}" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold">Delivery address</label>
                                    <textarea class="form-control" name="shipping_address" rows="3" required>{{ old('shipping_address') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4 cart-items-card">
                        <div class="cart-items-head">
                            <h2>Shipping method</h2>
                        </div>
                        <div class="gap-3 p-4 d-grid">
                            @forelse ($shippingRates as $rate)
                                <label class="shop-choice">
                                    <input type="radio" name="shipping_method" value="{{ $rate->method }}"
                                        data-cost="{{ $rate->costForSubtotal($subtotal) }}"
                                        {{ old('shipping_method', $shippingRates->first()->method) === $rate->method ? 'checked' : '' }}>
                                    <span>
                                        <strong>{{ $rate->name }}</strong>
                                        <small>{{ $rate->labelForSubtotal($subtotal) }}</small>
                                    </span>
                                </label>
                            @empty
                                <label class="shop-choice">
                                    <input type="radio" name="shipping_method" value="standard"
                                        data-cost="{{ $subtotal >= 5000 ? 0 : 250 }}"
                                        {{ old('shipping_method', 'standard') === 'standard' ? 'checked' : '' }}>
                                    <span>
                                        <strong>Standard</strong>
                                        <small>{{ $subtotal >= 5000 ? 'Free' : 'Rs. 250.00' }}</small>
                                    </span>
                                </label>
                                <label class="shop-choice">
                                    <input type="radio" name="shipping_method" value="express" data-cost="500"
                                        {{ old('shipping_method') === 'express' ? 'checked' : '' }}>
                                    <span>
                                        <strong>Express</strong>
                                        <small>Rs. 500.00</small>
                                    </span>
                                </label>
                            @endforelse
                        </div>
                    </div>

                    <div class="cart-items-card">

                        <div class="cart-items-head">
                            <h2>Payment method</h2>
                        </div>

                        <div class="gap-3 p-4 d-grid">

                            {{-- Cash On Delivery --}}
                            <label class="shop-choice payment-choice">

                                <input type="radio" name="payment_method" value="cash_on_delivery"
                                    {{ old('payment_method', 'cash_on_delivery') === 'cash_on_delivery' ? 'checked' : '' }}>

                                <span class="payment-choice-content">

                                    <span class="payment-choice-icon">
                                        <i class="fa-solid fa-money-bill-wave"></i>
                                    </span>

                                    <span>
                                        <strong>Cash on delivery</strong>

                                        <small>
                                            Pay when your order arrives.
                                        </small>
                                    </span>

                                </span>

                            </label>


                            {{-- Bank Transfer --}}
                            <label class="shop-choice payment-choice">

                                <input type="radio" name="payment_method" value="bank_transfer"
                                    {{ old('payment_method') === 'bank_transfer' ? 'checked' : '' }}>

                                <span class="payment-choice-content">

                                    <span class="payment-choice-icon">
                                        <i class="fa-solid fa-building-columns"></i>
                                    </span>

                                    <span>
                                        <strong>Bank transfer</strong>

                                        <small>
                                            Pay by transfer. Admin will confirm your payment.
                                        </small>
                                    </span>

                                </span>

                            </label>


                            {{-- PayHere --}}
                            <label class="shop-choice payment-choice">

                                <input type="radio" name="payment_method" value="payhere"
                                    {{ old('payment_method') === 'payhere' ? 'checked' : '' }}>

                                <span class="payment-choice-content">

                                    <span class="payment-choice-icon">
                                        <i class="fa-solid fa-credit-card"></i>
                                    </span>

                                    <span>
                                        <strong>PayHere Online Payment</strong>

                                        <small>
                                            Pay securely online using PayHere.
                                        </small>
                                    </span>

                                </span>

                            </label>

                        </div>

                    </div>
                </div>

                <div class="col-lg-4">
                    <aside class="cart-summary">
                        <div class="cart-summary-head">
                            <h2>Order summary</h2>
                        </div>
                        <div class="cart-summary-body">
                            @foreach ($cart->items as $item)
                                <div class="cart-summary-row">
                                    <span>{{ $item->product->name }} × {{ $item->quantity }}</span>
                                    <strong>Rs. {{ number_format($item->product->price * $item->quantity, 2) }}</strong>
                                </div>
                            @endforeach
                            <div class="cart-summary-divider"></div>
                            <div class="cart-summary-row">
                                <span>Subtotal</span>
                                <strong>Rs. {{ number_format($subtotal, 2) }}</strong>
                            </div>
                            @if ($discountAmount > 0)
                                <div class="cart-summary-row cart-discount-row">
                                    <span>Discount</span>
                                    <strong>- Rs. {{ number_format($discountAmount, 2) }}</strong>
                                </div>
                            @endif
                            <div class="cart-summary-row">
                                <span>Shipping</span>
                                <strong id="checkoutShippingAmount">Rs. 0.00</strong>
                            </div>
                            <div class="cart-summary-row">
                                <span>Total</span>
                                <strong id="checkoutTotalAmount">Rs.
                                    {{ number_format($subtotal - $discountAmount, 2) }}</strong>
                            </div>
                            <button type="submit" class="mt-3 cart-checkout-btn" id="checkoutSubmitBtn">
                                <span id="checkoutSubmitText">
                                    Place order
                                </span>

                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </div>
                    </aside>
                </div>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    {{-- <script>
    document.addEventListener('DOMContentLoaded', function () {
        const subtotal = {{ (float) $subtotal }};
        const discount = {{ (float) $discountAmount }};
        const shippingEl = document.getElementById('checkoutShippingAmount');
        const totalEl = document.getElementById('checkoutTotalAmount');
        const methodInputs = document.querySelectorAll('input[name="shipping_method"]');

        function formatMoney(amount) {
            return 'Rs. ' + Number(amount).toLocaleString('en-LK', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        function updateTotals() {
            const selected = document.querySelector('input[name="shipping_method"]:checked');
            const shipping = selected ? parseFloat(selected.dataset.cost || '0') : 0;
            const total = Math.max(0, subtotal - discount + shipping);

            if (shippingEl) {
                shippingEl.textContent = shipping > 0 ? formatMoney(shipping) : 'Free';
            }
            if (totalEl) {
                totalEl.textContent = formatMoney(total);
            }
        }

        methodInputs.forEach(function (input) {
            input.addEventListener('change', updateTotals);
        });

        updateTotals();
    });
</script> --}}

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {
                const subtotal =
                    {{ (float) $subtotal }};
                const discount =
                    {{ (float) $discountAmount }};
                const shippingEl =
                    document.getElementById(
                        'checkoutShippingAmount'
                    );
                const totalEl =
                    document.getElementById(
                        'checkoutTotalAmount'
                    );
                const methodInputs =
                    document.querySelectorAll(
                        'input[name="shipping_method"]'
                    );
                const paymentInputs =
                    document.querySelectorAll(
                        'input[name="payment_method"]'
                    );
                const submitText =
                    document.getElementById(
                        'checkoutSubmitText'
                    );
                function formatMoney(amount) {
                    return 'Rs. ' +
                        Number(amount).toLocaleString(
                            'en-LK', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            }
                        );
                }
                function updateTotals() {
                    const selected =
                        document.querySelector(
                            'input[name="shipping_method"]:checked'
                        );
                    const shipping =
                        selected ?
                        parseFloat(
                            selected.dataset.cost || '0'
                        ) :
                        0;
                    const total =
                        Math.max(
                            0,
                            subtotal -
                            discount +
                            shipping
                        );
                    if (shippingEl) {
                        shippingEl.textContent =
                            shipping > 0 ?
                            formatMoney(shipping) :
                            'Free';
                    }

                    if (totalEl) {
                        totalEl.textContent =
                            formatMoney(total);
                    }
                }

                function updatePaymentButton() {
                    const selectedPayment =
                        document.querySelector(
                            'input[name="payment_method"]:checked'
                        );

                    if (
                        !selectedPayment ||
                        !submitText
                    ) {
                        return;
                    }
                    if (
                        selectedPayment.value ===
                        'payhere'
                    ) {
                        submitText.textContent =
                            'Continue to PayHere';
                    } else if (
                        selectedPayment.value ===
                        'bank_transfer'
                    ) {
                        submitText.textContent =
                            'Place bank transfer order';
                    } else {
                        submitText.textContent =
                            'Place order';
                    }
                }

                methodInputs.forEach(
                    function(input) {
                        input.addEventListener(
                            'change',
                            updateTotals
                        );
                    }
                );

                paymentInputs.forEach(
                    function(input) {
                        input.addEventListener(
                            'change',
                            updatePaymentButton
                        );
                    }
                );

                updateTotals();
                updatePaymentButton();
            }
        );
    </script>
@endpush
