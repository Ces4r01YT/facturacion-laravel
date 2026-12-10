<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Proveedor;
use App\Models\TipoDocumento;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ProveedorController extends Controller
{
    private function reglas(bool $nuevo): array
    {
        return [
            'no_documento' => $nuevo ? 'required|string|max:20|unique:proveedor,no_documento' : 'prohibited',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombre' => 'required|string|max:20',
            'apellido' => 'required|string|max:20',
            'nombre_comercial' => 'required|string|max:20',
            'direccion' => 'nullable|string|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|string|max:15',
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $proveedores = Proveedor::with(['tipoDocumento', 'ciudad'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('no_documento', 'like', "%$q%")
                  ->orWhere('nombre_comercial', 'like', "%$q%")
                  ->orWhere('nombre', 'like', "%$q%")
                  ->orWhere('apellido', 'like', "%$q%");
            }))
            ->orderBy('nombre_comercial')->paginate(10)->withQueryString();

        return view('proveedores.index', compact('proveedores', 'q'));
    }

    public function create()
    {
        return view('proveedores.form', [
            'proveedor' => new Proveedor(),
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Proveedor::create($request->validate($this->reglas(true)));
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor registrado correctamente.');
    }

    public function edit(Proveedor $proveedor)
    {
        return view('proveedores.form', [
            'proveedor' => $proveedor,
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
        ]);
    }

    public function update(Request $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validate($this->reglas(false)));
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor actualizado.');
    }

    public function destroy(Proveedor $proveedor)
    {
        try {
            $proveedor->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el proveedor tiene artículos asociados.');
        }
        return redirect()->route('proveedores.index')->with('ok', 'Proveedor eliminado.');
    }
}
