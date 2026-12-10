@extends('layouts.app')
@section('titulo', 'Devoluciones')
@section('contenido')
<div class="mb-3"><a href="{{ route('devoluciones.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva devolución</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Fecha</th><th>Factura</th><th>Cliente</th><th>Artículo</th><th class="text-center">Cantidad</th><th>Motivo</th></tr></thead>
    <tbody>
    @forelse ($devoluciones as $d)
        <tr>
            <td>{{ $d->fecha_devolucion->format('d/m/Y') }}</td>
            <td><a href="{{ route('facturas.show', $d->cod_detallefactura) }}">{{ $d->cod_detallefactura }}</a></td>
            <td>{{ $d->factura->cliente->nombre_completo }}</td><td>{{ $d->articulo->descripcion }}</td>
            <td class="text-center">{{ $d->cantidad }}</td><td>{{ $d->motivo }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">No hay devoluciones registradas.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $devoluciones->links('pagination::bootstrap-5') }}</div>
@endsection
