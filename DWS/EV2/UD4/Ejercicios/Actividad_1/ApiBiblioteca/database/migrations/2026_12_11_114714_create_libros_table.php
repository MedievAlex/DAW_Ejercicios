<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // CREATE TABLE
    public function up(): void
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->increments('id'); // Clave primaria y autoincremental
            $table->string('titulo', 150); // Obligatorio
            $table->string('autor', 100); // Obligatorio
            $table->string('genero', 50); // Obligatorio
            $table->unsignedInteger('aino_publicacion', 100); // Obligatorio
            $table->string('isbn', 20)->unique(); // Unico
            $table->boolean('disponible')->default(true); // Por defecto TRUE
            $table->timestamps('created_at'); // Automatico
            $table->timestamps('update_at'); // Automatico
        });
    }

    // DROP TABLE
    public function down(): void
    {
        Schema::dropIfExists('libros');
    }
};
