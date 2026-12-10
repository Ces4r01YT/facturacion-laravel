<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('factura', function (Blueprint $t) {
            $t->string('num_factura', 20)->primary();
            $t->string('cod_cliente', 15);
            $t->string('nombre_empleado', 30);
            $t->date('fecha_facturacion');
            $t->unsignedInteger('cod_formapago');
            $t->decimal('total_factura', 10, 0);
            $t->decimal('iva', 10, 0);

            $t->foreign('cod_cliente')->references('documento')->on('cliente');
            $t->foreign('cod_formapago')->references('id_formapago')->on('forma_de_pago');
        });

        Schema::create('detalle_factura', function (Blueprint $t) {
            $t->string('cod_factura', 20);
            $t->unsignedInteger('cod_articulo');
            $t->integer('cantidad');
            $t->decimal('total', 10, 0);

            $t->primary(['cod_factura', 'cod_articulo']);
            $t->foreign('cod_factura')->references('num_factura')->on('factura')->cascadeOnDelete();
            $t->foreign('cod_articulo')->references('id_articulo')->on('articulo');
        });

        Schema::create('devolucion', function (Blueprint $t) {
            $t->string('cod_detallefactura', 20);
            $t->unsignedInteger('cod_detallearticulo');
            $t->string('motivo', 15);
            $t->date('fecha_devolucion');
            $t->integer('cantidad');

            $t->primary(['cod_detallefactura', 'cod_detallearticulo']);
            $t->foreign(['cod_detallefactura', 'cod_detallearticulo'])
              ->references(['cod_factura', 'cod_articulo'])->on('detalle_factura')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devolucion');
        Schema::dropIfExists('detalle_factura');
        Schema::dropIfExists('factura');
    }
};
