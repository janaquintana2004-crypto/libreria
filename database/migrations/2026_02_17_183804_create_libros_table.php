<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // Método para añadir cambios a la base de datos
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            //campos para la tabla de la base de datos
            $table->id();
            $table->string('nombre');        
            $table->string('autor');
            $table->string('editorial');
            $table->double('precio');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    //quitar los cambios de una migracion
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
