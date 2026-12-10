<?php

namespace App\Http\Controllers;

use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\TipoDocumento;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class ClienteController extends Controller
{
    private function reglas(bool $nuevo, ?string $actual = null): array
    {
        return [
            'documento' => $nuevo ? 'required|string|max:15|unique:cliente,documento' : 'prohibited',
            'cod_tipo_documento' => 'required|exists:tipo_de_documento,id_tipo_documento',
            'nombres' => 'required|string|max:30',
            'apellidos' => 'required|string|max:30',
            'direccion' => 'nullable|string|max:20',
            'cod_ciudad' => 'required|exists:ciudad,codigo_ciudad',
            'telefono' => 'nullable|string|max:20',
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $clientes = Cliente::with(['tipoDocumento', 'ciudad'])
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('documento', 'like', "%$q%")
                  ->orWhere('nombres', 'like', "%$q%")
                  ->orWhere('apellidos', 'like', "%$q%")
                  ->orWhere('telefono', 'like', "%$q%");
            }))
            ->orderBy('apellidos')->paginate(10)->withQueryString();

        return view('clientes.index', compact('clientes', 'q'));
    }

    public function create()
    {
        return view('clientes.form', [
            'cliente' => new Cliente(),
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Cliente::create($request->validate($this->reglas(true)));
        return redirect()->route('clientes.index')->with('ok', 'Cliente registrado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.form', [
            'cliente' => $cliente,
            'tipos' => TipoDocumento::all(),
            'ciudades' => Ciudad::orderBy('nombre_ciudad')->get(),
        ]);
    }

    public function update(Request $request, Cliente $cliente)
    {
        $data = $request->validate($this->reglas(false));
        $cliente->update($data);
        return redirect()->route('clientes.index')->with('ok', 'Cliente actualizado.');
    }

    public function destroy(Cliente $cliente)
    {
        try {
            $cliente->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'No se puede eliminar: el cliente tiene facturas asociadas.');
        }
        return redirect()->route('clientes.index')->with('ok', 'Cliente eliminado.');
    }
}
