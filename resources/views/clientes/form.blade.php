@extends('layouts.app')
@section('titulo', $cliente->exists ? 'Editar cliente' : 'Registrar cliente')
@section('contenido')
<div class="card" style="max-width:760px"><div class="card-body">
<form method="POST" action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}">
    @csrf @if ($cliente->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Tipo de documento</label>
            <select name="cod_tipo_documento" class="form-select" required>
                @foreach ($tipos as $t)<option value="{{ $t->id_tipo_documento }}" @selected(old('cod_tipo_documento', $cliente->cod_tipo_documento) == $t->id_tipo_documento)>{{ $t->descripcion }}</option>@endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">N.º de documento</label>
            <input name="documento" class="form-control" maxlength="15" value="{{ old('documento', $cliente->documento) }}" @if($cliente->exists) disabled @endif required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Teléfono</label>
            <input name="telefono" class="form-control" maxlength="20" value="{{ old('telefono', $cliente->telefono) }}">
        </div>
        <div class="col-md-6"><label class="form-label">Nombres</label><input name="nombres" class="form-control" maxlength="30" value="{{ old('nombres', $cliente->nombres) }}" required></div>
        <div class="col-md-6"><label class="form-label">Apellidos</label><input name="apellidos" class="form-control" maxlength="30" value="{{ old('apellidos', $cliente->apellidos) }}" required></div>
        <div class="col-md-8"><label class="form-label">Dirección</label><input name="direccion" class="form-control" maxlength="20" value="{{ old('direccion', $cliente->direccion) }}"></div>
        <div class="col-md-4">
            <label class="form-label">Ciudad</label>
            <select name="cod_ciudad" class="form-select" required>
                @foreach ($ciudades as $c)<option value="{{ $c->codigo_ciudad }}" @selected(old('cod_ciudad', $cliente->cod_ciudad) == $c->codigo_ciudad)>{{ $c->nombre_ciudad }}</option>@endforeach
            </select>
        </div>
    </div>
    <div class="mt-4"><button class="btn btn-primary">Guardar</button> <a href="{{ route('clientes.index') }}" class="btn btn-link">Cancelar</a></div>
</form></div></div>
@endsection
