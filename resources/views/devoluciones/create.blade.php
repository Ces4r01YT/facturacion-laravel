@extends('layouts.app')
@section('titulo', 'Registrar devolución')
@section('contenido')
<form method="GET" class="d-flex gap-2 mb-4" style="max-width:480px">
    <input name="factura" value="{{ request('factura') }}" class="form-control" placeholder="N.º de factura (ej. F001-00000001)">
    <button class="btn btn-outline-secondary">Buscar</button>
</form>

@if ($buscado && ! $factura)
    <div class="alert alert-warning">No se encontró la factura «{{ $buscado }}».</div>
@endif

@if ($factura)
<div class="card" style="max-width:820px"><div class="card-body">
    <p class="mb-3"><strong>{{ $factura->num_factura }}</strong> · {{ $factura->cliente->nombre_completo }} · {{ $factura->fecha_facturacion->format('d/m/Y') }}</p>
    @if ($detalles->isEmpty())
        <div class="alert alert-info mb-0">Todos los artículos de esta factura ya fueron devueltos.</div>
    @else
    <form method="POST" action="{{ route('devoluciones.store') }}">
        @csrf
        <input type="hidden" name="cod_factura" value="{{ $factura->num_factura }}">
        <table class="table align-middle">
            <thead class="table-light"><tr><th></th><th>Artículo</th><th class="text-center">Cant. facturada</th></tr></thead>
            @foreach ($detalles as $d)
                <tr>
                    <td><input type="radio" name="cod_articulo" value="{{ $d->cod_articulo }}" class="form-check-input" @checked(old('cod_articulo') == $d->cod_articulo) required></td>
                    <td>{{ $d->articulo->descripcion }}</td><td class="text-center">{{ $d->cantidad }}</td>
                </tr>
            @endforeach
        </table>
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Cantidad a devolver</label><input type="number" min="1" name="cantidad" class="form-control" value="{{ old('cantidad', 1) }}" required></div>
            <div class="col-md-4"><label class="form-label">Motivo</label>
                <select name="motivo" class="form-select">@foreach ($motivos as $mo)<option @selected(old('motivo') == $mo)>{{ $mo }}</option>@endforeach</select></div>
        </div>
        <button class="btn btn-warning mt-4">Registrar devolución</button>
        <div class="form-text">El artículo regresará automáticamente al inventario.</div>
    </form>
    @endif
</div></div>
@endif
@endsection
