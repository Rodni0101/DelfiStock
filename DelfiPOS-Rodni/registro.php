<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

if (!empty($_SESSION['id_usuario'])) {
    header('Location: dashboard.php', true, 302);
    exit;
}

$error = $_GET['error'] ?? '';
$mensajes = [
    'datos' => 'Completa los datos solicitados y usa una contraseña de al menos 12 caracteres.',
    'correo' => 'Ya existe una cuenta con ese correo electrónico.',
    'google' => 'No fue posible iniciar sesión con Google. Inténtalo nuevamente.',
    'servicio' => 'No fue posible crear la cuenta. Verifica la configuración del almacenamiento.',
];
$googleConfigurado = google_oauth_configurado();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DelfiPOS - Crear cuenta</title>
    <link rel="stylesheet" href="CSS/login.css">
</head>
<body>
    <main class="login-container">
        <section class="login-card" aria-labelledby="titulo-registro">
            <div class="logo">🛒 <span>Delfi</span>POS</div>
            <h1 id="titulo-registro">Crea tu cuenta</h1>
            <p class="subtitulo">Empieza a gestionar tu tienda en pocos pasos</p>

            <?php if (isset($mensajes[$error])): ?>
                <p class="mensaje-error" role="alert"><?php echo escapar_html($mensajes[$error]); ?></p>
            <?php endif; ?>

            <form action="registrar.php" method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo escapar_html(token_csrf()); ?>">
                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input id="nombre" name="nombre" type="text" autocomplete="given-name" required maxlength="100">
                </div>
                <div class="campo">
                    <label for="apellido">Apellido</label>
                    <input id="apellido" name="apellido" type="text" autocomplete="family-name" maxlength="100">
                </div>
                <div class="campo">
                    <label for="correo">Correo electrónico</label>
                    <input id="correo" name="correo" type="email" autocomplete="email" required maxlength="190" placeholder="nombre@correo.com">
                </div>
                <div class="campo">
                    <label for="contrasena">Contraseña</label>
                    <input id="contrasena" name="contrasena" type="password" autocomplete="new-password" required minlength="12">
                    <small class="ayuda">Mínimo 12 caracteres.</small>
                </div>
                <div class="campo">
                    <label for="confirmar_contrasena">Confirmar contraseña</label>
                    <input id="confirmar_contrasena" name="confirmar_contrasena" type="password" autocomplete="new-password" required minlength="12">
                </div>
                <button type="submit">Crear cuenta</button>
            </form>

            <div class="separador"><span>o</span></div>
            <?php if ($googleConfigurado): ?>
                <a class="boton-google" href="google_login.php?from=registro">
                    <span aria-hidden="true">G</span> Continuar con Google
                </a>
            <?php else: ?>
                <span class="boton-google deshabilitado" title="Google OAuth aún no está configurado">
                    <span aria-hidden="true">G</span> Continuar con Google
                </span>
            <?php endif; ?>

            <p class="enlace-secundario">¿Ya tienes una cuenta? <a href="index.php">Iniciar sesión</a></p>
            <p class="enlace-secundario"><a href="tienda.php">Ver catálogo de la tienda</a></p>
        </section>
    </main>
</body>
</html>
