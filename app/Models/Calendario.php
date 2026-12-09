<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Calendario extends Model
{
    protected $fillable = [
        'alojamiento_id',
        'plataforma',
        'url',
    ];

    public function alojamiento()
    {
        return $this->belongsTo(Alojamiento::class);
    }
}
