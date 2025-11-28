<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ajustes', function (Blueprint $table) {
            $table->id();
            $table ->string('Nombre');
            $table ->text('descripcion');
            $table ->text('direccion');
            $table ->string('telefonos');
            $table ->string('email');
            $table ->string('divisa');
            $table ->string('pagina_web');
            $table ->string('logo')->nullable();
            $table ->string('imagen_login')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ajustes');
    }
};
