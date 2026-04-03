<?php
require_once __DIR__ . '/../../app/middleware/AuthMiddleware.php';

header('Content-Type: application/json');

echo json_encode([
    "message" => "Bienvenido a la ruta protegida",
    "user_email" => $user_email
]);