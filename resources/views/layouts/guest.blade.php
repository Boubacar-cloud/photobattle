<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PhotoBattle') }}</title>

    <!-- 🔥 Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- 🔥 Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
        }

        .auth-card {
            max-width: 500px;
            margin: auto;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            padding: 30px;
            background: white;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #111;
        }
    </style>
</head>

<body>

<div class="container d-flex flex-column justify-content-center align-items-center min-vh-100">

    <!-- 🔥 Logo -->
    <div class="mb-4 text-center">
        <a href="/" class="text-decoration-none logo">
            <i class="bi bi-camera-fill text-primary me-2"></i>
            PhotoBattle
        </a>
    </div>

    <!-- 🔥 CARD -->
    <div class="auth-card w-100">
        {{ $slot }}
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>