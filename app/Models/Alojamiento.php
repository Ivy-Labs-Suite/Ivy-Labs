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
	public function reservas()
{
    	return $this->hasMany(Reserva::class);
}

public function calendarios()

{
    return $this->hasMany(Calendario::class);
}
}