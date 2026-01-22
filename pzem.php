<?php
header('Content-Type: application/json');

$file = __DIR__ . 'data/pzem_latest.json';

if (!file_exists($file)) {
    http_response_code(404);
    echo json_encode([
        'status' => 'error',
        'message' => 'Data belum tersedia'
    ]);
    exit;
}

echo file_get_contents($file);
