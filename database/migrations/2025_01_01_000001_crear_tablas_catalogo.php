<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipo_de_documento', function (Blueprint $t) {
            $t->increments('id_tipo_documento');
            $t->string('descripcion', 10);
        });

        Schema::create('ciudad', function (Blueprint $t) {
            $t->increments('codigo_ciudad');
            $t->string('nombre_ciudad', 30);
        });

        Schema::create('tipo_articulo', function (Blueprint $t) {
            $t->increments('id_tipoarticulo');
            $t->string('descripcion_articulo', 30);
        });

        Schema::create('forma_de_pago', function (Blueprint $t) {
            $t->increments('id_formapago');
            $t->string('descripcion_formapago', 20);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forma_de_pago');
        Schema::dropIfExists('tipo_articulo');
        Schema::dropIfExists('ciudad');
        Schema::dropIfExists('tipo_de_documento');
    }
};
