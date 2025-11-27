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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_ticket', 100)->unique();
            $table->foreignId('vehiculo_id')->constrained('vehiculos');
            $table->foreignId('empleado_id')->constrained('empleados');
            $table->foreignId('parqueadero_id')->constrained('parqueaderos');
            $table->timestamp('fecha_entrada');
            $table->timestamp('fecha_salida')->nullable();
            $table->decimal('valor', 10, 2)->nullable();
            $table->string('estado', 50)->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
