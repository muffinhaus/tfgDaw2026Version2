<?php
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

require __DIR__ . '/../../config/jwt.php';

// Obtener headers
$headers = getallheaders();

if (!isset($headers['Authorization'])) {
    http_response_code(401);
    echo json_encode(["error" => "Token requerido"]);
    exit;
}

$token = str_replace('Bearer ', '', $headers['Authorization']);

try {
    $decoded = JWT::decode($token, new Key($jwt_secret, 'HS256'));
    $user_id = $decoded->data->id;
    $user_email = $decoded->data->email;
} catch (Exception $e) {
    http_response_code(401);
    echo json_encode(["error" => "Token inválido"]);
    exit;
}