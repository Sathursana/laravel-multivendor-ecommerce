@extends('layouts.auth')

@section('title', 'Vendor registration')

@section('content')
<div class="auth-shell vendor-auth">
    <div class="auth-panel">
        <a href="{{ route('home') }}" class="site-brand text-white mb-4">
            <span class="site-brand-mark vendor-brand-mark">V</span>
            <span class="site-brand-text">Vendor Studio</span>
        </a>
        <p class="auth-kicker">Start selling</p>
        <h1>Open your store in minutes</h1>
        <p class="auth-lead">Register with your store name and email. We will send your password so you can log in.</p>
        <ul class="auth-points">
            <li><i class="fa-solid fa-check"></i> Free to join</li>
            <li><i class="fa-solid fa-check"></i> Password arrives by email</li>
            <li><i class="fa-solid fa-check"></i> Then sign in on the login page</li>
        </ul>
    </div>

    <div class="auth-form-wrap">
        <div class="auth-card">
            <h2>Become a vendor</h2>
            <p class="auth-sub">We will email your login password after you register.</p>

            <form method="POST" action="{{ route('vendor.register.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="auth-field">
                    <label for="name">Store name</label>
                    <div class="auth-input">
                        <i class="fa-solid fa-store"></i>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Your store name">
                    </div>
                    @error('name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <div class="auth-input">
                        <i class="fa-regular fa-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="vendor@email.com">
                    </div>
                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="logo">Store logo</label>
                    <div class="auth-file">
                        <input id="logo" type="file" name="logo" accept=".jpeg,.jpg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>
                    @error('logo')
                        <span class="auth-error">{{ $message }}</span>
                    @else
                        <span class="auth-hint">Optional. JPEG, JPG, PNG, or WEBP only. Max 2MB.</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">
                    Register as vendor <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>

            <p class="auth-switch">
                Already received your password?
                <a href="{{ route('login') }}">Login</a>
            </p>
            <a href="{{ route('home') }}" class="auth-back">← Back to store</a>
        </div>
    </div>
</div>
@endsection
