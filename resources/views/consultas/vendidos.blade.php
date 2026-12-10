@extends('layouts.app')
@section('titulo', 'Artículos más vendidos')
@section('contenido')
@php $m = config('facturacion.moneda'); @endphp
<form method="GET" class="row g-2 align-items-end mb-3" style="max-width:520px">
    <div class="col"><label class="form-label">Desde</label><input type="date" name="desde" value="{{ $desde }}" class="form-control"></div>
    <div class="col"><label class="form-label">Hasta</label><input type="date" name="hasta" value="{{ $hasta }}" class="form-control"></div>
    <div class="col-auto"><button class="btn btn-primary">Consultar</button></div>
</form>
<div class="card"><table class="table table-hover mb-0">
    <thead class="table-light"><tr><th>#</th><th>Artículo</th><th class="text-center">Unidades</th><th class="text-end">Importe</th></tr></thead>
    @forelse ($ranking as $i => $r)
        <tr><td>{{ $i + 1 }}</td><td>{{ $r->descripcion }}</td><td class="text-center">{{ $r->unidades }}</td><td class="text-end">{{ $m }} {{ number_format($r->importe) }}</td></tr>
    @empty
        <tr><td colspan="4" class="text-center text-muted py-4">Sin ventas en el periodo.</td></tr>
    @endforelse
</table></div>
@endsection
