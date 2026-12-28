<form method="post" action="{{ route('password.update') }}" class="profile-form">
    @csrf
    @method('put')

    <div>
        <label for="update_password_current_password" class="profile-label">Current password</label>
        <input id="update_password_current_password" class="form-control" type="password" name="current_password" autocomplete="current-password">
        @error('current_password', 'updatePassword')
            <span class="profile-error">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="update_password_password" class="profile-label">New password</label>
        <input id="update_password_password" class="form-control" type="password" name="password" autocomplete="new-password">
        @error('password', 'updatePassword')
            <span class="profile-error">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label for="update_password_password_confirmation" class="profile-label">Confirm password</label>
        <input id="update_password_password_confirmation" class="form-control" type="password" name="password_confirmation" autocomplete="new-password">
        @error('password_confirmation', 'updatePassword')
            <span class="profile-error">{{ $message }}</span>
        @enderror
    </div>

    <div class="profile-form-actions">
        <button type="submit" class="home-btn home-btn-accent">Update password</button>
    </div>
</form>
