<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Libro extends Model
{
    protected $table = 'libros';
    protected $fillable = ['titulo', 'isbn', 'id_categoria', 'publicacion'];
    public $timestamps = true;

public function categoria()
{
    return $this->belongsTo(Categoria::class, 'id_categoria');
}
}
