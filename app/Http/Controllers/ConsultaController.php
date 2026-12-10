<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\FormaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ConsultaController extends Controller
{
    public function ventas(Request $request)
    {
        $desde = $request->query('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->query('hasta', now()->toDateString());

        $query = Factura::with(['cliente', 'formaPago'])
            ->whereBetween('fecha_facturacion', [$desde, $hasta])
            ->when($request->filled('cliente'), fn ($q) => $q->where('cod_cliente', $request->query('cliente')))
            ->when($request->filled('forma_pago'), fn ($q) => $q->where('cod_formapago', $request->query('forma_pago')));

        return view('consultas.ventas', [
            'facturas' => (clone $query)->orderByDesc('num_factura')->get(),
            'sumaTotal' => (clone $query)->sum('total_factura'),
            'sumaIva' => (clone $query)->sum('iva'),
            'clientes' => Cliente::orderBy('apellidos')->get(),
            'formasPago' => FormaPago::all(),
            'filtros' => compact('desde', 'hasta'),
        ]);
    }

    public function stock(Request $request)
    {
        $umbral = (int) $request->query('umbral', config('facturacion.stock_minimo'));
        $articulos = Articulo::with(['tipo', 'proveedor'])->where('stock', '<=', $umbral)->orderBy('stock')->get();
        $valorInventario = Articulo::sum(DB::raw('stock * precio_costo'));

        return view('consultas.stock', compact('articulos', 'umbral', 'valorInventario'));
    }

    public function masVendidos(Request $request)
    {
        $desde = $request->query('desde', now()->startOfMonth()->toDateString());
        $hasta = $request->query('hasta', now()->toDateString());

        $ranking = DB::table('detalle_factura as d')
            ->join('factura as f', 'f.num_factura', '=', 'd.cod_factura')
            ->join('articulo as a', 'a.id_articulo', '=', 'd.cod_articulo')
            ->whereBetween('f.fecha_facturacion', [$desde, $hasta])
            ->groupBy('a.id_articulo', 'a.descripcion')
            ->orderByDesc(DB::raw('SUM(d.cantidad)'))
            ->limit(10)
            ->get([
                'a.descripcion',
                DB::raw('SUM(d.cantidad) as unidades'),
                DB::raw('SUM(d.total) as importe'),
            ]);

        return view('consultas.vendidos', compact('ranking', 'desde', 'hasta'));
    }
}
