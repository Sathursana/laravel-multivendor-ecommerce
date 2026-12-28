<button type="button" class="home-btn profile-danger-btn" data-bs-toggle="modal" data-bs-target="#confirmUserDeletion">
    Delete account
</button>

<div class="modal fade" id="confirmUserDeletion" tabindex="-1" aria-labelledby="confirmUserDeletionTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content profile-modal">
            <form method="post" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')
                <div class="modal-body">
                    <h2 id="confirmUserDeletionTitle">Delete account?</h2>
                    <p>This cannot be undone. Enter your password to confirm.</p>
                    <label for="password" class="profile-label">Password</label>
                    <input id="password" class="form-control" type="password" name="password" placeholder="Password">
                    @error('password', 'userDeletion')
                        <span class="profile-error">{{ $message }}</span>
                    @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="home-btn home-btn-ghost" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="home-btn profile-danger-btn">Delete account</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if ($errors->userDeletion->isNotEmpty())
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('confirmUserDeletion');
            if (modal && window.bootstrap) {
                window.bootstrap.Modal.getOrCreateInstance(modal).show();
            }
        });
    </script>
    @endpush
@endif
