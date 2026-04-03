<?php
require_once __DIR__ . '/../../config/init.php';
require_once __DIR__ . '/../../app/controllers/AuthController.php';

// Recibir datos JSON
$data = json_decode(file_get_contents("php://input"), true);

$controller = new AuthController($pdo);
$response = $controller->register($data);

header('Content-Type: application/json');
echo json_encode($response);