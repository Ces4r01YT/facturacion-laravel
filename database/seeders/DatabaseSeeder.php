<?php

namespace Database\Seeders;

use App\Models\Articulo;
use App\Models\Ciudad;
use App\Models\Cliente;
use App\Models\FormaPago;
use App\Models\Proveedor;
use App\Models\TipoArticulo;
use App\Models\TipoDocumento;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['DNI', 'RUC', 'CE', 'PASAPORTE'] as $d) {
            TipoDocumento::create(['descripcion' => $d]);
        }
        foreach (['Arequipa', 'Lima', 'Cusco', 'Trujillo', 'Piura', 'Puno', 'Tacna'] as $c) {
            Ciudad::create(['nombre_ciudad' => $c]);
        }
        foreach (['Abarrotes', 'Bebidas', 'Limpieza', 'Electrónica', 'Útiles de oficina'] as $t) {
            TipoArticulo::create(['descripcion_articulo' => $t]);
        }
        foreach (['Efectivo', 'Tarjeta', 'Yape / Plin', 'Transferencia', 'Crédito'] as $f) {
            FormaPago::create(['descripcion_formapago' => $f]);
        }

        // ---- Datos de demostración ----
        Cliente::create(['documento' => '45871236', 'cod_tipo_documento' => 1, 'nombres' => 'Juan Carlos', 'apellidos' => 'Quispe Mamani', 'direccion' => 'Av. Ejército 123', 'cod_ciudad' => 1, 'telefono' => '954123456']);
        Cliente::create(['documento' => '20601234567', 'cod_tipo_documento' => 2, 'nombres' => 'Comercial', 'apellidos' => 'Andina SAC', 'direccion' => 'Calle Mercaderes 45', 'cod_ciudad' => 1, 'telefono' => '054223344']);

        Proveedor::create(['no_documento' => '20512345678', 'cod_tipo_documento' => 2, 'nombre' => 'Luis', 'apellido' => 'Ramos', 'nombre_comercial' => 'Distribuidora Sur', 'direccion' => 'Parque Industrial', 'cod_ciudad' => 1, 'telefono' => '054998877']);

        $hoy = now()->toDateString();
        foreach ([
            ['Arroz extra 5kg', 28, 22, 50, 1],
            ['Aceite vegetal 1L', 12, 9, 40, 1],
            ['Gaseosa 2L', 9, 6, 8, 2],
            ['Detergente 900g', 15, 11, 25, 3],
            ['Cuaderno A4 100h', 6, 4, 60, 5],
        ] as [$desc, $pv, $pc, $stock, $tipo]) {
            Articulo::create([
                'descripcion' => $desc, 'precio_venta' => $pv, 'precio_costo' => $pc,
                'stock' => $stock, 'cod_tipo_articulo' => $tipo,
                'cod_proveedor' => '20512345678', 'fecha_ingreso' => $hoy,
            ]);
        }
    }
}
