<?php
namespace App;

class PokeApiClient {
    private const URL = "https://pokeapi.co/api/v2/pokemon/";

    public function find(string $name) : array {
        $url = self::URL . rawurlencode($name);
        $context = stream_context_create(['http' => ['timeout' => 8, 'ignore_errors' => true]]);
    
        $body = @file_get_contents($url, false, $context);
        if ($body === false) { 
            throw new \RuntimeException('PokeAPI cannot be reached.');
        }

        if(str_contains($http_response_header[0], ' 404')) {
            throw new \OutOfBoundsException('No Pokemon with that name');
        }

        $data = json_decode($body, true);
        if (!is_array($data)) { 
            throw new \RuntimeException('PokeAPI sent no JSON');
        }

        return $data;
    }

}