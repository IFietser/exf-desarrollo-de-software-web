<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nombre',
        'precio',
        'stock',
    ];

    protected $appends = ['precio_con_iva'];

    public function getPrecioConIvaAttribute()
    {
        return round($this->precio * 1.19, 2);
    }
}
