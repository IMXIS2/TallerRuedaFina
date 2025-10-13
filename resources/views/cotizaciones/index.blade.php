{{-- filepath: f:\xampp\htdocs\Taller\resources\views\cotizaciones\index.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    body {
        background: #23272b;
    }
    .cotizaciones-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 20px;
    }
    .cotizacion-card {
        background: #2d3238;
        border-left: 8px solid #ff9800;
        border-radius: 8px;
        margin-bottom: 20px;
        padding: 20px 24px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        color: #fff;
        display: flex;
        align-items: center;
        transition: transform 0.2s;
    }
    .cotizacion-card:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 16px rgba(255,152,0,0.15);
    }
    .cotizacion-icon {
        font-size: 2.5rem;
        margin-right: 24px;
        color: #ff9800;
    }
    .cotizacion-info {
        flex: 1;
    }
    .cotizacion-item {
        font-size: 1.3rem;
        font-weight: bold;
        letter-spacing: 1px;
    }
    .cotizacion-amount {
        font-size: 1.1rem;
        color: #ffd54f;
        margin-top: 4px;
    }
    .cotizacion-status {
        margin-top: 8px;
        font-size: 1rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .cotizacion-status.pending {
        color: #ff9800;
    }
    .cotizacion-status.approved {
        color: #4caf50;
    }
    .cotizacion-status.rejected {
        color: #f44336;
    }
    h1 {
        color: #ff9800;
        text-align: center;
        margin-bottom: 32px;
        letter-spacing: 2px;
        font-family: 'Oswald', Arial, sans-serif;
    }
</style>

<div class="cotizaciones-container">
    <h1><i class="fas fa-tools"></i> Cotizaciones</h1>
    <div style="text-align:center; margin-bottom:16px;">
        <a href="{{ route('cotizaciones.create') }}" class="btn btn-primary" style="background:#ff9800;color:#1a1d20;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:700;">Nueva cotización</a>
    </div>

    @forelse($cotizaciones as $cotizacion)
        <div class="cotizacion-card">
            <div class="cotizacion-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="cotizacion-info">
                <div class="cotizacion-item">
                    {{ optional($cotizacion->vehicle)->plate }} - {{ optional($cotizacion->vehicle)->brand }} {{ optional($cotizacion->vehicle)->model }}
                </div>
                <div class="cotizacion-amount">${{ number_format($cotizacion->amount, 2) }}</div>
                <div class="cotizacion-status {{ strtolower($cotizacion->status) }}">
                    {{ ucfirst($cotizacion->status) }}
                </div>
                <div style="margin-top:6px;color:#ccc;">{{ $cotizacion->problem_description }}</div>

            </div>
        </div>
    @empty
        <div style="color:#fff;text-align:center;">No hay cotizaciones registradas.</div>
    @endforelse
</div>

{{-- Incluye FontAwesome para los íconos --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endsection