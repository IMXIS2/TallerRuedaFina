@extends('layouts.app')

@section('content')
<style>
    .admin-title{color:#ff9800;text-align:center;margin:8px 0 20px 0;letter-spacing:1px}
    .filter-bar{display:flex;gap:10px;flex-wrap:wrap;justify-content:center;margin-bottom:16px}
    .filter-bar input,.filter-bar select{padding:8px 10px;border-radius:10px;border:1px solid rgba(255,255,255,.12);background:#23272b;color:#fff}
    table{width:100%;border-collapse:collapse;background:linear-gradient(180deg, rgba(35,39,43,.9), rgba(18,20,24,.9));border:1px solid rgba(255,255,255,.08);border-radius:12px;overflow:hidden}
    th,td{padding:12px 10px;border-bottom:1px solid rgba(255,255,255,.06);text-align:left;color:#fff}
    th{color:#ffd54f}
    tr:hover{background:rgba(255,255,255,.03)}
    .muted{color:#bdbdbd}
    .status{font-weight:700;text-transform:uppercase;font-size:.9rem}
    .status.pending{color:#ff9800}
    .status.approved{color:#4caf50}
    .status.rejected{color:#f44336}
    .pagination{margin-top:14px;display:flex;justify-content:center;gap:8px}
    .pagination a,.pagination span{color:#fff}
</style>

<h1 class="admin-title"><i class="fas fa-shield-alt"></i> Panel de Administración</h1>

<form method="GET" class="filter-bar">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar (usuario, email, placa, marca, modelo, problema)">
    <select name="status">
        <option value="">Estado</option>
        @foreach(['pending'=>'Pendiente','approved'=>'Aprobada','rejected'=>'Rechazada'] as $k=>$v)
            <option value="{{ $k }}" @selected(request('status')===$k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary" type="submit">Filtrar</button>
    <a class="btn btn-secondary" href="{{ route('admin.index') }}">Limpiar</a>
    <a class="btn btn-secondary" href="{{ route('cotizaciones.index', ['export'=>'csv']) }}">Exportar CSV (usuario)</a>
></form>

<div class="card" style="padding:8px">
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Usuario</th>
                <th>Vehículo</th>
                <th>Monto</th>
                <th>Estado</th>
                <th>Problema</th>
            </tr>
        </thead>
        <tbody>
            @forelse($cotizaciones as $c)
                <tr>
                    <td class="muted">{{ $c->created_at?->format('d/m/Y H:i') }}</td>
                    <td>{{ optional($c->user)->name }}<br><span class="muted">{{ optional($c->user)->email }}</span></td>
                    <td>{{ optional($c->vehicle)->plate }} - {{ optional($c->vehicle)->brand }} {{ optional($c->vehicle)->model }}</td>
                    <td>${{ number_format($c->amount,2) }}</td>
                    <td class="status {{ strtolower($c->status) }}">{{ ucfirst($c->status) }}</td>
                    <td class="muted">{{ $c->problem_description }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted" style="text-align:center">Sin registros</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">{{ $cotizaciones->links() }}</div>
    </div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
@endsection

