<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Prestamo extends Model {
    protected $table = 'prestamos';
    protected $fillable = ['usuario_nombre', 'fecha_prestamo', 'fecha_devolucion'];
    public $timestamps = true;

    public function detalles()
{
    return $this->hasMany(DetallePrestamo::class, 'id_prestamo');
}
}