<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" class="profile-form" enctype="multipart/form-data">
    @csrf
    @method('patch')

    <div class="profile-photo-field">
        <div class="profile-avatar is-edit">
            @if ($user->logo_url)
                <img src="{{ $user->logo_url }}" alt="{{ $user->name }}" id="avatarPreview">
                <span id="avatarPlaceholder" hidden>{{ $user->initials() }}</span>
            @else
                <img src="" alt="Profile photo preview" id="avatarPreview" hidden>
                <span id="avatarPlaceholder">{{ $user->initials() }}</span>
            @endif
        </div>
        <div>
            <label for="avatar" class="profile-label">Profile photo</label>
            @if ($user->isVendor())
                <p class="profile-hint mb-0">Change your store logo from <a href="{{ route('vendor.store.edit') }}">Store profile</a>.</p>
            @else
                <input
                    id="avatar"
                    class="form-control"
                    type="file"
                    name="avatar"
                    accept=".jpeg,.jpg,.png,.webp,image/jpeg,image/png,image/webp"
                >
                @error('avatar')
                    <span class="profile-error">{{ $message }}</span>
                @else
                    <span class="profile-hint">JPEG, JPG, PNG, or WEBP. Max 2MB.</span>
                @enderror
            @endif
        </div>
    </div>

    <div>
        <label for="name" class="profile-label">Full name</label>
        <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
        @error('name')
            <span class="profile-error">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="email" class="profile-label">Email</label>
        <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
        @error('email')
            <span class="profile-error">{{ $message }}</span>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="profile-hint mt-2">
                Your email address is unverified.
                <button form="send-verification" class="profile-text-btn">Resend verification email</button>
            </p>
        @endif
    </div>

    <div class="profile-form-actions">
        <a href="{{ route('profile.show') }}" class="home-btn profile-cancel">Cancel</a>
        <button type="submit" class="home-btn home-btn-accent">Save changes</button>
    </div>
</form>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('avatar');
        const preview = document.getElementById('avatarPreview');
        const placeholder = document.getElementById('avatarPlaceholder');
        const allowed = ['jpeg', 'jpg', 'png', 'webp'];

        if (!input || !preview) {
            return;
        }

        input.addEventListener('change', function () {
            const file = input.files && input.files[0];
            if (!file) {
                return;
            }

            const extension = (file.name.split('.').pop() || '').toLowerCase();
            if (!allowed.includes(extension)) {
                input.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.hidden = false;
            if (placeholder) {
                placeholder.hidden = true;
            }
        });
    });
</script>
@endpush
