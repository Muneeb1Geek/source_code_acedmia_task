<p class="text-muted small mb-4">Ensure your account is using a long, random password to stay secure.</p>

<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="form-group">
        <label for="update_password_current_password">Current Password</label>
        <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
        @error('current_password', 'updatePassword')
            <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="update_password_password">New Password</label>
        <input id="update_password_password" name="password" type="password" autocomplete="new-password"
               class="form-control @error('password', 'updatePassword') is-invalid @enderror">
        @error('password', 'updatePassword')
            <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="update_password_password_confirmation">Confirm Password</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
               class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror">
        @error('password_confirmation', 'updatePassword')
            <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="d-flex align-items-center">
        <button type="submit" class="btn btn-primary">Save</button>

        @if (session('status') === 'password-updated')
            <span class="text-muted small ml-3">Saved.</span>
        @endif
    </div>
</form>
