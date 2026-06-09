<p class="text-muted small mb-4">Update your account's profile information and email address.</p>

<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    <div class="form-group">
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
               class="form-control @error('name') is-invalid @enderror">
        @error('name')
            <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
        @enderror
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
               class="form-control @error('email') is-invalid @enderror">
        @error('email')
            <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="small mt-2 mb-1">
                Your email address is unverified.
                <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
                    Click here to re-send the verification email.
                </button>
            </p>

            @if (session('status') === 'verification-link-sent')
                <p class="small text-success font-weight-bold">
                    A new verification link has been sent to your email address.
                </p>
            @endif
        @endif
    </div>

    <div class="d-flex align-items-center">
        <button type="submit" class="btn btn-primary">Save</button>

        @if (session('status') === 'profile-updated')
            <span class="text-muted small ml-3">Saved.</span>
        @endif
    </div>
</form>
