@extends('layouts.sb-guest')

@section('title', 'Login')

@section('content')
    <div class="text-center">
        <h1 class="h4 text-gray-900 mb-4">Welcome Back!</h1>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="alert">
            {{ session('status') }}
        </div>
    @endif

    <form class="user" method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="form-control form-control-user @error('email') is-invalid @enderror"
                   placeholder="Enter Email Address...">
            @error('email')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <input type="password" name="password" required autocomplete="current-password"
                   class="form-control form-control-user @error('password') is-invalid @enderror"
                   placeholder="Password">
            @error('password')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            Login
        </button>
    </form>

    <hr>

    @if (Route::has('password.request'))
        <div class="text-center">
            <a class="small" href="{{ route('password.request') }}">Forgot Password?</a>
        </div>
    @endif
@endsection
