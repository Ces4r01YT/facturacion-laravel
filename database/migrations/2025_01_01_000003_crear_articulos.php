<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articulo', function (Blueprint $t) {
            $t->increments('id_articulo');
            $t->string('descripcion', 30);
            $t->integer('precio_venta');
            $t->integer('precio_costo');
            $t->integer('stock')->default(0);
            $t->unsignedInteger('cod_tipo_articulo');
            $t->string('cod_proveedor', 20);
            $t->date('fecha_ingreso');

            $t->foreign('cod_tipo_articulo')->references('id_tipoarticulo')->on('tipo_articulo');
            $t->foreign('cod_proveedor')->references('no_documento')->on('proveedor');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articulo');
    }
};
