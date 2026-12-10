@extends('layouts.app')
@section('titulo', 'Consulta de stock bajo')
@section('contenido')
@php $m = config('facturacion.moneda'); @endphp
<form method="GET" class="d-flex gap-2 align-items-end mb-3" style="max-width:360px">
    <div><label class="form-label">Mostrar artículos con stock ≤</label><input type="number" min="0" name="umbral" value="{{ $umbral }}" class="form-control"></div>
    <button class="btn btn-primary">Consultar</button>
</form>
<div class="card card-body mb-3" style="max-width:360px"><div class="text-muted small">Valor del inventario (a costo)</div><div class="stat">{{ $m }} {{ number_format($valorInventario) }}</div></div>
<div class="card"><table class="table table-hover mb-0">
    <thead class="table-light"><tr><th>Artículo</th><th>Tipo</th><th>Proveedor</th><th class="text-center">Stock</th><th></th></tr></thead>
    @forelse ($articulos as $a)
        <tr><td>{{ $a->descripcion }}</td><td>{{ $a->tipo->descripcion_articulo }}</td><td>{{ $a->proveedor->nombre_comercial }}</td>
            <td class="text-center"><span class="badge text-bg-{{ $a->stock == 0 ? 'danger' : 'warning' }}">{{ $a->stock }}</span></td>
            <td class="text-end"><a href="{{ route('articulos.stock', $a) }}" class="btn btn-sm btn-outline-success">Reponer</a></td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Ningún artículo por debajo del umbral.</td></tr>
    @endforelse
</table></div>
@endsection
