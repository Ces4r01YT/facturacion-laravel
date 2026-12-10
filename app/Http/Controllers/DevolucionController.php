<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\DetalleFactura;
use App\Models\Devolucion;
use App\Models\Factura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DevolucionController extends Controller
{
    public const MOTIVOS = ['Defectuoso', 'Error de pedido', 'Vencido', 'Cambio', 'Otro'];

    public function index()
    {
        $devoluciones = Devolucion::with(['articulo', 'factura.cliente'])
            ->orderByDesc('fecha_devolucion')->paginate(10);

        return view('devoluciones.index', compact('devoluciones'));
    }

    public function create(Request $request)
    {
        $factura = null;
        $detalles = collect();

        if ($num = trim((string) $request->query('factura'))) {
            $factura = Factura::with('cliente')->find($num);
            if (! $factura) {
                return view('devoluciones.create', ['factura' => null, 'detalles' => $detalles, 'motivos' => self::MOTIVOS, 'buscado' => $num]);
            }
            $devueltos = Devolucion::where('cod_detallefactura', $num)->pluck('cod_detallearticulo')->all();
            $detalles = $factura->detalles()->with('articulo')->get()
                ->reject(fn ($d) => in_array($d->cod_articulo, $devueltos));
        }

        return view('devoluciones.create', ['factura' => $factura, 'detalles' => $detalles, 'motivos' => self::MOTIVOS, 'buscado' => $num ?? null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cod_factura' => 'required|exists:factura,num_factura',
            'cod_articulo' => 'required|integer|exists:articulo,id_articulo',
            'cantidad' => 'required|integer|min:1',
            'motivo' => 'required|in:' . implode(',', self::MOTIVOS),
        ]);

        DB::transaction(function () use ($data) {
            $detalle = DetalleFactura::where('cod_factura', $data['cod_factura'])
                ->where('cod_articulo', $data['cod_articulo'])->first();

            if (! $detalle) {
                throw ValidationException::withMessages(['cod_articulo' => 'El artículo no pertenece a esa factura.']);
            }
            if (Devolucion::where('cod_detallefactura', $data['cod_factura'])->where('cod_detallearticulo', $data['cod_articulo'])->exists()) {
                throw ValidationException::withMessages(['cod_articulo' => 'Este artículo ya fue devuelto en esta factura.']);
            }
            if ($data['cantidad'] > $detalle->cantidad) {
                throw ValidationException::withMessages(['cantidad' => "No puede devolver más de lo facturado ({$detalle->cantidad})."]);
            }

            Devolucion::create([
                'cod_detallefactura' => $data['cod_factura'],
                'cod_detallearticulo' => $data['cod_articulo'],
                'motivo' => $data['motivo'],
                'fecha_devolucion' => now()->toDateString(),
                'cantidad' => $data['cantidad'],
            ]);

            // El artículo regresa al inventario
            Articulo::where('id_articulo', $data['cod_articulo'])->increment('stock', $data['cantidad']);
        });

        return redirect()->route('devoluciones.index')->with('ok', 'Devolución registrada y stock actualizado.');
    }
}
