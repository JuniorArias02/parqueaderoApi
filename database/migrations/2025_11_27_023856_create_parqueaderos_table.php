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
        Schema::create('parqueaderos', function (Blueprint $table) {
            $table->id();
            $table->integer('numero')->nullable();
            $table->string('nombre', 150);
            $table->string('tipo', 50)->default('publico');
            $table->string('estado', 50)->default('activo');
            $table->foreignId('pais_id')->constrained('paises');
            $table->string('direccion', 255)->nullable();
            $table->decimal('lat', 10, 7)->nullable();
            $table->decimal('lng', 10, 7)->nullable();
            $table->integer('capacidad')->default(0);
            $table->integer('ocupacion_actual')->default(0);
            $table->string('qr_code', 255)->nullable();
            $table->string('foto_principal', 255)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parqueaderos');
    }
};
