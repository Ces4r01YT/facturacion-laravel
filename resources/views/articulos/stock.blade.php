@extends('layouts.app')
@section('titulo', 'Actualizar stock')
@section('contenido')
<div class="card" style="max-width:520px"><div class="card-body">
    <h5>{{ $articulo->descripcion }}</h5>
    <p class="text-muted">Stock actual: <strong>{{ $articulo->stock }}</strong> unidades</p>
    <form method="POST" action="{{ route('articulos.stock.update', $articulo) }}">
        @csrf @method('PUT')
        <div class="mb-3">
            <label class="form-label">Operación</label>
            <select name="operacion" class="form-select">
                <option value="entrada" @selected(old('operacion') == 'entrada')>Entrada (sumar unidades)</option>
                <option value="salida" @selected(old('operacion') == 'salida')>Salida / merma (restar unidades)</option>
                <option value="establecer" @selected(old('operacion') == 'establecer')>Establecer stock exacto (conteo físico)</option>
            </select>
        </div>
        <div class="mb-3"><label class="form-label">Cantidad</label><input type="number" min="0" name="cantidad" class="form-control" value="{{ old('cantidad') }}" required></div>
        <button class="btn btn-success">Actualizar stock</button> <a href="{{ route('articulos.index') }}" class="btn btn-link">Cancelar</a>
    </form>
</div></div>
@endsection
