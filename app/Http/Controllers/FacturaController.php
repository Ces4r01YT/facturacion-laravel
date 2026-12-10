<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Cliente;
use App\Models\Devolucion;
use App\Models\Factura;
use App\Models\FormaPago;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacturaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $facturas = Factura::with(['cliente', 'formaPago'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('num_factura', 'like', "%$q%")
                  ->orWhere('cod_cliente', 'like', "%$q%")
                  ->orWhereHas('cliente', fn ($c) => $c->where('nombres', 'like', "%$q%")->orWhere('apellidos', 'like', "%$q%"));
            }))
            ->orderByDesc('num_factura')->paginate(10)->withQueryString();

        return view('facturas.index', compact('facturas', 'q'));
    }

    public function create()
    {
        return view('facturas.create', [
            'clientes' => Cliente::orderBy('apellidos')->get(),
            'formasPago' => FormaPago::all(),
            'articulos' => Articulo::where('stock', '>', 0)->orderBy('descripcion')
                ->get(['id_articulo', 'descripcion', 'precio_venta', 'stock']),
            'iva' => config('facturacion.iva'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cod_cliente' => 'required|exists:cliente,documento',
            'nombre_empleado' => 'required|string|max:30',
            'fecha_facturacion' => 'required|date',
            'cod_formapago' => 'required|exists:forma_de_pago,id_formapago',
            'items' => 'required|array|min:1',
            'items.*.id_articulo' => 'required|distinct|exists:articulo,id_articulo',
            'items.*.cantidad' => 'required|integer|min:1',
        ], [
            'items.required' => 'Debe agregar al menos un artículo a la factura.',
            'items.min' => 'Debe agregar al menos un artículo a la factura.',
            'items.*.id_articulo.distinct' => 'Hay artículos repetidos en la factura.',
        ]);

        $numero = DB::transaction(function () use ($data) {
            $ids = collect($data['items'])->pluck('id_articulo');
            $articulos = Articulo::whereIn('id_articulo', $ids)->lockForUpdate()->get()->keyBy('id_articulo');

            // 1) Validar stock disponible
            foreach ($data['items'] as $i => $item) {
                $art = $articulos[$item['id_articulo']];
                if ($item['cantidad'] > $art->stock) {
                    throw ValidationException::withMessages([
                        "items.$i.cantidad" => "Stock insuficiente de «{$art->descripcion}» (disponible: {$art->stock}).",
                    ]);
                }
            }

            // 2) Calcular totales
            $subtotal = 0;
            $lineas = [];
            foreach ($data['items'] as $item) {
                $art = $articulos[$item['id_articulo']];
                $total = $art->precio_venta * $item['cantidad'];
                $subtotal += $total;
                $lineas[] = ['cod_articulo' => $art->id_articulo, 'cantidad' => $item['cantidad'], 'total' => $total];
            }
            $iva = (int) round($subtotal * config('facturacion.iva'));

            // 3) Número correlativo
            $serie = config('facturacion.serie');
            $ultimo = Factura::lockForUpdate()->orderByDesc('num_factura')->value('num_factura');
            $siguiente = $ultimo ? ((int) (explode('-', $ultimo)[1] ?? 0)) + 1 : 1;
            $numero = sprintf('%s-%08d', $serie, $siguiente);

            // 4) Guardar factura, detalle y descontar stock
            Factura::create([
                'num_factura' => $numero,
                'cod_cliente' => $data['cod_cliente'],
                'nombre_empleado' => $data['nombre_empleado'],
                'fecha_facturacion' => $data['fecha_facturacion'],
                'cod_formapago' => $data['cod_formapago'],
                'total_factura' => $subtotal + $iva,
                'iva' => $iva,
            ]);

            foreach ($lineas as $l) {
                DB::table('detalle_factura')->insert($l + ['cod_factura' => $numero]);
                Articulo::where('id_articulo', $l['cod_articulo'])->decrement('stock', $l['cantidad']);
            }

            return $numero;
        });

        return redirect()->route('facturas.show', $numero)->with('ok', "Factura $numero generada correctamente.");
    }

    public function show(string $factura)
    {
        $factura = Factura::with(['cliente.tipoDocumento', 'formaPago', 'detalles.articulo'])->findOrFail($factura);
        $devueltos = Devolucion::where('cod_detallefactura', $factura->num_factura)->get()->keyBy('cod_detallearticulo');

        return view('facturas.show', compact('factura', 'devueltos'));
    }
}
