<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // CREATE TABLE
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('especie', 50);
            $table->string('raza', 100)->nullable();
            $table->unsignedInteger('edad');
            $table->timestamps();
        });
    }

    // DROP TABLE
    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
