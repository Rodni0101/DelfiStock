<?php

declare(strict_types=1);

require_once __DIR__ . '/entorno.php';

cargar_entorno_local();

function iniciar_sesion_segura(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $esHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function requerir_autenticacion(): void
{
    iniciar_sesion_segura();

    if (empty($_SESSION['id_usuario'])) {
        header('Location: index.php', true, 302);
        exit;
    }
}

function iniciar_sesion_usuario(array $usuario): void
{
    iniciar_sesion_segura();
    session_regenerate_id(true);

    $_SESSION['id_usuario'] = (int) $usuario['id_usuario'];
    $_SESSION['nombre'] = (string) $usuario['nombre'];
    $_SESSION['apellido'] = (string) ($usuario['apellido'] ?? '');
    $_SESSION['correo'] = (string) $usuario['correo'];
    $_SESSION['id_rol'] = (int) $usuario['id_rol'];
    $_SESSION['id_sucursal'] = (int) $usuario['id_sucursal'];
    unset($_SESSION['csrf_token'], $_SESSION['google_oauth_state']);
}

function google_oauth_configurado(): bool
{
    return (bool) (getenv('GOOGLE_CLIENT_ID')
        && getenv('GOOGLE_CLIENT_SECRET')
        && getenv('GOOGLE_REDIRECT_URI'));
}

function token_csrf(): string
{
    iniciar_sesion_segura();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function token_csrf_valido(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function escapar_html(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
