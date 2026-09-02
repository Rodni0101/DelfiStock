<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/permisos.php';
require_once __DIR__ . '/Configuracion/navegacion.php';
requerir_rol([1]);
require_once __DIR__ . '/Configuracion/conexion.php';
$csrf = token_csrf();
$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (!token_csrf_valido($_POST['csrf_token'] ?? null))
            throw new InvalidArgumentException('La sesión expiró.');
        $id = (int) ($_POST['id_usuario'] ?? 0);
        $rol = (int) ($_POST['id_rol'] ?? 0);
        $estado = (string) ($_POST['estado'] ?? '');
        if ($id < 1 || !in_array($rol, [1, 2, 3], true) || !in_array($estado, ['Activo', 'Inactivo'], true))
            throw new InvalidArgumentException('Datos de usuario inválidos.');
        if ($id === (int) $_SESSION['id_usuario'] && ($estado !== 'Activo' || $rol !== 1))
            throw new InvalidArgumentException('No puedes quitarte tus propios permisos de administrador.');
        $q = $conexion->prepare('UPDATE usuarios SET id_rol=?, estado=? WHERE id_usuario=?');
        $q->bind_param('isi', $rol, $estado, $id);
        $q->execute();
        $q->close();
        $mensaje = 'Permisos y estado actualizados.';
    } catch (InvalidArgumentException $exception) {
        $error = $exception->getMessage();
    } catch (Throwable $exception) {
        $error = 'No fue posible actualizar el usuario.';
        error_log('Usuarios: ' . $exception->getMessage());
    }
}
$roles = $conexion->query('SELECT id_rol,nombre FROM roles ORDER BY id_rol')->fetch_all(MYSQLI_ASSOC);
$usuarios = $conexion->query('SELECT id_usuario,nombre,apellido,correo,estado,id_rol,creado_en FROM usuarios ORDER BY id_usuario DESC')->fetch_all(MYSQLI_ASSOC);
$conexion->close();
function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?><!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Usuarios y permisos | DelfiPOS</title>
    <link rel="stylesheet" href="CSS/productos.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="contenedor"><?php render_sidebar('usuarios', $csrf); ?>
        <main class="contenido">
            <header class="barra-superior">
                <div class="titulo"><button type="button" class="menu-btn" id="menuUsuarios" aria-label="Abrir menú"><i
                            class="bi bi-list"></i></button>
                    <h1>Usuarios y permisos</h1>
                </div><span><?= e($_SESSION['nombre'] ?? 'Administrador') ?></span>
            </header>
            <section class="productos">
                <div class="encabezado-productos">
                    <div><span class="eyebrow">Control de acceso</span>
                        <h2>Usuarios y permisos</h2>
                        <p>Asigna roles y activa o desactiva cuentas.</p>
                    </div>
                </div><?php if ($mensaje): ?>
                    <p class="mensaje-exito"><?= e($mensaje) ?></p><?php endif; ?><?php if ($error): ?>
                    <p class="mensaje-error"><?= e($error) ?></p><?php endif; ?>
                <div class="aviso-inventario"><i class="bi bi-shield-lock"></i><span><strong>Administrador:</strong>
                        acceso completo. <strong>Operador:</strong> operación diaria sin configuración de usuarios.
                        <strong>Repartidor:</strong> rol limitado para entregas.</span></div>
                <div class="tabla-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Usuario</th>
                                <th>Correo</th>
                                <th>Rol</th>
                                <th>Estado</th>
                                <th>Acción</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?= e(trim($usuario['nombre'] . ' ' . $usuario['apellido'])) ?></td>
                                    <td><?= e($usuario['correo']) ?></td>
                                    <td>
                                        <form method="post" class="form-permisos"><input type="hidden" name="csrf_token"
                                                value="<?= e($csrf) ?>"><input type="hidden" name="id_usuario"
                                                value="<?= (int) $usuario['id_usuario'] ?>"><select
                                                name="id_rol"><?php foreach ($roles as $rol): ?>
                                                    <option value="<?= (int) $rol['id_rol'] ?>" <?= (int) $usuario['id_rol'] === (int) $rol['id_rol'] ? 'selected' : '' ?>>
                                                        <?= e($rol['nombre']) ?></option><?php endforeach; ?>
                                            </select>
                                    </td>
                                    <td><select name="estado">
                                            <option <?= $usuario['estado'] === 'Activo' ? 'selected' : '' ?>>Activo</option>
                                            <option <?= $usuario['estado'] === 'Inactivo' ? 'selected' : '' ?>>Inactivo
                                            </option>
                                        </select></td>
                                    <td><button type="submit">Guardar</button></form>
                                    </td>
                                </tr><?php endforeach; ?><?php if (!$usuarios): ?>
                                <tr>
                                    <td colspan="5" class="estado-vacio">No hay usuarios registrados.</td>
                                </tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script>const b = document.getElementById('menuUsuarios'), s = document.querySelector('.sidebar'); if (b && s) b.addEventListener('click', () => s.classList.toggle('menu-abierto'));</script>
</body>

</html>