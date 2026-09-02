<?php

require_once __DIR__ . "/Configuracion/autenticacion.php";

iniciar_sesion_segura();

if ($_SERVER["REQUEST_METHOD"] !== "POST" || !token_csrf_valido($_POST['csrf_token'] ?? null)) {
    header("Location: index.php?error=1", true, 303);
    exit();
}

$correo = strtolower(trim((string) ($_POST["usuario"] ?? "")));
$contrasena = (string) ($_POST["contrasena"] ?? "");

if ($correo === '' || $contrasena === '') {
    header("Location: index.php?error=1", true, 303);
    exit();
}

require_once __DIR__ . '/Configuracion/usuarios.php';

try {
    $usuario = buscar_usuario_por_correo($correo);
} catch (Throwable $exception) {
    error_log('Error al consultar usuario durante inicio de sesión: ' . $exception->getMessage());
    header('Location: index.php?error=servicio', true, 303);
    exit();
}

if (!$usuario || $usuario["estado"] !== "Activo" || !is_string($usuario["contraseña"]) || !password_verify($contrasena, $usuario["contraseña"])) {
    header("Location: index.php?error=1", true, 303);
    exit();
}

iniciar_sesion_usuario($usuario);

header("Location: dashboard.php", true, 303);
exit();
