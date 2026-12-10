@extends('layouts.app')
@section('titulo', 'Proveedores')
@section('contenido')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Buscar proveedor" style="width:300px">
        <button class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('proveedores.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo proveedor</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
    <thead class="table-light"><tr><th>Documento</th><th>Nombre comercial</th><th>Contacto</th><th>Ciudad</th><th>Teléfono</th><th></th></tr></thead>
    <tbody>
    @forelse ($proveedores as $p)
        <tr>
            <td>{{ $p->tipoDocumento->descripcion }} {{ $p->no_documento }}</td>
            <td>{{ $p->nombre_comercial }}</td><td>{{ $p->nombre }} {{ $p->apellido }}</td>
            <td>{{ $p->ciudad->nombre_ciudad }}</td><td>{{ $p->telefono }}</td>
            <td class="text-end text-nowrap">
                <a href="{{ route('proveedores.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('proveedores.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('¿Eliminar este proveedor?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-center text-muted py-4">Sin resultados.</td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $proveedores->links('pagination::bootstrap-5') }}</div>
@endsection
