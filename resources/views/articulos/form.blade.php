@extends('layouts.app')
@section('titulo', $articulo->exists ? 'Editar artículo' : 'Registrar artículo')
@section('contenido')
<div class="card" style="max-width:760px"><div class="card-body">
<form method="POST" action="{{ $articulo->exists ? route('articulos.update', $articulo) : route('articulos.store') }}">
    @csrf @if ($articulo->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Descripción</label><input name="descripcion" class="form-control" maxlength="30" value="{{ old('descripcion', $articulo->descripcion) }}" required></div>
        <div class="col-md-4">
            <label class="form-label">Tipo de artículo</label>
            <select name="cod_tipo_articulo" class="form-select" required>
                @foreach ($tipos as $t)<option value="{{ $t->id_tipoarticulo }}" @selected(old('cod_tipo_articulo', $articulo->cod_tipo_articulo) == $t->id_tipoarticulo)>{{ $t->descripcion_articulo }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Precio de costo</label><input type="number" min="0" name="precio_costo" class="form-control" value="{{ old('precio_costo', $articulo->precio_costo) }}" required></div>
        <div class="col-md-4"><label class="form-label">Precio de venta</label><input type="number" min="0" name="precio_venta" class="form-control" value="{{ old('precio_venta', $articulo->precio_venta) }}" required></div>
        <div class="col-md-4"><label class="form-label">Stock inicial</label><input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $articulo->stock) }}" required></div>
        <div class="col-md-8">
            <label class="form-label">Proveedor</label>
            <select name="cod_proveedor" class="form-select" required>
                @foreach ($proveedores as $p)<option value="{{ $p->no_documento }}" @selected(old('cod_proveedor', $articulo->cod_proveedor) == $p->no_documento)>{{ $p->nombre_comercial }} ({{ $p->no_documento }})</option>@endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">Fecha de ingreso</label><input type="date" name="fecha_ingreso" class="form-control" value="{{ old('fecha_ingreso', optional($articulo->fecha_ingreso)->format('Y-m-d')) }}" required></div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Guardar</button> <a href="{{ route('articulos.index') }}" class="btn btn-link">Cancelar</a></div>
</form></div></div>
@endsection
