@extends('layouts.app')
@section('titulo', 'Realizar venta (facturar)')
@section('contenido')
<form method="POST" action="{{ route('facturas.store') }}" id="form-factura">
    @csrf
    <div class="card mb-3"><div class="card-body"><div class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Cliente (documento)</label>
            <input list="lista-clientes" name="cod_cliente" class="form-control" value="{{ old('cod_cliente', request('cliente')) }}" placeholder="Escriba documento o nombre" autocomplete="off" required>
            <datalist id="lista-clientes">
                @foreach ($clientes as $c)<option value="{{ $c->documento }}">{{ $c->nombre_completo }}</option>@endforeach
            </datalist>
            <div class="form-text"><a href="{{ route('clientes.create') }}" target="_blank">¿Cliente nuevo? Regístrelo</a></div>
        </div>
        <div class="col-md-3"><label class="form-label">Empleado / vendedor</label><input name="nombre_empleado" class="form-control" maxlength="30" value="{{ old('nombre_empleado') }}" required></div>
        <div class="col-md-2"><label class="form-label">Fecha</label><input type="date" name="fecha_facturacion" class="form-control" value="{{ old('fecha_facturacion', now()->toDateString()) }}" required></div>
        <div class="col-md-3">
            <label class="form-label">Forma de pago</label>
            <select name="cod_formapago" class="form-select" required>
                @foreach ($formasPago as $fp)<option value="{{ $fp->id_formapago }}" @selected(old('cod_formapago') == $fp->id_formapago)>{{ $fp->descripcion_formapago }}</option>@endforeach
            </select>
        </div>
    </div></div></div>

    <div class="card mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Artículos</span>
            <button type="button" class="btn btn-sm btn-outline-primary" id="btn-agregar"><i class="bi bi-plus-lg"></i> Agregar artículo</button>
        </div>
        <div class="table-responsive"><table class="table align-middle mb-0">
            <thead class="table-light"><tr><th style="width:42%">Artículo</th><th style="width:12%">Cantidad</th><th class="text-end">Precio unit.</th><th class="text-end">Subtotal</th><th></th></tr></thead>
            <tbody id="lineas"></tbody>
        </table></div>
    </div>

    <div class="row justify-content-end"><div class="col-md-4">
        <table class="table table-sm">
            <tr><td>Subtotal</td><td class="text-end" id="t-sub">0</td></tr>
            <tr><td>IVA ({{ $iva * 100 }}%)</td><td class="text-end" id="t-iva">0</td></tr>
            <tr class="fw-bold fs-5"><td>TOTAL</td><td class="text-end" id="t-total">0</td></tr>
        </table>
        <button class="btn btn-success w-100 btn-lg"><i class="bi bi-check2-circle"></i> Generar factura</button>
    </div></div>
</form>

<script>
    const ARTICULOS = @json($articulos);
    const TASA_IVA = {{ $iva }};
    const MONEDA = @json(config('facturacion.moneda'));
    const ANTERIORES = @json(old('items', []));
    const fmt = n => MONEDA + ' ' + Math.round(n).toLocaleString('es-PE');
    const cuerpo = document.getElementById('lineas');
    let contador = 0;

    function agregarLinea(idSel = '', cant = 1) {
        const i = contador++;
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[${i}][id_articulo]" class="form-select sel" required>
                <option value="">— Seleccione —</option>
                ${ARTICULOS.map(a => `<option value="${a.id_articulo}" ${a.id_articulo == idSel ? 'selected' : ''}>${a.descripcion} (stock ${a.stock})</option>`).join('')}
            </select></td>
            <td><input type="number" min="1" name="items[${i}][cantidad]" class="form-control cant" value="${cant}" required></td>
            <td class="text-end pu">—</td><td class="text-end sub">—</td>
            <td class="text-end"><button type="button" class="btn btn-sm btn-outline-danger quitar"><i class="bi bi-x-lg"></i></button></td>`;
        cuerpo.appendChild(tr);
        recalcular();
    }

    function recalcular() {
        let subtotal = 0;
        cuerpo.querySelectorAll('tr').forEach(tr => {
            const art = ARTICULOS.find(a => a.id_articulo == tr.querySelector('.sel').value);
            const inputCant = tr.querySelector('.cant');
            if (art) { inputCant.max = art.stock; }
            const cant = parseInt(inputCant.value) || 0;
            const linea = art ? art.precio_venta * cant : 0;
            tr.querySelector('.pu').textContent = art ? fmt(art.precio_venta) : '—';
            tr.querySelector('.sub').textContent = art ? fmt(linea) : '—';
            subtotal += linea;
        });
        const iva = Math.round(subtotal * TASA_IVA);
        document.getElementById('t-sub').textContent = fmt(subtotal);
        document.getElementById('t-iva').textContent = fmt(iva);
        document.getElementById('t-total').textContent = fmt(subtotal + iva);
    }

    cuerpo.addEventListener('input', recalcular);
    cuerpo.addEventListener('change', recalcular);
    cuerpo.addEventListener('click', e => { const b = e.target.closest('.quitar'); if (b) { b.closest('tr').remove(); recalcular(); } });
    document.getElementById('btn-agregar').addEventListener('click', () => agregarLinea());

    const previas = Object.values(ANTERIORES);
    if (previas.length) previas.forEach(p => agregarLinea(p.id_articulo, p.cantidad)); else agregarLinea();
</script>
@endsection
