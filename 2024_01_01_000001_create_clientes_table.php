<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('telefono');
            $table->text('domicilio')->nullable();
            $table->string('identificacion')->nullable(); // RFC, INE, etc.
            $table->json('referencias_personales')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'moroso'])->default('activo');
            $table->integer('calificacion')->default(5)->comment('1-10, historial de pagos');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
