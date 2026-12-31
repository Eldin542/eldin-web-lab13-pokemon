<?php

namespace Tests;

use App\Pokemon;
use PHPUnit\Framework\TestCase;

class PokemonTest extends TestCase {
    public function test_summarize(): void {
        $raw = [
                'name'    => 'pikachu',
                'sprites' => ['front_default' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png'],
                'types'   => [['slot' => 1, 'type' => ['name' => 'electric']]],
                'height'  => 4,
                'weight'  => 60,
        ];
        
        $this->assertSame(['name' => 'Pikachu', 'image' => 'https://raw.githubusercontent.com/PokeAPI/sprites/master/sprites/pokemon/25.png', 
                        'types' => ['electric'], 'height' => 0.4, 'weight' => 6.0
        ], Pokemon::summarize($raw));
    }

    public function test_summarize_returns_null_when_there_is_no_picture(): void {
        $raw = ['name' => 'pikachu', 'sprites' => ['front_default' => null]];
        
        $result = Pokemon::summarize($raw);

        $this->assertNull($result['image']);
    }
}