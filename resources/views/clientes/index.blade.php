@extends('layouts.app')
@section('titulo', 'Clientes')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar por documento, nombre o teléfono" style="width:340px">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i> Buscar</button>
        @if ($q)<a href="{{ route('clientes.index') }}" class="btn btn-link">Limpiar</a>@endif
    </form>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo cliente</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Documento</th><th>Tipo</th><th>Nombres y apellidos</th><th>Ciudad</th><th>Teléfono</th><th></th></tr></thead>
    <tbody>
    @forelse ($clientes as $c)
        <tr>
            <td>{{ $c->documento }}</td><td>{{ $c->tipoDocumento->descripcion }}</td>
            <td>{{ $c->nombre_completo }}</td><td>{{ $c->ciudad->nombre_ciudad }}</td><td>{{ $c->telefono }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('clientes.edit', $c) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('clientes.destroy', $c) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este cliente?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Sin resultados.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $clientes->links('pagination::bootstrap-5') }}</div>
@endsection
