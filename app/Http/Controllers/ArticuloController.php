<?php

namespace App\Http\Controllers;

use App\Models\Articulo;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ArticuloController extends Controller
{
    private function reglas(): array
    {
        return [
            'descripcion' => 'required|string|max:30',
            'precio_venta' => 'required|integer|min:0',
            'precio_costo' => 'required|integer|min:0',
            'stock' => 'required|integer|min:0',
            'cod_tipo_articulo' => 'required|exists:tipo_articulo,id_tipoarticulo',
            'cod_proveedor' => 'required|exists:proveedor,no_documento',
            'fecha_ingreso' => 'required|date',
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $articulos = Articulo::with(['tipo', 'proveedor'])
            ->when($q !== '', fn ($query) => $query->where('descripcion', 'like', "%$q%"))
            ->orderBy('descripcion')->paginate(10)->withQueryString();

        return view('articulos.index', compact('articulos', 'q'));
    }

    public function create()
    {
        return view('articulos.form', [
            'articulo' => new Articulo(['fecha_ingreso' => now()->toDateString(), 'stock' => 0]),
            'tipos' => TipoArticulo::all(),
            'proveedores' => Proveedor::orderBy('nombre_comercial')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Articulo::create($request->validate($this->reglas()));
        return redirect()->route('articulos.index')->with('ok', 'Artículo registrado correctamente.');
    }

    public function edit(Articulo $articulo)
    {
        return view('articulos.form', [
            'articulo' => $articulo,
            'tipos' => TipoArticulo::all(),
            'proveedores' => Proveedor::orderBy('nombre_comercial')->get(),
        ]);
    }

    public function update(Request $request, Articulo $articulo)
    {
        $articulo->update($request->validate($this->reglas()));
        return redirect()->route('articulos.index')->with('ok', 'Artículo actualizado.');
    }

    public function destroy(Articulo $articulo)
    {
        try {
            $articulo->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el artículo figura en facturas.');
        }
        return redirect()->route('articulos.index')->with('ok', 'Artículo eliminado.');
    }

    // ---- Actualizar stock (inventario) ----
    public function stockForm(Articulo $articulo)
    {
        return view('articulos.stock', compact('articulo'));
    }

    public function stockUpdate(Request $request, Articulo $articulo)
    {
        $data = $request->validate([
            'operacion' => 'required|in:entrada,salida,establecer',
            'cantidad' => 'required|integer|min:0',
        ]);

        $nuevo = match ($data['operacion']) {
            'entrada' => $articulo->stock + $data['cantidad'],
            'salida' => $articulo->stock - $data['cantidad'],
            'establecer' => $data['cantidad'],
        };

        if ($nuevo < 0) {
            return back()->withInput()->withErrors(['cantidad' => 'El stock no puede quedar negativo.']);
        }

        $articulo->update(['stock' => $nuevo]);
        return redirect()->route('articulos.index')->with('ok', "Stock actualizado: {$articulo->descripcion} ahora tiene $nuevo unidades.");
    }
}
