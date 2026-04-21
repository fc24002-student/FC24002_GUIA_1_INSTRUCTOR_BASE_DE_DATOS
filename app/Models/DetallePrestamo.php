<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePrestamo extends Model
{
    protected $fillable = ['prestamo_id', 'libro_id', 'cantidad'];

    public function prestamo()
    {
        return $this->belongsTo(Prestamo::class);
    }

    public function libro()
    {
        return $this->belongsTo(Libro::class);
    }
}
