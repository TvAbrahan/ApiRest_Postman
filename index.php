<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'config.php';
require_once 'db.php';

use App\AuthService;

header('Content-Type: application/json');

$headers = getallheaders();

if (!isset($headers['Authorization'])) {

    http_response_code(401);

    echo json_encode([
        "error" => "Token requerido"
    ]);

    exit;
}

$authHeader = $headers['Authorization'];

if (!preg_match('/Bearer\s(\S+)/', $authHeader, $matches)) {

    http_response_code(401);

    echo json_encode([
        "error" => "Formato de token inválido"
    ]);

    exit;
}

$token = $matches[1];

$auth = new AuthService(JWT_SECRET_KEY);

if (!$auth->validarToken($token)) {

    http_response_code(401);

    echo json_encode([
        "error" => "Token inválido"
    ]);

    exit;
}

switch ($_SERVER['REQUEST_METHOD']) {

    case 'GET':

        $sql = "SELECT * FROM productos";

        $resultado = $conexion->query($sql);

        $productos = [];

        while ($fila = $resultado->fetch_assoc()) {
            $productos[] = $fila;
        }

        echo json_encode($productos);

        break;

    case 'POST':

        $data = json_decode(file_get_contents("php://input"), true);

        $sql = "INSERT INTO productos(codigo,producto,precio,cantidad)
                VALUES(?,?,?,?)";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "ssdi",
            $data['codigo'],
            $data['producto'],
            $data['precio'],
            $data['cantidad']
        );

        $stmt->execute();

        http_response_code(201);

        echo json_encode([
            "mensaje" => "Producto creado"
        ]);

        break;

    case 'PUT':

        $data = json_decode(file_get_contents("php://input"), true);

        $sql = "UPDATE productos
                SET codigo=?,
                    producto=?,
                    precio=?,
                    cantidad=?
                WHERE id=?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "ssdii",
            $data['codigo'],
            $data['producto'],
            $data['precio'],
            $data['cantidad'],
            $data['id']
        );

        $stmt->execute();

        echo json_encode([
            "mensaje" => "Producto actualizado"
        ]);

        break;

    case 'DELETE':

        $data = json_decode(file_get_contents("php://input"), true);

        $sql = "DELETE FROM productos WHERE id=?";

        $stmt = $conexion->prepare($sql);

        $stmt->bind_param(
            "i",
            $data['id']
        );

        $stmt->execute();

        echo json_encode([
            "mensaje" => "Producto eliminado"
        ]);

        break;

    default:

        http_response_code(405);

        echo json_encode([
            "error" => "Método no permitido"
        ]);

        break;
}