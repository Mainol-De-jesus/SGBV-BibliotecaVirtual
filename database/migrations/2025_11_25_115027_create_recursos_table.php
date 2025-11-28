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
        Schema::create('recursos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->foreignId('autor_id')->constrained('autores')->onDelete('cascade');
            $table->foreignId('editorial_id')->nullable()->constrained('editoriales')->onDelete('set null');
            $table->foreignId('tipo_recurso_id')->constrained('tipos_recursos')->onDelete('cascade');
            $table->string('imagen')->nullable();  // portada
            $table->string('audio')->nullable();   // archivo de audiolibro
            $table->text('descripcion')->nullable();
            $table->integer('cantidad')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recursos');
    }
};
