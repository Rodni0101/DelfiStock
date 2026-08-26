<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este instalador solo puede ejecutarse desde la terminal.');
}

require_once __DIR__ . '/../Configuracion/entorno.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$configuracion = configuracion_base_datos();

if (!preg_match('/^[A-Za-z0-9_]+$/', $configuracion['nombre'])) {
    exit("DB_NAME solo puede contener letras, números y guiones bajos.\n");
}

try {
    $conexion = new mysqli(
        $configuracion['host'],
        $configuracion['usuario'],
        $configuracion['contrasena'],
        null,
        $configuracion['puerto'],
        $configuracion['socket']
    );
    $conexion->set_charset('utf8mb4');
    $conexion->query(sprintf(
        'CREATE DATABASE IF NOT EXISTS `%s` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci',
        $configuracion['nombre']
    ));
    $conexion->select_db($configuracion['nombre']);

    $esquema = file_get_contents(__DIR__ . '/schema.sql');
    if ($esquema === false || !$conexion->multi_query($esquema)) {
        throw new RuntimeException('No fue posible importar schema.sql.');
    }

    do {
        if ($resultado = $conexion->store_result()) {
            $resultado->free();
        }
    } while ($conexion->more_results() && $conexion->next_result());

    $conexion->close();
    echo "Base de datos '{$configuracion['nombre']}' instalada correctamente.\n";
    echo "Ahora crea el administrador con: ADMIN_EMAIL=... ADMIN_PASSWORD=... php database/crear_admin.php\n";
} catch (Throwable $exception) {
    fwrite(STDERR, "No se pudo instalar la base de datos: {$exception->getMessage()}\n");
    exit(1);
}
