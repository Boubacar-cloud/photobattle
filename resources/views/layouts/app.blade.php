<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PhotoBattle') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: #f5f7fb;
        }

        .navbar-custom {
            background: #fff;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .brand {
            font-weight: bold;
            font-size: 20px;
            color: #111;
        }

        .card-shadow {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .content-box {
            background: white;
            border-radius: 15px;
            padding: 20px;
        }
    </style>
</head>

<body>

<!-- 🔥 NAVBAR PRO -->
<nav class="navbar navbar-expand-lg navbar-light navbar-custom px-3">

    <a class="navbar-brand brand" href="{{ route('home') }}">
        📸 PhotoBattle
    </a>

    <div class="ms-auto d-flex align-items-center gap-2">

        <a href="{{ route('home') }}" class="btn btn-outline-primary btn-sm">
            🏠 Accueil
        </a>

        <a href="{{ route('stats') }}" class="btn btn-outline-success btn-sm">
            📊 Statistiques
        </a>

        <a href="{{ route('profile.edit') }}" class="btn btn-outline-dark btn-sm">
            👤 Profil
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                Déconnexion
            </button>
        </form>

    </div>
</nav>

<!-- 🔥 CONTENT -->
<div class="container py-4">

    {{-- ALERTS --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- MAIN CONTENT --}}
    <div class="content-box shadow-sm">

        @yield('content')

    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>