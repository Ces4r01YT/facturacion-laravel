@extends('layouts.app')
@section('titulo', 'Panel principal')
@section('contenido')
@php $m = config('facturacion.moneda'); @endphp
<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Ventas de hoy</div><div class="stat">{{ $m }} {{ number_format($ventasHoy) }}</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Clientes</div><div class="stat">{{ $totalClientes }}</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Artículos</div><div class="stat">{{ $totalArticulos }}</div></div></div></div>
    <div class="col-md-3"><div class="card"><div class="card-body"><div class="text-muted small">Proveedores</div><div class="stat">{{ $totalProveedores }}</div></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card"><div class="card-header bg-white fw-semibold">Últimas facturas</div>
        <table class="table table-sm mb-0">
            @forelse ($ultimas as $f)
                <tr><td><a href="{{ route('facturas.show', $f->num_factura) }}">{{ $f->num_factura }}</a></td><td>{{ $f->cliente->nombre_completo }}</td><td class="text-end">{{ $m }} {{ number_format($f->total_factura) }}</td></tr>
            @empty
                <tr><td class="text-muted p-3">Aún no hay facturas.</td></tr>
            @endforelse
        </table></div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-header bg-white fw-semibold">Artículos con stock bajo (≤ {{ config('facturacion.stock_minimo') }})</div>
        <table class="table table-sm mb-0">
            @forelse ($stockBajo as $a)
                <tr><td>{{ $a->descripcion }}</td><td class="text-end"><span class="badge text-bg-{{ $a->stock == 0 ? 'danger' : 'warning' }}">{{ $a->stock }}</span></td><td class="text-end"><a href="{{ route('articulos.stock', $a) }}">Reponer</a></td></tr>
            @empty
                <tr><td class="text-muted p-3">Todo el inventario está por encima del mínimo.</td></tr>
            @endforelse
        </table></div>
    </div>
</div>
@endsection
