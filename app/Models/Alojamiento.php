<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Alojamiento extends Model
{
    protected $fillable = ['nombre', 'direccion', 'ciudad', 'url_ical'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
