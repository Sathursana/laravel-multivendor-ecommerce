@extends('layouts.auth')

@section('title', 'Login')

@section('content')
<div class="auth-shell">
    <div class="auth-panel">
        <a href="{{ route('home') }}" class="site-brand text-white mb-4">
            <span class="site-brand-mark">E</span>
            <span class="site-brand-text">Ecommerce</span>
        </a>
        <p class="auth-kicker">Welcome back</p>
        <h1>Sign in to your marketplace</h1>
        <p class="auth-lead">Shoppers go to their account. Admins and vendors open their panels automatically.</p>
        <ul class="auth-points">
            <li><i class="fa-solid fa-check"></i> Track orders and saved items</li>
            <li><i class="fa-solid fa-check"></i> Shop from verified vendors</li>
            <li><i class="fa-solid fa-check"></i> Role-based dashboards after login</li>
        </ul>
    </div>

    <div class="auth-form-wrap">
        <div class="auth-card">
            <h2>Login</h2>
            <p class="auth-sub">Enter your email and password to continue.</p>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="auth-field">
                    <label for="email">Email</label>
                    <div class="auth-input">
                        <i class="fa-regular fa-envelope"></i>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@email.com">
                    </div>
                    @error('email')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-field">
                    <label for="password">Password</label>
                    <div class="auth-input">
                        <i class="fa-solid fa-lock"></i>
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Your password">
                    </div>
                    @error('password')
                        <span class="auth-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="auth-row">
                     
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">
                    Login <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
            </form>

            <p class="auth-switch">
                New here?
                <a href="{{ route('register') }}">Create an account</a>
            </p>
            <p class="auth-switch">
                Want to sell?
                <a href="{{ route('vendor.register') }}">Register as a vendor</a>
            </p>

            <a href="{{ route('home') }}" class="auth-back">← Back to store</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rememberCheckbox = document.getElementById('remember_me');
    const passwordInput = document.getElementById('password');

    rememberCheckbox.addEventListener('change', function () {
        passwordInput.type = this.checked ? 'text' : 'password';
    });
</script>

@endpush
