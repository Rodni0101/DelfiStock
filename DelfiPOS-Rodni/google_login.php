<?php

declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';

iniciar_sesion_segura();

if (!google_oauth_configurado()) {
    header('Location: index.php?google_error=1', true, 303);
    exit;
}

$estado = bin2hex(random_bytes(32));
$_SESSION['google_oauth_state'] = $estado;
$_SESSION['google_oauth_return'] = ($_GET['from'] ?? '') === 'registro' ? 'registro.php' : 'index.php';

$parametros = http_build_query([
    'client_id' => getenv('GOOGLE_CLIENT_ID'),
    'redirect_uri' => getenv('GOOGLE_REDIRECT_URI'),
    'response_type' => 'code',
    'scope' => 'openid email profile',
    'state' => $estado,
    'access_type' => 'online',
    'prompt' => 'select_account',
]);

header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . $parametros, true, 302);
exit;
