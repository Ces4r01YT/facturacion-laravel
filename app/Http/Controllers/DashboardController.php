<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Factura;
use App\Models\Proveedor;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('dashboard', [
            'totalClientes' => Cliente::count(),
            'totalProveedores' => Proveedor::count(),
            'totalArticulos' => Articulo::count(),
            'ventasHoy' => Factura::whereDate('fecha_facturacion', today())->sum('total_factura'),
            'stockBajo' => Articulo::where('stock', '<=', config('facturacion.stock_minimo'))->orderBy('stock')->limit(8)->get(),
            'ultimas' => Factura::with('cliente')->orderByDesc('num_factura')->limit(6)->get(),
        ]);
    }
}
