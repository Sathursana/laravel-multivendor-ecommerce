@extends('layouts.vendor')

@section('title', 'Edit store profile')

@section('content')
<div class="admin-welcome vendor-welcome">
    <div>
        <p class="admin-kicker">Store profile</p>
        <h1>Edit store</h1>
        <p>Update the name and logo shoppers see on your public storefront.</p>
    </div>
    <a href="{{ route('vendor.store.show') }}" class="admin-btn-outline">
        <i class="fas fa-arrow-left me-2"></i> Back to profile
    </a>
</div>

@if ($errors->any())
    <div class="alert alert-danger admin-alert">{{ $errors->first() }}</div>
@endif

<div class="row g-4">
    <div class="col-xl-7 col-lg-8">
        <div class="admin-card form-card">
            <div class="form-card-head">
                <div>
                    <h2>Store details</h2>
                    <p>These details appear on the homepage and your vendor page.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('vendor.store.update') }}" class="admin-form" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="admin-field">
                    <label for="name">Store name</label>
                    <div class="admin-input @error('name') is-invalid @enderror">
                        <i class="fas fa-store"></i>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name', $vendor->name) }}"
                            placeholder="Your store name"
                            required
                            maxlength="99"
                            autocomplete="organization"
                        >
                    </div>
                    @error('name')
                        <span class="admin-field-error">{{ $message }}</span>
                    @else
                        <span class="admin-field-hint">This name is shown to shoppers.</span>
                    @enderror
                </div>

                @include('partials.image-upload-field', [
                    'name' => 'logo',
                    'label' => 'Store logo',
                    'current' => $vendor->logo_url,
                    'required' => false,
                    'hint' => 'JPEG, JPG, PNG, or WEBP only. Max 2MB. Leave empty to keep the current logo.',
                ])

                <div class="form-actions">
                    <a href="{{ route('vendor.store.show') }}" class="admin-btn-ghost">Cancel</a>
                    <button type="submit" class="admin-btn-solid">
                        <i class="fas fa-check me-2"></i> Save store
                    </button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-xl-5 col-lg-4">
        <div class="admin-card store-profile-preview">
            <div class="admin-card-head">
                <h2>Live preview</h2>
            </div>
            <div class="store-profile-preview-body">
                <div class="store-profile-logo is-preview">
                    @if ($vendor->logo_url)
                        <img src="{{ $vendor->logo_url }}" alt="{{ $vendor->name }}">
                    @else
                        <span>{{ $vendor->initials() }}</span>
                    @endif
                </div>
                <h3>{{ $vendor->name }}</h3>
                <p>{{ $vendor->email }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
