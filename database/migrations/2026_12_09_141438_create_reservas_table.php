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
        Schema::create('reservas', function (Blueprint $table) {
    $table->id();
    $table->foreignId('alojamiento_id')->constrained()->cascadeOnDelete();
    $table->string('nombre_huesped');
    $table->date('fecha_entrada');
    $table->date('fecha_salida');
    $table->string('origen')->default('manual');
    $table->string('uid_ical')->nullable();
    $table->timestamps();
    $table->unique(['alojamiento_id', 'uid_ical']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservas');
    }
};
