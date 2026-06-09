@extends('layouts.sb-guest')

@section('title', 'Reset Password')

@section('content')
    <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Reset Your Password</h1>
    </div>

    <form class="user" method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="form-group">
            <input type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                   class="form-control form-control-user @error('email') is-invalid @enderror"
                   placeholder="Email Address">
            @error('email')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="password" name="password" required autocomplete="new-password"
                   class="form-control form-control-user @error('password') is-invalid @enderror"
                   placeholder="Password">
            @error('password')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="password" name="password_confirmation" required autocomplete="new-password"
                   class="form-control form-control-user @error('password_confirmation') is-invalid @enderror"
                   placeholder="Confirm Password">
            @error('password_confirmation')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            Reset Password
        </button>
    </form>

    <hr>

    <div class="text-center">
        <a class="small" href="{{ route('login') }}">Back to Login</a>
    </div>
@endsection
