@extends('layouts.sb-guest')

@section('title', 'Register')

@section('content')
    <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Create an Account!</h1>
    </div>

    <form class="user" method="POST" action="{{ route('register') }}">
        @csrf

        <div class="form-group">
            <input type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="form-control form-control-user @error('name') is-invalid @enderror"
                   placeholder="Name">
            @error('name')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="form-control form-control-user @error('email') is-invalid @enderror"
                   placeholder="Email Address">
            @error('email')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group row">
            <div class="col-sm-6 mb-3 mb-sm-0">
                <input type="password" name="password" required autocomplete="new-password"
                       class="form-control form-control-user @error('password') is-invalid @enderror"
                       placeholder="Password">
                @error('password')
                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-sm-6">
                <input type="password" name="password_confirmation" required autocomplete="new-password"
                       class="form-control form-control-user @error('password_confirmation') is-invalid @enderror"
                       placeholder="Repeat Password">
                @error('password_confirmation')
                    <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            Register Account
        </button>
    </form>

    <hr>

    <div class="text-center">
        <a class="small" href="{{ route('password.request') }}">Forgot Password?</a>
    </div>

    <div class="text-center">
        <a class="small" href="{{ route('login') }}">Already have an account? Login!</a>
    </div>
@endsection
