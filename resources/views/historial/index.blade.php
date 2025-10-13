{{-- filepath: f:\xampp\htdocs\Taller\resources\views\historial\index.blade.php --}}
@extends('layouts.app')

@section('content')
<style>
    .historial-title{color:#ff9800;text-align:center;margin:8px 0 20px 0;letter-spacing:1px}
    .historial-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
    .hist-card{background:linear-gradient(180deg, rgba(35,39,43,.9), rgba(18,20,24,.9));border:1px solid rgba(255,255,255,.08);border-radius:14px;box-shadow:0 6px 18px rgba(0,0,0,.25);padding:16px}
    .hist-top{display:flex;align-items:center;gap:12px;margin-bottom:8px}
    .plate{font-weight:800}
    .amount{color:#ffd54f;font-weight:700}
    .status{font-weight:700;text-transform:uppercase;font-size:.9rem}
    .status.pending{color:#ff9800}
    .status.approved{color:#4caf50}
    .status.rejected{color:#f44336}
    .muted{color:#bdbdbd;font-size:.95rem}
    .desc{color:#ccc;margin-top:6px}
</style>

<h1 class="historial-title"><i class="fas fa-history"></i> Historial de Cotizaciones</h1>

@if($historial->isEmpty())
    <div style="text-align:center;color:#fff;">No hay cotizaciones registradas.</div>
@else
    <div class="historial-grid">
        @foreach($historial as $cotizacion)
            <div class="hist-card">
                <div class="hist-top">
                    <div class="text-orange-500" style="font-size:1.4rem"><i class="fas fa-car"></i></div>
                    <div>
                        <div class="plate">{{ optional($cotizacion->vehicle)->plate }} - {{ optional($cotizacion->vehicle)->brand }} {{ optional($cotizacion->vehicle)->model }}</div>
                        <div class="muted">{{ $cotizacion->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                <div class="amount">${{ number_format($cotizacion->amount, 2) }}</div>
                <div class="status {{ strtolower($cotizacion->status) }}">{{ ucfirst($cotizacion->status) }}</div>
                <div class="desc">{{ $cotizacion->problem_description }}</div>
            </div>
        @endforeach
    </div>
@endif
@endsection