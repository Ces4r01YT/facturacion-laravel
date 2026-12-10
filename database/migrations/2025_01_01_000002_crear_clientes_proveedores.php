<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cliente', function (Blueprint $t) {
            $t->string('documento', 15)->primary();
            $t->unsignedInteger('cod_tipo_documento');
            $t->string('nombres', 30);
            $t->string('apellidos', 30);
            $t->string('direccion', 20)->nullable();
            $t->unsignedInteger('cod_ciudad');
            $t->string('telefono', 20)->nullable();

            $t->foreign('cod_tipo_documento')->references('id_tipo_documento')->on('tipo_de_documento');
            $t->foreign('cod_ciudad')->references('codigo_ciudad')->on('ciudad');
        });

        Schema::create('proveedor', function (Blueprint $t) {
            $t->string('no_documento', 20)->primary();
            $t->unsignedInteger('cod_tipo_documento');
            $t->string('nombre', 20);
            $t->string('apellido', 20);
            $t->string('nombre_comercial', 20);
            $t->string('direccion', 20)->nullable();
            $t->unsignedInteger('cod_ciudad');
            $t->string('telefono', 15)->nullable();

            $t->foreign('cod_tipo_documento')->references('id_tipo_documento')->on('tipo_de_documento');
            $t->foreign('cod_ciudad')->references('codigo_ciudad')->on('ciudad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedor');
        Schema::dropIfExists('cliente');
    }
};
