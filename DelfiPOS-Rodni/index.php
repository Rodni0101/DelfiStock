<?php

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

if (!empty($_SESSION['id_usuario'])) {
    header('Location: dashboard.php', true, 302);
    exit;
}

$errorLogin = $_GET['error'] ?? '';
$mostrarError = $errorLogin !== '';
$mostrarErrorGoogle = isset($_GET['google_error']);
$googleConfigurado = google_oauth_configurado();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DelfiPOS - Iniciar sesión</title>

    <link rel="stylesheet" href="CSS/login.css">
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

            <?php if ($mostrarError): ?>
                <p class="mensaje-error" role="alert"><?php echo $errorLogin === 'servicio' ? 'No fue posible acceder al almacenamiento de usuarios.' : 'Correo o contraseña incorrectos.'; ?></p>
            <?php endif; ?>
            <?php if ($mostrarErrorGoogle): ?>
                <p class="mensaje-error" role="alert">No fue posible iniciar sesión con Google. Inténtalo nuevamente.</p>
            <?php endif; ?>

            <form action="login.php" method="POST">

                <input type="hidden" name="csrf_token" value="<?php echo escapar_html(token_csrf()); ?>">

                <div class="campo">
                    <label for="usuario">Correo electrónico</label>

                    <input
                        type="email"
                        id="usuario"
                        name="usuario"
                        placeholder="nombre@correo.com"
                        autocomplete="username"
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
                        autocomplete="current-password"
                        required
                    >
                </div>

                <button type="submit">
                    Iniciar sesión
                </button>

            </form>

            <?php if ($googleConfigurado): ?>
                <div class="separador"><span>o</span></div>
                <a class="boton-google" href="google_login.php">
                    <span aria-hidden="true">G</span>
                    Continuar con Google
                </a>
            <?php else: ?>
                <div class="separador"><span>o</span></div>
                <span class="boton-google deshabilitado" title="Google OAuth aún no está configurado">
                    <span aria-hidden="true">G</span>
                    Continuar con Google
                </span>
            <?php endif; ?>

            <p class="enlace-secundario">¿Aún no tienes una cuenta? <a href="registro.php">Crear cuenta</a></p>
            <p class="enlace-secundario"><a href="tienda.php">Ver catálogo de la tienda</a></p>

            <div class="seguridad">
                🔒 DelfiPOS - Sistema de Gestión para Tiendas
            </div>

        </div>

    </div>

</body>

</html>
