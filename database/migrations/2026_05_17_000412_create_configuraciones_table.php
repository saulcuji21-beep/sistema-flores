<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuraciones', function (Blueprint $table) {
            $table->id();

            $table->string('empresa_nombre')->default('Sistema Flores');
            $table->string('empresa_ruc')->nullable();
            $table->string('empresa_telefono')->nullable();
            $table->string('empresa_email')->nullable();
            $table->string('empresa_pais')->default('Ecuador');
            $table->string('empresa_ciudad')->nullable();
            $table->string('empresa_direccion')->nullable();
            $table->text('empresa_mensaje')->nullable();

            $table->boolean('auto_po')->default(true);
            $table->boolean('alertas_admin')->default(true);
            $table->boolean('mostrar_ganancias')->default(true);
            $table->boolean('confirmar_eliminar')->default(true);

            $table->string('moneda')->default('$');
            $table->decimal('iva', 5, 2)->default(12.00);
            $table->string('formato_fecha')->default('dd/mm/yyyy');

            $table->string('color_principal')->default('green');
            $table->string('modo_interfaz')->default('claro');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuraciones');
    }
};
