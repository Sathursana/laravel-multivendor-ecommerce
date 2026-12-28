@extends('layouts.admin')

@section('title', 'Edit Coupon')

@section('content')

    <div class="admin-welcome">

        <div>
            <h1>Edit Coupon</h1>
            <p>Edit a promotional code for customers.</p>
        </div>

        <a href="{{ route('admin.discounts.index') }}" class="admin-btn-outline">
            <i class="fas fa-arrow-left me-2"></i>
            Back
        </a>

    </div>


    <div class="row g-4">
        <div class="col-xl-12 col-lg-12">
            <div class="admin-card form-card">
                <div class="form-card-head">
                    <div>
                        <h2>Discount Details</h2>
                        <p class="mb-0">
                            Edit the discount information below.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.discounts.update', $discount) }}" method="POST" class="admin-form"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 col-sm-12">
                            {{-- Coupon Code --}}
                            <div class="admin-field">
                                <label for="code">
                                    Coupon Code
                                    <span class="text-danger">*</span>
                                </label>

                                <div class="coupon-code-row admin-input">
                                    <input type="text" name="code" id="code" value="{{ $discount->code }}"
                                        placeholder="WELCOME10" required>
                                    <button type="button" id="generateCoupon" class="admin-btn-solid">
                                        <i class="fas fa-wand-magic-sparkles"></i>
                                        Generate
                                    </button>
                                </div>

                                @error('code')
                                    <span class="admin-field-error">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">

                        </div>

                        <div class="col-md-6 col-sm-12">
                            {{-- Type --}}
                            <div class="admin-field">
                                <label for="discount_type">
                                    Discount Type
                                </label>
                                <div class="admin-input">
                                    <select name="discount_type" id="discount_type" required>
                                        <option value="">
                                            Select Type
                                        </option>
                                        <option value="percentage"
                                            {{  $discount->discount_type === 'percentage' ? 'selected' : '' }}>
                                            Percentage
                                        </option>
                                        <option value="fixed"
                                            {{ $discount->discount_type === 'fixed' ? 'selected' : '' }}>
                                            Fixed Amount
                                        </option>
                                    </select>
                                </div>



                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            {{-- Value --}}
                            <div class="admin-field">
                                <label for="discount_value">
                                    Discount Value
                                </label>

                                <div class="coupon-code-row admin-input">
                                    <input type="number" name="discount_value" id="discount_value"
                                        value="{{ $discount->discount_value }}" min="0.01" step="0.01" placeholder="10"
                                        required>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="minimum_order_amount">
                                    Minimum Order Amount
                                </label>

                                <div class="coupon-code-row admin-input">
                                    <input type="number" name="minimum_order_amount" id="minimum_order_amount"
                                        value="{{ $discount->minimum_order_amount }}" min="0" step="0.01"
                                        placeholder="5000">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="maximum_discount">
                                    Maximum Discount
                                </label>
                                <div class="coupon-code-row admin-input">
                                    <input type="number" name="maximum_discount" id="maximum_discount"
                                        value="{{ $discount->maximum_discount }}" min="0" step="0.01"
                                        placeholder="1500">
                                </div>
                            </div>

                        </div>

                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="starts_at">
                                    Start Date
                                </label>

                                <div class="coupon-code-row admin-input">
                                    <input type="datetime-local" name="starts_at" id="starts_at"
                                        value="{{ $discount->starts_at }}">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-12">
                            <div class="admin-field">
                                <label for="expires_at">
                                    Expiry Date
                                </label>

                                <div class="coupon-code-row admin-input">
                                    <input type="datetime-local" name="expires_at" id="expires_at"
                                        value="{{ $discount->expires_at }}">
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 col-md-6 col-sm-12">
                            {{-- Active --}}
                            <div class="admin-field">
                                <label class="form-check">
                                    <input type="checkbox" name="is_active" value="1" class="form-check-input"
                                        {{ old('is_active', $discount->is_active ) ? 'checked' : '' }}>

                                    <span class="form-check-label">
                                        Active Coupon
                                    </span>
                                </label>
                            </div>
                        </div>
                    </div>


                    <div class="form-actions">
                        <a href="{{ route('admin.discounts.index') }}" class="admin-btn-ghost">
                            Cancel
                        </a>

                        <button type="submit" class="admin-btn-solid">
                            <i class="fas fa-check me-2"></i>
                            Update Coupon
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection


@push('scripts')
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const generateButton =
                    document.getElementById(
                        'generateCoupon'
                    );

                const codeInput =
                    document.getElementById('code');


                generateButton.addEventListener(
                    'click',
                    function() {

                        const characters =
                            'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

                        let randomCode = '';

                        for (let i = 0; i < 7; i++) {

                            randomCode +=
                                characters.charAt(
                                    Math.floor(
                                        Math.random() *
                                        characters.length
                                    )
                                );
                        }

                        codeInput.value =
                            'SHOP-' + randomCode;

                    }
                );

            }
        );
    </script>
@endpush
