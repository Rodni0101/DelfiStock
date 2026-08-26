<?php

declare(strict_types=1);

require_once __DIR__ . '/entorno.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$configuracion = configuracion_base_datos();

try {
    $conexion = new mysqli(
        $configuracion['host'],
        $configuracion['usuario'],
        $configuracion['contrasena'],
        $configuracion['nombre'],
        $configuracion['puerto'],
        $configuracion['socket']
    );
    $conexion->set_charset('utf8mb4');
} catch (mysqli_sql_exception $exception) {
    error_log('No fue posible conectar con la base de datos de DelfiPOS: ' . $exception->getMessage());
    http_response_code(500);
    exit('El servicio no está disponible. Inténtalo nuevamente más tarde.');
}
