<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

function volver_con_error_google(): never
{
    $origen = ($_SESSION['google_oauth_return'] ?? '') === 'registro.php' ? 'registro.php' : 'index.php';
    unset($_SESSION['google_oauth_state'], $_SESSION['google_oauth_return']);
    $parametro = $origen === 'registro.php' ? 'error=google' : 'google_error=1';
    header('Location: ' . $origen . '?' . $parametro, true, 303);
    exit;
}

function solicitud_google(string $url, string $metodo = 'GET', array $datos = [], array $cabeceras = []): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('La extensión cURL no está disponible.');
    }

    $curl = curl_init($url);
    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_HTTPHEADER => $cabeceras,
    ]);

    if ($metodo === 'POST') {
        curl_setopt($curl, CURLOPT_POST, true);
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($datos));
    }

    $respuesta = curl_exec($curl);
    $codigo = (int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE);
    curl_close($curl);

    if (!is_string($respuesta) || $codigo < 200 || $codigo >= 300) {
        throw new RuntimeException('Google no respondió correctamente.');
    }

    $json = json_decode($respuesta, true, 512, JSON_THROW_ON_ERROR);
    if (!is_array($json)) {
        throw new RuntimeException('Respuesta de Google inválida.');
    }

    return $json;
}

if (!google_oauth_configurado()
    || !isset($_GET['code'], $_GET['state'])
    || !is_string($_GET['state'])
    || !isset($_SESSION['google_oauth_state'])
    || !hash_equals($_SESSION['google_oauth_state'], $_GET['state'])) {
    volver_con_error_google();
}

try {
    $tokens = solicitud_google('https://oauth2.googleapis.com/token', 'POST', [
        'code' => (string) $_GET['code'],
        'client_id' => getenv('GOOGLE_CLIENT_ID'),
        'client_secret' => getenv('GOOGLE_CLIENT_SECRET'),
        'redirect_uri' => getenv('GOOGLE_REDIRECT_URI'),
        'grant_type' => 'authorization_code',
    ]);

    if (empty($tokens['id_token']) || !is_string($tokens['id_token'])) {
        throw new RuntimeException('Google no devolvió una identidad.');
    }

    $perfil = solicitud_google(
        'https://oauth2.googleapis.com/tokeninfo?id_token=' . rawurlencode($tokens['id_token'])
    );

    if (($perfil['aud'] ?? null) !== getenv('GOOGLE_CLIENT_ID')
        || !in_array($perfil['iss'] ?? '', ['accounts.google.com', 'https://accounts.google.com'], true)
        || !in_array($perfil['email_verified'] ?? null, [true, 'true', 1, '1'], true)
        || empty($perfil['sub'])
        || empty($perfil['email'])) {
        throw new RuntimeException('Identidad de Google no válida.');
    }

    require_once __DIR__ . '/Configuracion/usuarios.php';
    $subGoogle = (string) $perfil['sub'];
    $correo = strtolower(trim((string) $perfil['email']));
    $nombre = trim((string) ($perfil['given_name'] ?? $perfil['name'] ?? 'Usuario'));
    $apellido = trim((string) ($perfil['family_name'] ?? ''));

    $usuario = buscar_usuario_google_o_correo($subGoogle, $correo);

    if ($usuario) {
        if ($usuario['estado'] !== 'Activo') {
            throw new RuntimeException('Usuario inactivo.');
        }
        vincular_google_usuario((int) $usuario['id_usuario'], $subGoogle, $nombre, $apellido);
        $usuario['nombre'] = $nombre;
        $usuario['apellido'] = $apellido;
    } else {
        $usuario = crear_usuario([
            'nombre' => $nombre,
            'apellido' => $apellido,
            'correo' => $correo,
            'google_sub' => $subGoogle,
            'id_rol' => 2,
            'id_sucursal' => 1,
        ]);
    }

    iniciar_sesion_usuario($usuario);
    header('Location: dashboard.php', true, 303);
    exit;
} catch (Throwable $exception) {
    error_log('Error de autenticación con Google: ' . $exception->getMessage());
    volver_con_error_google();
}
