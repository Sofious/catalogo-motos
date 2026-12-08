<?php

namespace App\Support;

/**
 * Asigna a cada repuesto una foto del catálogo de DUB Accessories Shop
 * (las mismas imágenes del sitio de Portales2) según su nombre.
 */
class CatalogoImagenes
{
    private const BASE = '/img';

    // Se evalúan en orden: gana la primera regla que coincida.
    private const REGLAS = [
        ['tornasol', 'Protectores/protectores-tornasol.jpg'],
        ['protector de tablero', 'Protectores/protector-tablero.jpg'],
        ['protector tablero', 'Protectores/protector-tablero.jpg'],
        ['protector de rayos', 'Accesario-Personalizacion/Protector-Rayos.png'],
        ['protector radiador', 'Protectores/protector-radiador.jpg'],
        ['protectores laterales', 'Protectores/protectores-laterales-radiador.jpg'],
        ['protector laterales', 'Protectores/protectores-laterales-radiador.jpg'],
        ['sprocket', 'Protectores/protector-sprocket.jpg'],
        ['decorativo lodera', 'Protectores/lodera.jpg'],
        ['decorativo', 'Protectores/decorativo-laterales.jpg'],
        ['lodera', 'Protectores/lodera.jpg'],
        ['caliper', 'Protectores/protector-caliper.jpg'],
        ['bomba', 'Protectores/protector-bomba.jpg'],
        ['estribo', 'Protectores/estribos.jpg'],
        ['acutrix', 'Protectores/acutrix.jpg'],
        ['manecillas', 'Performance/Levas-Abatibles-Aluminio.png'],
        ['cubre cadena cromo', 'Protectores/cubre-cadena-cromo.jpg'],
        ['cubre cadena', 'Protectores/cubre-cadena.jpg'],
        ['protector cadena', 'Protectores/cubre-cadena.jpg'],
        ['protector filtro aceite', 'Protectores/protector-filtro-aceite.jpg'],
        ['protector de tanque', 'Accesario-Personalizacion/Protector-Tanque.png'],
        ['protector tanque', 'Accesario-Personalizacion/Protector-Tanque.png'],
        ['retrovisor', 'Accesario-Personalizacion/Retrovisores-Deportivos.png'],
        ['cubre puno', 'Accesario-Personalizacion/Cubre-Punos.png'],
        ['cubre asiento', 'Accesario-Personalizacion/Cubre-Asiento-Antideslizante.png'],
        ['slider', 'Accesario-Personalizacion/Sliders.png'],
        ['pastilla', 'Frenos-Suspension-Ruedas/Pastillas-freno.png'],
        ['zapata', 'Frenos-Suspension-Ruedas/Zapata-Trasera.png'],
        ['amortiguador', 'Frenos-Suspension-Ruedas/Amortiguador-Trasero.png'],
        ['disco de freno', 'Frenos-Suspension-Ruedas/Disco-Freno.png'],
        ['kit de arrastre', 'Motor-Transmision/Kit-de-Arrastre.png'],
        ['clutch', 'Motor-Transmision/Disco-clutch.png'],
        ['filtro de aire', 'Performance/Filtro-Aire-AltoFlujo.png'],
        ['bobina', 'Performance/Bobina-Ignicion.png'],
        ['levas', 'Performance/Levas-Abatibles-Aluminio.png'],
        ['bateria', 'Motor-Transmision/Bateria-Gel-12v.png'],
        ['rectificador', 'Sistema-Electrico-Iluminacion/Rectificador-Voltaje.png'],
        ['cdi', 'Sistema-Electrico-Iluminacion/CDI-Box.png'],
        ['foco', 'Sistema-Electrico-Iluminacion/Foco-Principal-H4.png'],
        ['direccional', 'Sistema-Electrico-Iluminacion/Luces-Direccionales.png'],
        ['explorador', 'Sistema-Electrico-Iluminacion/Exploradores-Ojo-de-Angel.png'],
    ];

    public static function para(?string $nombre): ?string
    {
        if (! $nombre) {
            return null;
        }

        $clave = self::normalizar($nombre);

        if (str_contains($clave, 'calcomania')) {
            return self::url(str_contains($clave, 'xtz')
                ? 'Accesario-Personalizacion/kit-calcamonia-Yamaha-XTZ150.png'
                : 'Accesario-Personalizacion/kit-Calcamonia-Yamaha-R15.png');
        }

        if (str_contains($clave, 'llanta')) {
            $archivo = match (true) {
                str_contains($clave, 'adventure') => 'Llanta-Adventure.png',
                str_contains($clave, 'doble') => 'Llanta-DobleProposito.png',
                default => 'Llanta-Sport.png',
            };

            return self::url('Frenos-Suspension-Ruedas/' . $archivo);
        }

        if (str_contains($clave, 'bujia')) {
            return self::url(str_contains($clave, 'iridium')
                ? 'Performance/Bujia-Iridium.png'
                : 'Motor-Transmision/Bujia-C7HSA.png');
        }

        if (str_contains($clave, 'carburador')) {
            return self::url(str_contains($clave, 'pz')
                ? 'Performance/Carburador-PZ27-PZ30.png'
                : 'Performance/Carburador-Cortina.png');
        }

        if (str_contains($clave, 'escape')) {
            return self::url(str_contains($clave, 'sc')
                ? 'Performance/Escape-SC-PROJECT.png'
                : 'Performance/Escape-Akrapovic.png');
        }

        // "Protector filtro aceite" no debe tomar la foto del filtro de aceite.
        if (! str_contains($clave, 'protector') && preg_match('/filtro\s+(de\s+)?aceite/', $clave)) {
            return self::url('Motor-Transmision/Filtro-de-aceite.png');
        }

        // "Cubre cadena" es una cubierta, no una cadena de transmisión.
        if (str_contains($clave, 'cadena') && ! str_contains($clave, 'cubre') && ! str_contains($clave, 'protector')) {
            return self::url('Performance/Cadena-Reforzada-Oring.png');
        }

        foreach (self::REGLAS as [$fragmento, $archivo]) {
            if (str_contains($clave, $fragmento)) {
                return self::url($archivo);
            }
        }

        return null;
    }

    private static function normalizar(string $texto): string
    {
        $texto = mb_strtolower($texto, 'UTF-8');
        $texto = strtr($texto, [
            'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n',
        ]);

        return preg_replace('/\s+/', ' ', $texto) ?? $texto;
    }

    private static function url(string $archivo): string
    {
        $segmentos = array_map('rawurlencode', explode('/', $archivo));

        return self::BASE . '/' . implode('/', $segmentos);
    }
}
