@extends('layouts.sb-guest')

@section('title', 'Confirm Password')

@section('content')
    <div class="text-center">
        <h1 class="h4 text-gray-900 mb-2">Confirm Password</h1>
        <p class="mb-4">This is a secure area of the application. Please confirm your
            password before continuing.</p>
    </div>

    <form class="user" method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="form-group">
            <input type="password" name="password" required autocomplete="current-password"
                   class="form-control form-control-user @error('password') is-invalid @enderror"
                   placeholder="Password">
            @error('password')
                <span class="invalid-feedback d-block" role="alert">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary btn-user btn-block">
            Confirm
        </button>
    </form>
@endsection
