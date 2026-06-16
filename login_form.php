<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header text-center">
                    <h4>Iniciar Sesión</h4>
                </div>

                <div class="card-body">

                    <form action="login.php" method="POST">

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
                                Contraseña
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-success w-100">

                            Ingresar

                        </button>

                        <div class="text-center mt-3">

                        <p>
                            ¿No tienes una cuenta?
                        </p>

                        <a
                            href="registro.php"
                            class="btn btn-outline-primary">

                            Crear Cuenta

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