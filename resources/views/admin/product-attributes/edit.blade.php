@extends('layouts.admin')

@section('title', 'Add Product Attributes')

@section('content')
    <div class="admin-welcome">
        <div>
            <h1>Edit product Attributes</h1>
            <p>Edit a Product Attributes.</p>
        </div>
        <a href="{{ route('admin.product-attributes.index') }}" class="admin-btn-outline">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl col-lg-12">
            <div class="admin-card form-card">
                <div class="form-card-head">
                    <div>
                        <h2>Product Attributes details</h2>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.product-attributes.update',$productAttribute) }}" class="admin-form">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="product_id">Product Name</label>
                            <div class="admin-input @error('product_id') is-invalid @enderror">
                                <i class="fas fa-list"></i>
                                <select id="product_id" name="product_id" required>
                                    <option value="">Select Product Attributes</option>

                                    @foreach ($products as $item)
                                        <option value="{{ $item->id }}"
                                            {{ $productAttribute->product_id  == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('product_id')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"></span>
                            @enderror

                        </div>

                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="attribute_name">Attribute Name</label>
                            <div class="admin-input @error('attribute_name') is-invalid @enderror">
                                <i class="fas fa-tag"></i>
                                <input id="price" type="text" name="attribute_name" value="{{ $productAttribute->attribute_name }}"
                                      placeholder="size,color etc" required maxlength="255" autocomplete="off">
                            </div>
                            @error('name')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"> </span>
                            @enderror
                        </div>

                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="attribute_value">Attribute Value</label>

                            <div class="admin-input @error('attribute_value') is-invalid @enderror">
                                <i class="fas fa-boxes"></i>

                                <input id="stock_quantity" type="text" name="attribute_value"
                                    value="{{ $productAttribute->attribute_value }}" placeholder="Enter Attribute Value" required
                                    min="0" autocomplete="off">
                            </div>

                            @error('attribute_value')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"></span>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <a href="{{ route('admin.product-attributes.index') }}" class="admin-btn-ghost">Cancel</a>
                            <button type="submit" class="admin-btn-solid">
                                <i class="fas fa-check me-2"></i>Update
                            </button>
                        </div>

                    </div>

                </form>
            </div>
        </div>

    </div>
@endsection


