<?php
namespace App;

class Pokemon
{
    public static function summarize(array $raw): array
    {
        if (!isset($raw['name'])) {
            throw new \InvalidArgumentException('The API answer has no Pokémon.');
        }
        return [
            'name'   => ucfirst($raw['name']),
            'image'  => $raw['sprites']['front_default'] ?? null,
            'types'  => array_map(fn (array $t) => $t['type']['name'], $raw['types'] ?? []),
            'height' => ($raw['height'] ?? 0) / 10.0,               
            'weight' => ($raw['weight'] ?? 0) / 10.0,
        ];
    }
}
