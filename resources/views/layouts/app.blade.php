<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Taller')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body{margin:0;background:#0f1115;color:#fff;font-family: 'Oswald', Arial, sans-serif;}
        .navbar{display:flex;align-items:center;justify-content:space-between;padding:16px 28px;background:rgba(18,20,24,.8);backdrop-filter: blur(8px);border-bottom:1px solid rgba(255,255,255,.06)}
        .brand{display:flex;align-items:center;gap:10px;color:#ff9800;font-weight:800;letter-spacing:.5px;text-decoration:none}
        .nav-links a{color:#ff9800;text-decoration:none;margin-left:18px;font-weight:700}
        .nav-links a:hover{color:#ffd54f}
        .container{max-width:1100px;margin:24px auto;padding:0 20px}
        .card{background:linear-gradient(180deg, rgba(35,39,43,.9), rgba(18,20,24,.9));border:1px solid rgba(255,255,255,.08);border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,.25)}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;text-decoration:none;font-weight:800;border:1px solid rgba(255,255,255,.12)}
        .btn-primary{background:#ff9800;color:#101316;border-color:rgba(255,152,0,.4)}
        .btn-secondary{background:rgba(255,255,255,.06);color:#fff}
        footer{margin-top:40px;padding:24px 0;color:#bdbdbd;text-align:center;border-top:1px solid rgba(255,255,255,.06)}
    </style>
    @stack('head')
    @vite(["resources/css/app.css","resources/js/app.js"])
</head>
<body>
    <nav class="navbar" style="display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px">
        <div>
            @auth
                <div class="brand" title="Usuario"><i class="fas fa-user-circle"></i> {{ auth()->user()->name }}</div>
            @else
                <a href="/" class="brand"><i class="fas fa-screwdriver-wrench"></i> Taller Pro</a>
            @endauth
        </div>
        <div class="nav-links" style="justify-self:center">
            @auth
                <a href="{{ route('cotizaciones.index') }}"><i class="fas fa-file-invoice-dollar"></i> Cotizaciones</a>
                <a href="{{ route('historial.index') }}"><i class="fas fa-history"></i> Historial</a>
                @if(auth()->user() && auth()->user()->role === 'admin')
                    <a href="{{ route('admin.index') }}"><i class="fas fa-shield-alt"></i> Admin</a>
                @endif
            @else
                @if (Route::has('login'))
                    <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a>
                @endif
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Registrarse</a>
                @endif
            @endauth
        </div>
        <div></div>
    </nav>
    <main class="container">
        @yield('content')
    </main>
    @auth
        <form method="POST" action="{{ route('logout') }}" style="position:fixed;left:16px;bottom:16px;z-index:50;">
            @csrf
            <button type="submit" class="btn btn-secondary"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </form>
    @endauth
    <footer>
        © {{ date('Y') }} Taller Pro. Todos los derechos reservados.
    </footer>
    @stack('scripts')
    </body>
    </html>
