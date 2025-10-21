<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto_ARA extends Model
{
    // si la tabla se llama productos_ara
    protected $table = 'productos_ara';

    protected $fillable = ['nombre', 'descripcion', 'precio', 'stock'];
}
