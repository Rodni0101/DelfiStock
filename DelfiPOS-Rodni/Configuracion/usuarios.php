<?php

declare(strict_types=1);

require_once __DIR__ . '/entorno.php';

final class CorreoYaRegistradoException extends RuntimeException
{
}

function modo_usuarios(): string
{
    cargar_entorno_local();
    // En desarrollo se puede trabajar sin MySQL. Producción debe declarar
    // explícitamente APP_STORAGE=mysql para evitar depender de un servicio
    // que quizá no esté instalado en el entorno local.
    $modoConfigurado = getenv('APP_STORAGE');
    $modo = strtolower((string) ($modoConfigurado !== false && $modoConfigurado !== ''
        ? $modoConfigurado
        : (getenv('APP_ENV') === 'production' ? 'mysql' : 'file')));

    if (!in_array($modo, ['mysql', 'file'], true)) {
        throw new RuntimeException('APP_STORAGE debe ser mysql o file.');
    }

    return $modo;
}

function ruta_usuarios_local(): string
{
    return dirname(__DIR__) . '/storage/usuarios.json';
}

function usuarios_locales(callable $operacion): mixed
{
    $ruta = ruta_usuarios_local();
    $directorio = dirname($ruta);

    if (!is_dir($directorio) && !mkdir($directorio, 0700, true) && !is_dir($directorio)) {
        throw new RuntimeException('No fue posible preparar el almacenamiento local.');
    }

    $archivo = fopen($ruta, 'c+');
    if ($archivo === false || !flock($archivo, LOCK_EX)) {
        throw new RuntimeException('No fue posible abrir el almacenamiento local.');
    }

    try {
        rewind($archivo);
        $contenido = stream_get_contents($archivo);
        $usuarios = $contenido === '' ? [] : json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);

        if (!is_array($usuarios)) {
            throw new RuntimeException('El almacenamiento local tiene un formato inválido.');
        }

        $resultado = $operacion($usuarios);
        rewind($archivo);
        ftruncate($archivo, 0);
        $json = json_encode($usuarios, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        $bytes = fwrite($archivo, $json);
        if ($bytes === false || $bytes !== strlen($json)) {
            throw new RuntimeException('No fue posible guardar los usuarios. Verifica los permisos de storage/usuarios.json.');
        }
        fflush($archivo);

        return $resultado;
    } finally {
        flock($archivo, LOCK_UN);
        fclose($archivo);
    }
}

function buscar_usuario_por_correo(string $correo): ?array
{
    if (modo_usuarios() === 'file') {
        return usuarios_locales(static function (array $usuarios) use ($correo): ?array {
            foreach ($usuarios as $usuario) {
                if (($usuario['correo'] ?? '') === $correo) {
                    return $usuario;
                }
            }

            return null;
        });
    }

    require __DIR__ . '/conexion.php';
    $consulta = $conexion->prepare('SELECT id_usuario, nombre, apellido, correo, contraseña, google_sub, estado, id_rol, id_sucursal FROM usuarios WHERE correo = ? LIMIT 1');
    $consulta->bind_param('s', $correo);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc() ?: null;
    $consulta->close();
    $conexion->close();

    return $usuario;
}

function buscar_usuario_google_o_correo(string $subGoogle, string $correo): ?array
{
    if (modo_usuarios() === 'file') {
        return usuarios_locales(static function (array $usuarios) use ($subGoogle, $correo): ?array {
            foreach ($usuarios as $usuario) {
                if (($usuario['google_sub'] ?? null) === $subGoogle || ($usuario['correo'] ?? '') === $correo) {
                    return $usuario;
                }
            }

            return null;
        });
    }

    require __DIR__ . '/conexion.php';
    $consulta = $conexion->prepare('SELECT id_usuario, nombre, apellido, correo, contraseña, google_sub, estado, id_rol, id_sucursal FROM usuarios WHERE google_sub = ? OR correo = ? LIMIT 1');
    $consulta->bind_param('ss', $subGoogle, $correo);
    $consulta->execute();
    $usuario = $consulta->get_result()->fetch_assoc() ?: null;
    $consulta->close();
    $conexion->close();

    return $usuario;
}

function crear_usuario(array $datos): array
{
    if (modo_usuarios() === 'file') {
        return usuarios_locales(static function (array &$usuarios) use ($datos): array {
            foreach ($usuarios as $usuario) {
                if (($usuario['correo'] ?? '') === $datos['correo']) {
                    throw new CorreoYaRegistradoException();
                }
            }

            $id = empty($usuarios) ? 1 : max(array_column($usuarios, 'id_usuario')) + 1;
            $usuario = [
                'id_usuario' => $id,
                'nombre' => $datos['nombre'],
                'apellido' => $datos['apellido'],
                'correo' => $datos['correo'],
                'contraseña' => $datos['contraseña'] ?? null,
                'google_sub' => $datos['google_sub'] ?? null,
                'estado' => 'Activo',
                'id_rol' => (int) ($datos['id_rol'] ?? 2),
                'id_sucursal' => (int) ($datos['id_sucursal'] ?? 1),
            ];
            $usuarios[] = $usuario;

            return $usuario;
        });
    }

    require __DIR__ . '/conexion.php';
    $estado = 'Activo';
    $rol = (int) ($datos['id_rol'] ?? 2);
    $sucursal = (int) ($datos['id_sucursal'] ?? 1);
    $googleSub = $datos['google_sub'] ?? null;
    $contrasena = $datos['contraseña'] ?? null;

    try {
        $sentencia = $conexion->prepare('INSERT INTO usuarios (nombre, apellido, correo, contraseña, google_sub, estado, id_rol, id_sucursal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $sentencia->bind_param('ssssssii', $datos['nombre'], $datos['apellido'], $datos['correo'], $contrasena, $googleSub, $estado, $rol, $sucursal);
        $sentencia->execute();
        $id = $conexion->insert_id;
        $sentencia->close();
    } catch (mysqli_sql_exception $exception) {
        if ($exception->getCode() === 1062) {
            throw new CorreoYaRegistradoException(previous: $exception);
        }
        throw $exception;
    } finally {
        $conexion->close();
    }

    return [
        'id_usuario' => $id,
        'nombre' => $datos['nombre'],
        'apellido' => $datos['apellido'],
        'correo' => $datos['correo'],
        'estado' => $estado,
        'id_rol' => $rol,
        'id_sucursal' => $sucursal,
        'google_sub' => $googleSub,
        'contraseña' => $contrasena,
    ];
}

function vincular_google_usuario(int $idUsuario, string $subGoogle, string $nombre, string $apellido): void
{
    if (modo_usuarios() === 'file') {
        usuarios_locales(static function (array &$usuarios) use ($idUsuario, $subGoogle, $nombre, $apellido): null {
            foreach ($usuarios as &$usuario) {
                if ((int) $usuario['id_usuario'] === $idUsuario) {
                    $usuario['google_sub'] = $subGoogle;
                    $usuario['nombre'] = $nombre;
                    $usuario['apellido'] = $apellido;
                    break;
                }
            }

            return null;
        });
        return;
    }

    require __DIR__ . '/conexion.php';
    $actualizar = $conexion->prepare('UPDATE usuarios SET google_sub = ?, nombre = ?, apellido = ? WHERE id_usuario = ?');
    $actualizar->bind_param('sssi', $subGoogle, $nombre, $apellido, $idUsuario);
    $actualizar->execute();
    $actualizar->close();
    $conexion->close();
}
