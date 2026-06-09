<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-primary">

    <div class="container">
        <div class="row justify-content-center min-vh-100 align-items-center">
            <div class="col-xl-8 col-lg-10">
                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-5 text-center">
                        <div class="text-primary mb-4">
                            <i class="fas fa-tasks fa-3x"></i>
                        </div>
                        <h1 class="h3 text-gray-900 mb-2">{{ config('app.name', 'Laravel') }}</h1>
                        <p class="text-gray-600 mb-4">Welcome! Manage your users from a clean SB Admin 2 admin panel.</p>

                        @auth
                            <a href="{{ route('users.index') }}" class="btn btn-primary btn-user">
                                <i class="fas fa-users fa-sm mr-2"></i> Manage Users
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-user">
                                <i class="fas fa-sign-in-alt fa-sm mr-2"></i> Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-user">
                                    <i class="fas fa-user-plus fa-sm mr-2"></i> Register
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
