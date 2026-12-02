<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    protected $fillable = ['nombre'];

    public function repuestos()
    {
        return $this->belongsToMany(Part::class);
    }
}
