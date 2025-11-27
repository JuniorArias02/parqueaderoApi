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
        Schema::create('tarifas_parqueadero', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parqueadero_id')->constrained('parqueaderos');
            $table->string('tipo_vehiculo', 50);
            $table->decimal('precio_hora', 10, 2)->nullable();
            $table->decimal('precio_dia', 10, 2)->nullable();
            $table->decimal('mensualidad', 10, 2)->nullable();
            $table->time('hora_inicio')->nullable();
            $table->time('hora_fin')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarifas_parqueadero');
    }
};
