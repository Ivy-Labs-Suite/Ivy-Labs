<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable = ['nombre_huesped', 'fecha_entrada', 'fecha_salida', 'origen', 'uid_ical', 'tipo'];
    
    protected $casts = [
        'fecha_entrada' => 'date',
        'fecha_salida' => 'date',
    ];

    public function alojamiento()
    {
        return $this->belongsTo(Alojamiento::class);
    }
}