@extends('layouts.app')
@section('titulo', 'Factura ' . $factura->num_factura)
@section('contenido')
@php $m = config('facturacion.moneda'); $subtotal = $factura->total_factura - $factura->iva; @endphp
<div class="mb-3 no-print">
    <a href="{{ route('facturas.index') }}" class="btn btn-link">← Volver</a>
    <button onclick="window.print()" class="btn btn-outline-secondary"><i class="bi bi-printer"></i> Imprimir</button>
    <a href="{{ route('devoluciones.create', ['factura' => $factura->num_factura]) }}" class="btn btn-outline-warning"><i class="bi bi-arrow-return-left"></i> Registrar devolución</a>
</div>
<div class="card" style="max-width:900px"><div class="card-body p-4">
    <div class="d-flex justify-content-between">
        <div><h4 class="mb-0">{{ config('facturacion.empresa') }}</h4><div class="text-muted">Factura de venta</div></div>
        <div class="text-end"><div class="fs-5 fw-bold">{{ $factura->num_factura }}</div><div>{{ $factura->fecha_facturacion->format('d/m/Y') }}</div></div>
    </div>
    <hr>
    <div class="row mb-3">
        <div class="col-md-6"><strong>Cliente:</strong> {{ $factura->cliente->nombre_completo }}<br>
            <strong>{{ $factura->cliente->tipoDocumento->descripcion }}:</strong> {{ $factura->cliente->documento }}<br>
            <strong>Dirección:</strong> {{ $factura->cliente->direccion ?: '—' }}</div>
        <div class="col-md-6 text-md-end"><strong>Vendedor:</strong> {{ $factura->nombre_empleado }}<br><strong>Forma de pago:</strong> {{ $factura->formaPago->descripcion_formapago }}</div>
    </div>
    <table class="table table-sm">
        <thead class="table-light"><tr><th>Artículo</th><th class="text-center">Cant.</th><th class="text-end">P. unit.</th><th class="text-end">Total</th></tr></thead>
        <tbody>
        @foreach ($factura->detalles as $d)
            <tr>
                <td>{{ $d->articulo->descripcion }}
                    @if ($devueltos->has($d->cod_articulo))<span class="badge text-bg-warning">Devuelto: {{ $devueltos[$d->cod_articulo]->cantidad }}</span>@endif</td>
                <td class="text-center">{{ $d->cantidad }}</td>
                <td class="text-end">{{ $m }} {{ number_format($d->total / $d->cantidad) }}</td>
                <td class="text-end">{{ $m }} {{ number_format($d->total) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr><td colspan="3" class="text-end">Subtotal</td><td class="text-end">{{ $m }} {{ number_format($subtotal) }}</td></tr>
            <tr><td colspan="3" class="text-end">IVA ({{ config('facturacion.iva') * 100 }}%)</td><td class="text-end">{{ $m }} {{ number_format($factura->iva) }}</td></tr>
            <tr class="fw-bold fs-5"><td colspan="3" class="text-end">TOTAL</td><td class="text-end">{{ $m }} {{ number_format($factura->total_factura) }}</td></tr>
        </tfoot>
    </table>
</div></div>
@endsection
