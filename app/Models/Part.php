<?php

namespace App\Models;

use App\Support\CatalogoImagenes;
use Illuminate\Database\Eloquent\Model;

class Part extends Model
{
    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'precio_compra',
        'cantidad',
        'foto',
        'disponible',
        'categoria_id',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'precio_compra' => 'decimal:2',
        'cantidad' => 'integer',
        'disponible' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Part $part): void {
            $part->actualizarDisponibilidad();
        });
    }

    public function actualizarDisponibilidad(): void
    {
        $this->disponible = $this->cantidad !== null
            && $this->cantidad > 0
            && $this->precio !== null
            && $this->precio_compra !== null;
    }

    public function getImagenAttribute(): ?string
    {
        return $this->foto ?: CatalogoImagenes::para($this->nombre);
    }

    public function categoria()
    {
        return $this->belongsTo(Category::class, 'categoria_id');
    }

    public function marcas()
    {
        return $this->belongsToMany(Brand::class);
    }
}
