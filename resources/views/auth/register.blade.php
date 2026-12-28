@extends('layouts.auth')

@section('title', 'Register')

@section('content')
<div class="auth-shell">
    <div class="auth-panel">
        <a href="{{ route('home') }}" class="site-brand text-white mb-4">
            <span class="site-brand-mark">E</span>
            <span class="site-brand-text">Ecommerce</span>
        </a>
        <p class="auth-kicker">Join the marketplace</p>
        <h1>Create your shopper account</h1>
        <p class="auth-lead">Register once, then browse vendors, save favorites, and check out faster.</p>
        <ul class="auth-points">
            <li><i class="fa-solid fa-check"></i> Free to join</li>
            <li><i class="fa-solid fa-check"></i> Secure encrypted login</li>
            <li><i class="fa-solid fa-check"></i> Personalized dashboard</li>
        </ul>
    </div>

    <div class="auth-form-wrap">
        <div class="auth-card">
            <h2>Register</h2>
            <p class="auth-sub">Fill in your details to get started.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="auth-field">
                    <label for="name">Full name</label>
                    <div class="auth-input">
                        <i class="fa-regular fa-user"></i>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your name">
                    </div>
                    @error('name')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="email">Email</label>
                    <div class="auth-input">
                        <i class="fa-regular fa-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" placeholder="you@email.com">
                    </div>
                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="auth-input">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Create a password">
                    </div>
                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password_confirmation">Confirm password</label>
                    <div class="auth-input">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Repeat password">
                    </div>
                    @error('password_confirmation')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="auth-submit">
                    Create account <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>

            <p class="auth-switch">
                Already registered?
                <a href="{{ route('login') }}">Login</a>
            </p>
            <a href="{{ route('home') }}" class="auth-back">← Back to store</a>
        </div>
    </div>
</div>
@endsection
