@extends('layouts.app')
@section('titulo', 'Consulta de ventas')
@section('contenido')
@php $m = config('facturacion.moneda'); @endphp
<form method="GET" class="card card-body mb-3 no-print"><div class="row g-2 align-items-end">
    <div class="col-md-2"><label class="form-label">Desde</label><input type="date" name="desde" value="{{ $filtros['desde'] }}" class="form-control"></div>
    <div class="col-md-2"><label class="form-label">Hasta</label><input type="date" name="hasta" value="{{ $filtros['hasta'] }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Cliente</label>
        <select name="cliente" class="form-select"><option value="">Todos</option>
        @foreach ($clientes as $c)<option value="{{ $c->documento }}" @selected(request('cliente') == $c->documento)>{{ $c->nombre_completo }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label">Forma de pago</label>
        <select name="forma_pago" class="form-select"><option value="">Todas</option>
        @foreach ($formasPago as $f)<option value="{{ $f->id_formapago }}" @selected(request('forma_pago') == $f->id_formapago)>{{ $f->descripcion_formapago }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-primary w-100">Consultar</button></div>
</div></form>

<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card card-body"><div class="text-muted small">Facturas</div><div class="stat">{{ $facturas->count() }}</div></div></div>
    <div class="col-md-4"><div class="card card-body"><div class="text-muted small">IVA recaudado</div><div class="stat">{{ $m }} {{ number_format($sumaIva) }}</div></div></div>
    <div class="col-md-4"><div class="card card-body"><div class="text-muted small">Total vendido</div><div class="stat">{{ $m }} {{ number_format($sumaTotal) }}</div></div></div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0">
    <thead class="table-light"><tr><th>Factura</th><th>Fecha</th><th>Cliente</th><th>Pago</th><th class="text-end">Total</th></tr></thead>
    @forelse ($facturas as $f)
        <tr><td><a href="{{ route('facturas.show', $f->num_factura) }}">{{ $f->num_factura }}</a></td><td>{{ $f->fecha_facturacion->format('d/m/Y') }}</td><td>{{ $f->cliente->nombre_completo }}</td><td>{{ $f->formaPago->descripcion_formapago }}</td><td class="text-end">{{ $m }} {{ number_format($f->total_factura) }}</td></tr>
    @empty
        <tr><td colspan="5" class="text-center text-muted py-4">Sin ventas en el periodo.</td></tr>
    @endforelse
</table></div></div>
@endsection
