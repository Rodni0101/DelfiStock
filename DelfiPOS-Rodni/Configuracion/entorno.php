<?php

declare(strict_types=1);

/**
 * Carga un archivo .env local sin reemplazar variables definidas por el servidor.
 * En producción las variables del servidor tienen prioridad.
 */
function cargar_entorno_local(): void
{
    static $cargado = false;

    if ($cargado) {
        return;
    }

    $cargado = true;
    $archivo = dirname(__DIR__) . '/.env';

    if (!is_readable($archivo)) {
        return;
    }

    foreach (file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $linea) {
        $linea = trim($linea);

        if ($linea === '' || str_starts_with($linea, '#') || !str_contains($linea, '=')) {
            continue;
        }

        [$clave, $valor] = explode('=', $linea, 2);
        $clave = trim($clave);
        $valor = trim($valor);

        if (!preg_match('/^[A-Z][A-Z0-9_]*$/', $clave) || getenv($clave) !== false) {
            continue;
        }

        if (strlen($valor) >= 2 && (($valor[0] === '"' && $valor[-1] === '"') || ($valor[0] === "'" && $valor[-1] === "'"))) {
            $valor = substr($valor, 1, -1);
        }

        putenv($clave . '=' . $valor);
        $_ENV[$clave] = $valor;
    }
}

function configuracion_base_datos(): array
{
    cargar_entorno_local();

    return [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'usuario' => getenv('DB_USER') ?: 'root',
        'contrasena' => getenv('DB_PASSWORD') ?: '',
        'nombre' => getenv('DB_NAME') ?: 'delfipos',
        'puerto' => (int) (getenv('DB_PORT') ?: 3306),
        'socket' => getenv('DB_SOCKET') ?: null,
    ];
}
