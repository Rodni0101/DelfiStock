<?php
declare(strict_types=1);
require_once __DIR__ . '/autenticacion.php';
function requerir_rol(array $roles): void { requerir_autenticacion(); if (!in_array((int)($_SESSION['id_rol'] ?? 0), $roles, true)) { http_response_code(403); exit('No tienes permisos para realizar esta operación.'); } }
function es_administrador(): bool { return (int)($_SESSION['id_rol'] ?? 0) === 1; }
