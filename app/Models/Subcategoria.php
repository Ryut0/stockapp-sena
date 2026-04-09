<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategoria extends Model
{
    use HasFactory;

    protected $fillable = ['nombre', 'descripcion', 'categoria_id'];
    protected $table = 'subcategorias';

    // Una subcategoria pertenece a una categoria
    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    // Una subcategoria tiene muchos productos
    public function productos()
    {
        return $this->hasMany(Producto::class);
    }
}
