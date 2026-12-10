@extends('layouts.app')
@section('titulo', $proveedor->exists ? 'Editar proveedor' : 'Registrar proveedor')
@section('contenido')
<div class="card" style="max-width:760px"><div class="card-body">
<form method="POST" action="{{ $proveedor->exists ? route('proveedores.update', $proveedor) : route('proveedores.store') }}">
    @csrf @if ($proveedor->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select" required>
                @foreach ($tipos as $t)<option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $proveedor->cod_tipo_documento) == $t->id_tipo_documento)>{{ $t->descripcion }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4"><label class="form-label">N.º de documento</label><input name="no_documento" class="form-control" maxlength="20" value="{{ old('no_documento', $proveedor->no_documento) }}" @if($proveedor->exists) disabled @endif required></div>
        <div class="col-md-4"><label class="form-label">Teléfono</label><input name="telefono" class="form-control" maxlength="15" value="{{ old('telefono', $proveedor->telefono) }}"></div>
        <div class="col-md-6"><label class="form-label">Nombre</label><input name="nombre" class="form-control" maxlength="20" value="{{ old('nombre', $proveedor->nombre) }}" required></div>
        <div class="col-md-6"><label class="form-label">Apellido</label><input name="apellido" class="form-control" maxlength="20" value="{{ old('apellido', $proveedor->apellido) }}" required></div>
        <div class="col-md-6"><label class="form-label">Nombre comercial</label><input name="nombre_comercial" class="form-control" maxlength="20" value="{{ old('nombre_comercial', $proveedor->nombre_comercial) }}" required></div>
        <div class="col-md-6"><label class="form-label">Dirección</label><input name="direccion" class="form-control" maxlength="20" value="{{ old('direccion', $proveedor->direccion) }}"></div>
        <div class="col-md-6">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select" required>
                @foreach ($ciudades as $c)<option value="{{ $c->codigo_ciudad }}" @selected(old('cod_ciudad', $proveedor->cod_ciudad) == $c->codigo_ciudad)>{{ $c->nombre_ciudad }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Guardar</button> <a href="{{ route('proveedores.index') }}" class="btn btn-link">Cancelar</a></div>
</form></div></div>
@endsection
