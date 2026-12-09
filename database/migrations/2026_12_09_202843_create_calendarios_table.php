<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('calendarios', function (Blueprint $table) {
        $table->id();
        $table->foreignId('alojamiento_id')->constrained()->cascadeOnDelete();
        $table->string('plataforma');
        $table->string('url', 2000);
        $table->timestamps();
    });

     //Para tener en cuenta, airbnb rsvas y no olvidar.
    DB::table('alojamientos')
        ->whereNotNull('url_ical')
        ->where('url_ical', '!=', '')
        ->get()
        ->each(function ($a) {
            DB::table('calendarios')->insert([
                'alojamiento_id' => $a->id,
                'plataforma' => 'airbnb',
                'url' => $a->url_ical,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });
}

public function down(): void
    {
        Schema::dropIfExists('calendarios');
    }
};