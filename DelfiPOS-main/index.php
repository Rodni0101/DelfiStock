<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DelfiPOS - Iniciar sesión</title>

    <link rel="stylesheet" href="css/login.css">
</head>

<body>

    <div class="login-container">

        <div class="login-card">

            <div class="logo">
                🛒 <span>Delfi</span>POS
            </div>

            <h1>Bienvenido de nuevo</h1>

            <p class="subtitulo">
                Inicia sesión para continuar
            </p>

            <form action="login.php" method="POST">

                <div class="campo">
                    <label for="usuario">Usuario</label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Usuario"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="contrasena">Contraseña</label>

                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        placeholder="Contraseña"
                        required
                    >
                </div>

                <button type="submit">
                    Iniciar sesión
                </button>

            </form>

            <a href="#" class="recuperar">
                ¿Olvidaste tu contraseña?
            </a>

            <div class="seguridad">
                🔒 DelfiPOS - Sistema de Gestión para Tiendas
            </div>

        </div>

    </div>

</body>

</html>