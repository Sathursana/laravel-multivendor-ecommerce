@extends('layouts.vendor')

@section('title', 'Add Product')

@section('content')
    <div class="admin-welcome vendor-welcome">
        <div>
            <h1>Edit product</h1>
            <p>Edit the Product.</p>
        </div>
        <a href="{{ route('vendor.products.index') }}" class="admin-btn-outline">
            <i class="fas fa-arrow-left me-2"></i> Back
        </a>
    </div>

    <div class="row g-4">
        <div class="col-xl col-lg-12">
            <div class="admin-card form-card">
                <div class="form-card-head">
                    <div>
                        <h2>Product details</h2>
                    </div>
                </div>

                <form method="POST" action="{{ route('vendor.products.update', $product) }}" class="admin-form" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="name">Product name</label>
                            <div class="admin-input @error('name') is-invalid @enderror">
                                <i class="fas fa-tag"></i>
                                <input id="name" type="text" name="name" value="{{ $product->name }}"
                                    placeholder="Product name" required maxlength="255" autocomplete="off">
                            </div>
                            @error('name')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint">Use a short, shopper-friendly name.</span>
                            @enderror
                        </div>

                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="price">Price</label>
                            <div class="admin-input @error('price') is-invalid @enderror">
                                <i class="fas fa-tag"></i>
                                <input id="price" type="number" name="price" value="{{ $product->price }}"
                                    placeholder="Product price" required maxlength="255" autocomplete="off">
                            </div>
                            @error('name')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"> </span>
                            @enderror
                        </div>


                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="category_id">Category</label>
                            <div class="admin-input @error('category_id') is-invalid @enderror">
                                <i class="fas fa-list"></i>
                                <select id="category_id" name="category_id" required>
                                    <option value="">Select Category</option>

                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}"
                                            {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->category_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            @error('category_id')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"></span>
                            @enderror

                        </div>


                        <div class="admin-field col-md-6 col-sm-12">
                            <label for="stock_quantity">Stock Quantity</label>

                            <div class="admin-input @error('stock_quantity') is-invalid @enderror">
                                <i class="fas fa-boxes"></i>

                                <input id="stock_quantity" type="number" name="stock_quantity"
                                    value="{{ $product->stock_quantity }}" placeholder="Enter stock quantity" required
                                    min="0" autocomplete="off">
                            </div>

                            @error('stock_quantity')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint"></span>
                            @enderror
                        </div>

                        <div class="admin-field col-md-6 col-sm-12">

                            <label for="description">Description</label>

                            <div class="admin-input admin-textarea @error('description') is-invalid @enderror">
                                <textarea id="description" name="description" placeholder=" description" maxlength="1000" rows="5"
                                    required>{{ $product->description }}</textarea>

                            </div>

                            @error('description')
                                <span class="admin-field-error">{{ $message }}</span>
                            @else
                                <span class="admin-field-hint">
                                   Maximum 255 characters.
                                </span>
                            @enderror

                        </div>
                        @include('partials.image-upload-field', [
                            'name' => 'image',
                            'label' => 'Product image',
                            'current' => $product->image_url,
                            'required' => ! $product->image,
                            'hint' => $product->image
                                ? 'Leave empty to keep the current image. New files must be JPEG, JPG, PNG, or WEBP.'
                                : 'Required. JPEG, JPG, PNG, or WEBP only. Max 2MB.',
                        ])
                        <div class="form-actions">
                            <a href="{{ route('vendor.products.index') }}" class="admin-btn-ghost">Cancel</a>
                            <button type="submit" class="admin-btn-solid">
                                <i class="fas fa-check me-2"></i> Update
                            </button>
                        </div>

                    </div>

                </form>
            </div>
        </div>

    </div>
@endsection


