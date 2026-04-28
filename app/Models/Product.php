<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    // Esta lista define qué campos pueden ser llenados desde un formulario
    protected $fillable = [
        'nombre',
        'precio',
        'stock'
    ];
}