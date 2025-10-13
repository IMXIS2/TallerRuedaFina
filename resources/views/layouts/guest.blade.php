<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Taller Pro') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            body { margin:0; background: radial-gradient(1200px 600px at 10% 10%, rgba(255,152,0,0.12), transparent 60%), radial-gradient(1000px 500px at 90% 0%, rgba(79,70,229,0.12), transparent 55%), #0f1115; color:#fff; }
            .guest-navbar { display:flex; align-items:center; justify-content:space-between; padding:16px 24px; background:rgba(18,20,24,0.7); backdrop-filter:blur(8px); border-bottom:1px solid rgba(255,255,255,0.06); }
            .brand { display:flex; align-items:center; gap:10px; color:#ff9800; font-weight:800; letter-spacing:.5px; text-decoration:none }
            .container { max-width:1100px; margin:0 auto; padding:0 20px; }
            .auth-wrap { min-height: calc(100vh - 64px); display:flex; align-items:center; justify-content:center; padding:32px 0; }
            .auth-card { width:100%; max-width:480px; border:1px solid rgba(255,255,255,.08); border-radius:16px; background:linear-gradient(180deg, rgba(35,39,43,.9), rgba(18,20,24,.9)); box-shadow:0 12px 28px rgba(0,0,0,.35); padding:28px; }
            .auth-header { text-align:center; margin-bottom:16px; }
            .auth-header .logo { font-size:2rem; color:#ff9800; margin-bottom:8px; }
            .muted { color:#bdbdbd; font-size:.95rem; }
            .back-link { color:#ff9800; text-decoration:none; font-weight:900; font-size:1.2rem; margin-right:12px; }
            .back-link:hover { color:#ffd54f; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="guest-navbar">
            <div class="container" style="display:flex;align-items:center;justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <a href="#" class="back-link" title="Atrás" onclick="event.preventDefault(); window.history.back();">&lt;</a>
                    <a href="/" class="brand"><i class="fas fa-screwdriver-wrench"></i> Taller Pro</a>
                </div>
                <div>
                    <a href="{{ route('login') }}" class="" style="color:#ff9800; text-decoration:none; margin-right:12px"><i class="fas fa-sign-in-alt"></i> Ingresar</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" style="color:#ff9800; text-decoration:none"><i class="fas fa-user-plus"></i> Registrarse</a>
                    @endif
                </div>
            </div>
        </div>
        <div class="container auth-wrap">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="logo"><i class="fas fa-user-shield"></i></div>
                    <div class="muted">Bienvenido, ingresa tus credenciales</div>
                </div>
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
