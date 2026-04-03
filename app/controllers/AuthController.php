<?php
require_once __DIR__ . '/../models/Usuario.php';
require __DIR__ . '/../../vendor/autoload.php';
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController {
    private $usuarioModel;

    public function __construct($pdo) {
        $this->usuarioModel = new Usuario($pdo);
    }

    public function register($data) {
        if (empty($data['email']) || empty($data['password'])) {
            return ["error" => "Datos incompletos"];
        }

        $email = trim($data['email']);
        $password = password_hash($data['password'], PASSWORD_BCRYPT);

        if ($this->usuarioModel->obtenerPorEmail($email)) {
            return ["error" => "El email ya existe"];
        }

        $this->usuarioModel->crearUsuario($email, $password);

        return ["message" => "Usuario registrado correctamente"];
    }

    public function login($data) {
        if (empty($data['email']) || empty($data['password'])) {
            return ["error" => "Datos incompletos"];
        }

        $email = trim($data['email']);
        $password = $data['password'];

        $usuario = $this->usuarioModel->obtenerPorEmail($email);
        if (!$usuario || !password_verify($password, $usuario['password'])) {
            return ["error" => "Credenciales incorrectas"];
        }

        require __DIR__ . "/../../config/jwt.php";

        $payload = [
            "iss" => $jwt_issuer,
            "aud" => $jwt_audience,
            "iat" => time(),
            "exp" => time() + $jwt_expiration,
            "data" => [
                "id" => $usuario['id'],
                "email" => $usuario['email']
            ]
        ];

        $jwt = JWT::encode($payload, $jwt_secret, 'HS256');

        return [
            "message" => "Login exitoso",
            "token" => $jwt
        ];
    }
}