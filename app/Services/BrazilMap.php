<?php

namespace App\Services;

/** Mapa do Brasil em SVG. Usa a mesma projeção de scripts/build-map.mjs. */
class BrazilMap
{
    private const WEST = -74.2;

    private const NORTH = 5.6;

    private const SCALE = 20;

    public static function states(): array
    {
        static $states;

        return $states ??= json_decode(file_get_contents(resource_path('data/brasil.json')), true);
    }

    /** @return array{x: float, y: float} */
    public static function project(float $lat, float $lng): array
    {
        return [
            'x' => round(($lng - self::WEST) * self::SCALE, 1),
            'y' => round((self::NORTH - $lat) * self::SCALE, 1),
        ];
    }
}
