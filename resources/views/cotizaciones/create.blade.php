@extends('layouts.app')

@section('content')
<style>
    body { background: #23272b; }
    .form-container {
        max-width: 700px;
        margin: 40px auto;
        padding: 24px;
        background: #2d3238;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.2);
        color: #fff;
    }
    h1 { color:#ff9800; text-align:center; margin-bottom: 24px; }
    label { display:block; margin: 12px 0 6px; color:#ffd54f; font-weight:600; }
    select, textarea { width:100%; padding:10px; border-radius:8px; border:1px solid #444; background:#23272b; color:#fff; }
    textarea { min-height: 120px; }
    .actions { display:flex; gap:12px; margin-top: 20px; }
    .btn { padding:10px 16px; border-radius:8px; border:none; cursor:pointer; font-weight:700; }
    .btn-primary { background:#ff9800; color:#1a1d20; }
    .btn-secondary { background:#444; color:#fff; text-decoration:none; display:inline-block; }
    .error { color:#f44336; font-size:0.95rem; margin-top:6px; }
</style>

<div class="form-container">
    <h1><i class="fas fa-file-invoice-dollar"></i> Nueva Cotización</h1>

    <form method="POST" action="{{ route('cotizaciones.store') }}">
        @csrf

        <label for="vehicle_id">Vehículo</label>
        <select id="vehicle_id" name="vehicle_id" required>
            <option value="">Seleccione un vehículo</option>
            @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->id }}">{{ $vehicle->plate }} - {{ $vehicle->brand }} {{ $vehicle->model }} {{ $vehicle->year }}</option>
            @endforeach
            <option value="new">+ Crear nuevo vehículo</option>
        </select>
        @error('vehicle_id')
            <div class="error">{{ $message }}</div>
        @enderror

        <div id="new-vehicle-fields" style="display:none; margin-top:16px;">
            <label for="new_plate">Placa</label>
            <input type="text" id="new_plate" name="new_plate" placeholder="Ej: ABC123" style="width:100%;padding:10px;border-radius:8px;border:1px solid #444;background:#23272b;color:#fff;">
            @error('new_plate')<div class="error">{{ $message }}</div>@enderror

            <label for="new_brand">Marca</label>
            <input list="brand-list" id="new_brand" name="new_brand" placeholder="Selecciona o escribe la marca" style="width:100%;padding:10px;border-radius:8px;border:1px solid #444;background:#23272b;color:#fff;">
            <datalist id="brand-list">
                @isset($brands)
                    @foreach($brands as $b)
                        <option value="{{ $b }}"></option>
                    @endforeach
                @endisset
            </datalist>
            @error('new_brand')<div class="error">{{ $message }}</div>@enderror

            <label for="new_model">Modelo</label>
            <input type="text" id="new_model" name="new_model" placeholder="Ej: Corolla" style="width:100%;padding:10px;border-radius:8px;border:1px solid #444;background:#23272b;color:#fff;">
            @error('new_model')<div class="error">{{ $message }}</div>@enderror

            <label for="new_year">Año</label>
            <input type="number" id="new_year" name="new_year" placeholder="Ej: 2020" min="1900" max="{{ date('Y')+1 }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid #444;background:#23272b;color:#fff;">
            @error('new_year')<div class="error">{{ $message }}</div>@enderror

            <label for="new_vin">VIN (opcional)</label>
            <input type="text" id="new_vin" name="new_vin" placeholder="Número de chasis" style="width:100%;padding:10px;border-radius:8px;border:1px solid #444;background:#23272b;color:#fff;">
            @error('new_vin')<div class="error">{{ $message }}</div>@enderror
        </div>

        <label for="problem_description">Descripción del problema</label>
        <textarea id="problem_description" name="problem_description" required placeholder="Describe el problema del vehículo..."></textarea>
        @error('problem_description')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane"></i> Enviar</button>
            <a href="{{ route('cotizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endsection

@push('scripts')
<script>
    (function(){
        const select = document.getElementById('vehicle_id');
        const newFields = document.getElementById('new-vehicle-fields');
        function toggle(){ newFields.style.display = (select.value === 'new') ? 'block' : 'none'; }
        if (select) { select.addEventListener('change', toggle); toggle(); }
    })();
</script>
@endpush
