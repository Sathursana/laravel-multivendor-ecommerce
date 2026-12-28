@extends('layouts.frontend')

@section('title', 'Edit profile')

@section('content')
<section class="profile-page">
    <div class="container">
        <div class="profile-hero">
            <div class="profile-hero-main">
                <div class="profile-avatar">
                    @if ($user->logo_url)
                        <img src="{{ $user->logo_url }}" alt="{{ $user->name }}">
                    @else
                        <span>{{ $user->initials() }}</span>
                    @endif
                </div>
                <div>
                    <p class="home-kicker">Account</p>
                    <h1>Edit profile</h1>
                    <p>Update your photo, details, and password.</p>
                </div>
            </div>
            <a href="{{ route('profile.show') }}" class="home-btn home-btn-ghost">
                <i class="fa-solid fa-arrow-left me-2"></i> Back to profile
            </a>
        </div>

        @if (session('status') === 'profile-updated')
            <div class="alert alert-success cart-alert">Profile updated successfully.</div>
        @endif
        @if (session('status') === 'password-updated')
            <div class="alert alert-success cart-alert">Password updated successfully.</div>
        @endif
        @if (session('status') === 'verification-link-sent')
            <div class="alert alert-success cart-alert">A new verification link has been sent to your email address.</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger cart-alert">{{ $errors->first() }}</div>
        @endif

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="profile-card">
                    <div class="profile-card-head">
                        <div>
                            <h2>Profile information</h2>
                            <p>Your name, email, and profile photo.</p>
                        </div>
                    </div>
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="profile-card mt-4">
                    <div class="profile-card-head">
                        <div>
                            <h2>Password</h2>
                            <p>Use a long, unique password to keep your account safe.</p>
                        </div>
                    </div>
                    @include('profile.partials.update-password-form')
                </div>
            </div>
            <div class="col-lg-4">
                <div class="profile-card profile-danger-card">
                    <h2>Delete account</h2>
                    <p>Once deleted, your account and related data cannot be recovered.</p>
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
