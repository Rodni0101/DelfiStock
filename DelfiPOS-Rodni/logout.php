<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !token_csrf_valido($_POST['csrf_token'] ?? null)) {
    header('Location: index.php', true, 303);
    exit;
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametros = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $parametros['path'], $parametros['domain'], (bool) $parametros['secure'], (bool) $parametros['httponly']);
}

session_destroy();
header('Location: index.php', true, 303);
exit;
