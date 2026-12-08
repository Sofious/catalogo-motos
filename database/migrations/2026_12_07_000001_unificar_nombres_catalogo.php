<?php

use App\Models\Part;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Variantes NS/KTM que compartían el mismo nombre (parecían repetidas).
     * Cada fila: [nombre actual, moto compatible, nombre nuevo].
     */
    private const RENOMBRES = [
        ['Protector de tablero NS', 'NS', 'Protector tablero NS'],
        ['Protector radiador', 'NS', 'Protector radiador NS'],
        ['Protectores laterales de radiador', 'NS', 'Protectores laterales de radiador NS'],
        ['Protectores laterales tornasol', 'NS', 'Protectores laterales tornasol NS'],
        ['Protector sprocket', 'NS', 'Protector sprocket NS'],
        ['Decorativo laterales', 'NS', 'Decorativo laterales NS'],
        ['Protector bomba superior', 'NS', 'Protector bomba superior NS'],
        ['Protector bomba inferior', 'NS', 'Protector bomba inferior NS'],
        ['Protector caliper', 'NS', 'Protector caliper NS'],
        ['Protector tanque', 'NS', 'Protector tanque NS'],
        ['Cubre cadena', 'NS', 'Cubre cadena NS'],
        ['Cubre cadena cromo', 'NS', 'Cubre cadena cromo NS'],
        ['Decorativo lodera', 'NS', 'Decorativo lodera NS'],
        ['Protector filtro aceite', 'NS', 'Protector filtro aceite NS'],

        ['Protector laterales de radiador', 'KTM G2 200', 'Protectores laterales de radiador KTM'],
        ['Protector bomba superior', 'KTM G2 200', 'Protector bomba superior KTM'],
        ['Protector bomba inferior', 'KTM G2 200', 'Protector bomba inferior KTM'],
        ['Protector caliper', 'KTM G2 200', 'Protector caliper KTM'],
        ['Protector cadena', 'KTM G2 200', 'Protector cadena KTM'],
        ['Lodera monoshock', 'KTM G2 200', 'Lodera monoshock KTM'],
        ['Protector filtro aceite', 'KTM G2 200', 'Protector filtro aceite KTM'],
    ];

    public function up(): void
    {
        foreach (self::RENOMBRES as [$actual, $moto, $nuevo]) {
            Part::where('nombre', $actual)
                ->whereHas('marcas', fn ($query) => $query->where('nombre', $moto))
                ->update(['nombre' => $nuevo]);
        }

        $this->fusionarTableroKtm();
    }

    public function down(): void
    {
        foreach (self::RENOMBRES as [$actual, $moto, $nuevo]) {
            Part::where('nombre', $nuevo)
                ->whereHas('marcas', fn ($query) => $query->where('nombre', $moto))
                ->update(['nombre' => $actual]);
        }
    }

    private function fusionarTableroKtm(): void
    {
        $protectores = Part::whereIn('nombre', ['Protector tablero KTM', 'Protector de tablero KTM'])
            ->with('marcas')
            ->get();

        if ($protectores->count() < 2) {
            return;
        }

        // Se queda la fila más reciente y absorbe el stock y las motos de la otra.
        $conservar = $protectores->sortByDesc('id')->first();

        foreach ($protectores->where('id', '!=', $conservar->id) as $sobrante) {
            $conservar->cantidad = (int) $conservar->cantidad + (int) $sobrante->cantidad;
            $conservar->marcas()->syncWithoutDetaching($sobrante->marcas->pluck('id')->all());
            $sobrante->marcas()->detach();
            $sobrante->delete();
        }

        $conservar->nombre = 'Protector tablero KTM';
        $conservar->save();
    }
};
