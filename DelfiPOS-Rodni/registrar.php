<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

function volver_registro(string $error): never
{
    header('Location: registro.php?error=' . rawurlencode($error), true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !token_csrf_valido($_POST['csrf_token'] ?? null)) {
    volver_registro('datos');
}

$nombre = trim((string) ($_POST['nombre'] ?? ''));
$apellido = trim((string) ($_POST['apellido'] ?? ''));
$correo = strtolower(trim((string) ($_POST['correo'] ?? '')));
$contrasena = (string) ($_POST['contrasena'] ?? '');
$confirmacion = (string) ($_POST['confirmar_contrasena'] ?? '');

if ($nombre === '' || strlen($nombre) > 100 || strlen($apellido) > 100
    || !filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($correo) > 190
    || strlen($contrasena) < 12 || !hash_equals($contrasena, $confirmacion)) {
    volver_registro('datos');
}

require_once __DIR__ . '/Configuracion/usuarios.php';

try {
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $usuario = crear_usuario([
        'nombre' => $nombre,
        'apellido' => $apellido,
        'correo' => $correo,
        'contraseña' => $hash,
        'id_rol' => 2,
        'id_sucursal' => 1,
    ]);
} catch (CorreoYaRegistradoException) {
    volver_registro('correo');
} catch (Throwable $exception) {
    error_log('Error al registrar usuario: ' . $exception->getMessage());
    volver_registro('servicio');
}

iniciar_sesion_usuario($usuario);

header('Location: dashboard.php', true, 303);
exit;
