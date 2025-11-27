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
        Schema::create('visitas_parqueaderos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parqueadero_id')->constrained('parqueaderos');
            $table->foreignId('usuarios_id')->constrained('usuarios');
            $table->timestamp('fecha');
            $table->string('ip', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitas_parqueaderos');
    }
};
