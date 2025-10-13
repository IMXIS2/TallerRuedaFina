<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taller Mecánico</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            background: radial-gradient(1200px 600px at 10% 10%, rgba(255,152,0,0.12), transparent 60%),
                        radial-gradient(1000px 500px at 90% 0%, rgba(79,70,229,0.12), transparent 55%),
                        #0f1115;
            color: #fff;
            font-family: 'Oswald', Arial, sans-serif;
            margin: 0;
            padding: 0;
            line-height: 1.5;
        }
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 40px;
            background: rgba(18, 20, 24, 0.7);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #ff9800;
            font-weight: 800;
            letter-spacing: 1px;
            text-decoration: none;
        }
        .brand i { font-size: 1.4rem; }
        .navbar a {
            color: #ff9800;
            text-decoration: none;
            margin-left: 24px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: color 0.2s;
        }
        .navbar a:hover {
            color: #ffd54f;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto 0 auto;
            padding: 0 24px 64px 24px;
        }
        .hero {
            margin-top: 40px;
            background: linear-gradient(145deg, rgba(255,152,0,0.12), rgba(45,50,56,0.6));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35);
            padding: 48px 36px;
            text-align: center;
        }
        .logo {
            font-size: 3.2rem;
            color: #ff9800;
            margin-bottom: 16px;
        }
        h1 {
            font-size: 3rem;
            margin-bottom: 12px;
            letter-spacing: 1px;
        }
        .subtitle {
            color: #eab308;
            font-size: 1.25rem;
            margin-bottom: 28px;
        }
        .cta {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-top: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 800;
            border: 1px solid rgba(255,255,255,0.12);
            transition: transform .15s ease, box-shadow .15s ease;
        }
        .btn-primary { background: #ff9800; color: #101316; border-color: rgba(255,152,0,0.4); }
        .btn-secondary { background: rgba(255,255,255,0.06); color: #fff; }
        .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(255,152,0,0.25); }
        .features {
            display: flex;
            justify-content: center;
            gap: 18px;
            margin-top: 36px;
            flex-wrap: wrap;
        }
        .feature-card {
            background: linear-gradient(180deg, rgba(35,39,43,0.9), rgba(18,20,24,0.9));
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 14px;
            width: 320px;
            padding: 22px 18px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.25);
            text-align: left;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 36px rgba(255,152,0,0.12);
        }
        .feature-icon {
            font-size: 2rem;
            color: #ff9800;
            margin-bottom: 10px;
        }
        .feature-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 6px;
        }
        .feature-desc {
            color: #ccc;
            font-size: 1rem;
        }
        @media (max-width: 900px) {
            .features {
                flex-direction: column;
                align-items: center;
            }
            .feature-card {
                width: 94%;
            }
        }
    </style>
</head>
<body>
    <div class="navbar">
        <a href="/" class="brand"><i class="fas fa-screwdriver-wrench"></i> Taller Pro</a>
        <div>
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
                    <a href="{{ url('/historial') }}"><i class="fas fa-history"></i> Historial</a>
                    <a href="{{ url('/cotizaciones') }}"><i class="fas fa-file-invoice-dollar"></i> Cotizaciones</a>
                @else
                    <a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Registrarse</a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
    <div class="container">
        <div class="hero">
            <div class="logo">
                <i class="fas fa-tools"></i>
            </div>
            <h1>Bienvenido al Taller Mecánico</h1>
            <div class="subtitle">Tu auto, en buenas manos. Gestiona tus cotizaciones y servicios con facilidad.</div>
            <div class="cta">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn btn-secondary"><i class="fas fa-user-plus"></i> Registrarse</a>
                    @endif
                @else
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary"><i class="fas fa-tachometer-alt"></i> Ir al Dashboard</a>
                @endguest
            </div>
            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-shield"></i></div>
                    <div class="feature-title">Login Seguro</div>
                    <div class="feature-desc">Accede a tu cuenta y mantén tus datos protegidos.</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-history"></i></div>
                    <div class="feature-title">Historial de Servicios</div>
                    <div class="feature-desc">Consulta y administra todos los servicios realizados a tus vehículos.</div>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-file-invoice-dollar"></i></div>
                    <div class="feature-title">Cotizaciones</div>
                    <div class="feature-desc">Solicita y revisa cotizaciones de manera rápida y sencilla.</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
