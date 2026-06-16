<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once 'config.php';
require_once 'db.php';

use App\AuthService;

// Detectar si la petición viene en JSON (Postman)
$rawData = file_get_contents("php://input");
$jsonData = json_decode($rawData, true);

if (
    is_array($jsonData) &&
    isset($jsonData['usuario']) &&
    isset($jsonData['password'])
) {

    $usuario = trim($jsonData['usuario']);
    $password = $jsonData['password'];

    $esJson = true;

} else {

    $usuario = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    $esJson = false;
}

if (empty($usuario) || empty($password)) {

    if ($esJson) {

        header('Content-Type: application/json');
        http_response_code(400);

        echo json_encode([
            "error" => "Debe enviar usuario y contraseña"
        ]);

    } else {

        echo "
        <div style='padding:20px;color:red'>
            Debe enviar usuario y contraseña
        </div>";
    }

    exit;
}

$sql = "SELECT * FROM usuarios WHERE usuario = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {

    if ($esJson) {

        header('Content-Type: application/json');
        http_response_code(401);

        echo json_encode([
            "error" => "Usuario no encontrado"
        ]);

    } else {

        echo "
        <div style='padding:20px;color:red'>
            Usuario no encontrado
        </div>";
    }

    exit;
}

$user = $resultado->fetch_assoc();

if (!password_verify($password, $user['password'])) {

    if ($esJson) {

        header('Content-Type: application/json');
        http_response_code(401);

        echo json_encode([
            "error" => "Contraseña incorrecta"
        ]);

    } else {

        echo "
        <div style='padding:20px;color:red'>
            Contraseña incorrecta
        </div>";
    }

    exit;
}

$auth = new AuthService(JWT_SECRET_KEY);

$token = $auth->generarToken($usuario);

// Respuesta para Postman
if ($esJson) {

    header('Content-Type: application/json');

    echo json_encode([
        "token" => $token
    ]);

}
// Respuesta para formulario HTML
else {

    ?>

```
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Exitoso</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="alert alert-success">
        Login exitoso
    </div>

    <div class="card">

        <div class="card-header">
            Token JWT generado
        </div>

        <div class="card-body">

            <textarea
                class="form-control"
                rows="8"><?= $token ?></textarea>

        </div>

    </div>

</div>

</body>
</html>
<?php


}
?>