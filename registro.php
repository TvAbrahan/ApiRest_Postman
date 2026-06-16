<?php

require_once 'db.php';

$mensaje = '';
$tipoMensaje = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];

    if (
        empty($usuario) ||
        empty($correo) ||
        empty($password) ||
        empty($confirmar)
    ) {

        $mensaje = "Todos los campos son obligatorios";
        $tipoMensaje = "danger";

    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {

        $mensaje = "Debe ingresar un correo válido";
        $tipoMensaje = "danger";

    } elseif ($password !== $confirmar) {

        $mensaje = "Las contraseñas no coinciden";
        $tipoMensaje = "danger";

    } else {

        $verificar = $conexion->prepare(
            "SELECT id FROM usuarios
             WHERE usuario = ? OR correo = ?"
        );

        $verificar->bind_param(
            "ss",
            $usuario,
            $correo
        );

        $verificar->execute();

        if ($verificar->get_result()->num_rows > 0) {

            $mensaje = "El usuario o correo ya existen";
            $tipoMensaje = "warning";

        } else {

            $hash = password_hash(
                $password,
                PASSWORD_BCRYPT
            );

            $stmt = $conexion->prepare(
                "INSERT INTO usuarios(
                    usuario,
                    correo,
                    password
                )
                VALUES(?,?,?)"
            );

            $stmt->bind_param(
                "sss",
                $usuario,
                $correo,
                $hash
            );

            if ($stmt->execute()) {

                $mensaje =
                    "Usuario registrado correctamente";
                $tipoMensaje = "success";

            } else {

                $mensaje =
                    "Error al registrar usuario";
                $tipoMensaje = "danger";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h4>Registro de Usuario</h4>
                </div>

                    <div class="card-body">

                    <?php if ($mensaje): ?>

                        <div class="alert alert-<?= $tipoMensaje ?>">
                            <?= htmlspecialchars($mensaje) ?>

                            <?php if ($tipoMensaje === 'success'): ?>
                                <hr>

                                <a
                                    href="login_form.php"
                                    class="btn btn-success">

                                    Ir a Iniciar Sesión

                                </a>

                            <?php endif; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">
                                Usuario
                            </label>

                            <input
                                type="text"
                                name="usuario"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="correo"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Confirmar Contraseña
                            </label>

                            <input
                                type="password"
                                name="confirmar"
                                class="form-control"
                                required>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-primary w-100">

                            Registrar

                        </button>

                        <div class="text-center mt-3">

                            <p>
                                ¿Ya tienes una cuenta?
                            </p>

                            <a
                                href="login_form.php"
                                class="btn btn-outline-success">

                                Ir a Iniciar Sesión

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>