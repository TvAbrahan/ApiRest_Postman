<?php

namespace App;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthService
{
    private $secretKey;

    public function __construct($secretKey)
    {
        $this->secretKey = $secretKey;
    }

    public function generarToken($usuario)
    {
        $payload = [
            "usuario" => $usuario,
            "iat" => time(),
            "exp" => time() + 3600
        ];

        return JWT::encode($payload, $this->secretKey, 'HS256');
    }

    public function validarToken($token)
    {
        try {
            return JWT::decode(
                $token,
                new Key($this->secretKey, 'HS256')
            );
        } catch (\Exception $e) {
            return false;
        }
    }
}