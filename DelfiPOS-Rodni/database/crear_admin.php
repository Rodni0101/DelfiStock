<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script solo puede ejecutarse desde la terminal.');
}

$correo = trim((string) getenv('ADMIN_EMAIL'));
$contrasena = (string) getenv('ADMIN_PASSWORD');
$nombre = trim((string) (getenv('ADMIN_NOMBRE') ?: 'Administrador'));

if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || strlen($contrasena) < 12) {
    exit("Defina ADMIN_EMAIL válido y ADMIN_PASSWORD de al menos 12 caracteres.\n");
}

require_once __DIR__ . '/../Configuracion/conexion.php';

$hash = password_hash($contrasena, PASSWORD_DEFAULT);
$apellido = '';
$estado = 'Activo';
$rol = 1;
$sucursal = 1;

$sentencia = $conexion->prepare(
    'INSERT INTO usuarios (nombre, apellido, correo, contraseña, estado, id_rol, id_sucursal)
     VALUES (?, ?, ?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), contraseña = VALUES(contraseña), estado = VALUES(estado), id_rol = VALUES(id_rol), id_sucursal = VALUES(id_sucursal)'
);
$sentencia->bind_param('sssssii', $nombre, $apellido, $correo, $hash, $estado, $rol, $sucursal);
$sentencia->execute();
$sentencia->close();
$conexion->close();

echo "Usuario administrador creado o actualizado.\n";
