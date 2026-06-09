@extends('layouts.sb-guest')

@section('title', 'Verify Email')

@section('content')
    <div class="text-center">
        <h1 class="h4 text-gray-900 mb-2">Verify Your Email</h1>
        <p class="mb-4">Thanks for signing up! Before getting started, could you verify your
            email address by clicking on the link we just emailed to you? If you didn't receive
            the email, we will gladly send you another.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success" role="alert">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit" class="btn btn-primary btn-user btn-block">
            Resend Verification Email
        </button>
    </form>

    <hr>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-secondary btn-user btn-block">
            Log Out
        </button>
    </form>
@endsection
