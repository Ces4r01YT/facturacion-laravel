@extends('layouts.app')
@section('titulo', 'Facturas emitidas')
@section('contenido')
@php $m = config('facturacion.moneda'); @endphp
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="N.º factura, documento o cliente" style="width:320px">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('facturas.create') }}" class="btn btn-primary"><i class="bi bi-receipt"></i> Nueva venta</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>N.º factura</th><th>Fecha</th><th>Cliente</th><th>Forma de pago</th><th class="text-end">IVA</th><th class="text-end">Total</th><th></th></tr></thead>
    <tbody>
    @forelse ($facturas as $f)
        <tr>
            <td><a href="{{ route('facturas.show', $f->num_factura) }}">{{ $f->num_factura }}</a></td>
            <td>{{ $f->fecha_facturacion->format('d/m/Y') }}</td><td>{{ $f->cliente->nombre_completo }}</td><td>{{ $f->formaPago->descripcion_formapago }}</td>
            <td class="text-end">{{ $m }} {{ number_format($f->iva) }}</td><td class="text-end fw-semibold">{{ $m }} {{ number_format($f->total_factura) }}</td>
            <td class="text-end"><a href="{{ route('facturas.show', $f->num_factura) }}" class="btn btn-sm btn-outline-primary">Ver</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="text-center text-muted py-4">No hay facturas.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $facturas->links('pagination::bootstrap-5') }}</div>
@endsection
