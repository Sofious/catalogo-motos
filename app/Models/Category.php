<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['nombre'];

    public function repuestos()
    {
        return $this->hasMany(Part::class, 'categoria_id');
    }
}
