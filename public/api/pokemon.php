<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\PokeApiClient;
use App\Pokemon;

header('Content-Type: application/json');

$name = $_GET['name'] ?? 'pikachu';
$name = is_string($name) ? strtolower(trim($name)) : '';

if($name === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Please enter a name.']);
    exit;
}

try {
    $raw = (new PokeApiClient)->find($name);
    echo json_encode(Pokemon::summarize($raw));
} catch (OutOfBoundsException $e) {
    http_response_code(404);
    echo json_encode(['error' => $e->getMessage()]);
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}