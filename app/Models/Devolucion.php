<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devolucion extends Model
{
    protected $table = 'devolucion';
    protected $primaryKey = null;      // clave compuesta (cod_detallefactura, cod_detallearticulo)
    public $incrementing = false;
    public $timestamps = false;
    protected $fillable = ['cod_detallefactura', 'cod_detallearticulo', 'motivo', 'fecha_devolucion', 'cantidad'];
    protected $casts = ['fecha_devolucion' => 'date:Y-m-d'];

    public function factura() { return $this->belongsTo(Factura::class, 'cod_detallefactura', 'num_factura'); }
    public function articulo() { return $this->belongsTo(Articulo::class, 'cod_detallearticulo', 'id_articulo'); }
}
