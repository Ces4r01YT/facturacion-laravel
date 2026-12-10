@extends('layouts.app')
@section('titulo', 'Artículos')
@section('contenido')
@php $m = config('facturacion.moneda'); $min = config('facturacion.stock_minimo'); @endphp
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar artículo" style="width:300px">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('articulos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo artículo</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Cód.</th><th>Descripción</th><th>Tipo</th><th>Proveedor</th><th class="text-end">Costo</th><th class="text-end">Venta</th><th class="text-center">Stock</th><th></th></tr></thead>
    <tbody>
    @forelse ($articulos as $a)
        <tr>
            <td>{{ $a->id_articulo }}</td><td>{{ $a->descripcion }}</td><td>{{ $a->tipo->descripcion_articulo }}</td><td>{{ $a->proveedor->nombre_comercial }}</td>
            <td class="text-end">{{ $m }} {{ number_format($a->precio_costo) }}</td><td class="text-end">{{ $m }} {{ number_format($a->precio_venta) }}</td>
            <td class="text-center"><span class="badge text-bg-{{ $a->stock == 0 ? 'danger' : ($a->stock <= $min ? 'warning' : 'success') }}">{{ $a->stock }}</span></td>
            <td class="text-end text-nowrap">
                <a href="{{ route('articulos.stock', $a) }}" class="btn btn-sm btn-outline-success" title="Actualizar stock"><i class="bi bi-plus-slash-minus"></i></a>
                <a href="{{ route('articulos.edit', $a) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('articulos.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este artículo?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="text-center text-muted py-4">Sin resultados.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $articulos->links('pagination::bootstrap-5') }}</div>
@endsection
