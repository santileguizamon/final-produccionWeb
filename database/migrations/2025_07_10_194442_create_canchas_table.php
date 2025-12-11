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
        Schema::create('canchas', function (Blueprint $table) {
          $table->id();
          $table->string('nombre');
          $table->foreignId('tipo_id')->constrained('tipos_de_cancha')->onDelete('cascade');
          $table->string('ubicacion');
          $table->enum('estado', ['activa', 'inactiva'])->default('activa');
          $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('canchas');
    }
};
