<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Part;
use Illuminate\Database\Seeder;

class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Frenos',
            'Motor',
            'Sistema eléctrico',
            'Transmisión',
            'Suspensión',
            'Protección',
            'Estética',
            'Sliders y defensas',
            'Otros accesorios',
        ] as $nombre) {
            Category::firstOrCreate(['nombre' => $nombre]);
        }

        foreach ([
            'Yamaha FZ 2.0',
            'Honda CB 190R',
            'Bajaj Boxer CT 100',
            'Suzuki GN 125',
            'AKT NKD 125',
            'NS',
            'KTM G2 200',
            'KTM G2 250',
            'KTM G3',
            'PDFR',
            'Apache',
        ] as $nombre) {
            Brand::firstOrCreate(['nombre' => $nombre]);
        }

        $this->productosExistentes();
        $this->productosNuevos();
    }

    private function productosExistentes(): void
    {
        $this->guardar(
            'Pastillas de freno delanteras', null, null, 450.00, 'Frenos',
            ['Yamaha FZ 2.0', 'Honda CB 190R', 'Bajaj Boxer CT 100'],
            'Pastillas orgánicas para freno de disco delantero.'
        );

        $this->guardar(
            'Kit de arrastre', null, null, 1250.00, 'Transmisión',
            ['Yamaha FZ 2.0', 'Bajaj Boxer CT 100', 'Suzuki GN 125'],
            'Cadena, piñón y catalina para mantenimiento de transmisión.'
        );

        $this->guardar(
            'Bujía NGK CR7HSA', null, null, 185.00, 'Sistema eléctrico',
            ['Yamaha FZ 2.0', 'Honda CB 190R', 'Bajaj Boxer CT 100', 'Suzuki GN 125', 'AKT NKD 125'],
            'Bujía de encendido estándar para motores de 125 cc a 190 cc.'
        );

        $this->guardar(
            'Filtro de aceite', null, null, 250.00, 'Motor',
            ['Honda CB 190R', 'Suzuki GN 125'],
            'Filtro para mantenimiento preventivo del motor.'
        );

        $this->guardar(
            'Amortiguador trasero', null, null, 1750.00, 'Suspensión',
            ['Bajaj Boxer CT 100', 'AKT NKD 125'],
            'Amortiguador de gas para uso urbano.'
        );
    }

    private function productosNuevos(): void
    {
        $productos = [
            ['Protector de tablero NS', 5, 250, 480, 'Protección', ['NS']],
            ['Protector radiador', 8, 650, 780, 'Protección', ['NS']],
            ['Protectores laterales de radiador', 10, 450, 600, 'Protección', ['NS']],
            ['Protectores laterales tornasol', 8, 500, 680, 'Estética', ['NS']],
            ['Protector sprocket', 8, 350, 450, 'Transmisión', ['NS']],
            ['Decorativo laterales', 5, 400, 500, 'Estética', ['NS']],
            ['Protector bomba superior', 10, 250, 350, 'Motor', ['NS']],
            ['Protector bomba inferior', 10, 220, 350, 'Motor', ['NS']],
            ['Protector caliper', 10, 350, 450, 'Frenos', ['NS']],
            ['Protector tanque', 7, 220, 350, 'Protección', ['NS']],
            ['Cubre cadena', 12, 450, 550, 'Transmisión', ['NS']],
            ['Cubre cadena cromo', 5, 750, 850, 'Transmisión', ['NS']],
            ['Decorativo lodera', 10, 220, 380, 'Estética', ['NS']],
            ['Protector filtro aceite', 14, 180, 280, 'Motor', ['NS']],
            ['Slider NS', 8, 1200, 1500, 'Sliders y defensas', ['NS']],

            ['Protector radiador KTM', 3, 900, 1100, 'Protección', ['KTM G2 200', 'KTM G2 250']],
            ['Protector laterales de radiador', 3, 780, 880, 'Protección', ['KTM G2 200', 'KTM G2 250']],
            ['Protector bomba superior', 4, 250, 380, 'Motor', ['KTM G2 200', 'KTM G2 250']],
            ['Protector bomba inferior', 4, 250, 380, 'Motor', ['KTM G2 200', 'KTM G2 250']],
            ['Protector caliper', 3, 350, 450, 'Frenos', ['KTM G2 200', 'KTM G2 250']],
            ['Protector cadena', 4, 780, 900, 'Transmisión', ['KTM G2 200', 'KTM G2 250']],
            ['Lodera monoshock', 4, 550, 650, 'Suspensión', ['KTM G2 200', 'KTM G2 250']],
            ['Protector filtro aceite', 5, 150, 280, 'Motor', ['KTM G2 200', 'KTM G2 250']],
            ['Protectores de estribos KTM', 5, 780, 980, 'Protección', ['KTM G2 200', 'KTM G2 250']],
            ['Protector bomba superior KTM G3', null, 300, 480, 'Motor', ['KTM G3']],
            ['Acutrix KTM', 2, 350, 500, 'Otros accesorios', ['KTM G2 200', 'KTM G2 250']],
            ['Decorativo chasis KTM', 2, null, null, 'Estética', ['KTM G2 200', 'KTM G2 250']],
            ['Protector tablero KTM', 8, 250, 400, 'Protección', ['KTM G2 200', 'KTM G2 250']],
            ['Manecillas KTM', 3, 850, 1050, 'Otros accesorios', ['KTM G2 200', 'KTM G2 250']],
            ['Protector de tablero KTM', 6, 250, 480, 'Protección', ['KTM G2 200', 'KTM G2 250']],

            ['Slider FZ 2.0', 2, 1600, 2200, 'Sliders y defensas', ['Yamaha FZ 2.0']],
            ['Slider PDFR', 2, 750, 900, 'Sliders y defensas', ['PDFR']],
            ['Slider PDFR NS', 2, 800, 1000, 'Sliders y defensas', ['PDFR', 'NS']],
            ['Slider Apache', 2, 1900, 2350, 'Sliders y defensas', ['Apache']],
        ];

        foreach ($productos as $producto) {
            $this->guardar(...$producto);
        }
    }

    private function guardar(
        string $nombre,
        ?int $cantidad,
        ?float $precioCompra,
        ?float $precioVenta,
        string $categoria,
        array $marcas,
        ?string $descripcion = null
    ): void {
        $categoriaId = Category::where('nombre', $categoria)->firstOrFail()->id;
        $marcaIds = Brand::whereIn('nombre', $marcas)->pluck('id')->all();

        $repuesto = Part::where('nombre', $nombre)
            ->where('precio', $precioVenta)
            ->where('precio_compra', $precioCompra)
            ->where('categoria_id', $categoriaId)
            ->get()
            ->first(fn (Part $part) => $part->marcas()->whereIn('brands.id', $marcaIds)->exists());

        if (! $repuesto) {
            $repuesto = Part::create([
                'nombre' => $nombre,
                'descripcion' => $descripcion,
                'precio' => $precioVenta,
                'precio_compra' => $precioCompra,
                'cantidad' => $cantidad,
                'categoria_id' => $categoriaId,
            ]);
        }

        $repuesto->actualizarDisponibilidad();
        $repuesto->save();
        $repuesto->marcas()->syncWithoutDetaching($marcaIds);
    }
}
