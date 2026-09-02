<?php
require_once __DIR__ . '/../config/app.php';
$admin = require_superadmin();
$pdo = db();chdir(__DIR__);
$message = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $id = isset($_POST['user_id']) && is_scalar($_POST['user_id']) ? (int) $_POST['user_id'] : 0;
    $role = is_string($_POST['role'] ?? null) ? $_POST['role'] : '';
    $state = is_string($_POST['state'] ?? null) ? $_POST['state'] : '';
    if (!in_array($role, ['cliente', 'admin', 'superadmin'], true) || !in_array($state, ['activo', 'bloqueado'], true))
        $message = 'Valores de permiso inválidos.';
    elseif ($id === $admin['id'] && ($role !== 'superadmin' || $state !== 'activo'))
        $message = 'No puedes quitarte tus propios permisos de superusuario.';
    elseif ($pdo)
        try {
            $s = $pdo->prepare('UPDATE usuarios SET rol=:role,estado=:state WHERE id=:id');
            $s->execute(['role' => $role, 'state' => $state, 'id' => $id]);
            $message = 'Usuario actualizado.';
        } catch (PDOException $e) {
            error_log('DelfiStock usuarios: ' . $e->getMessage());
            $message = 'No se pudo actualizar el usuario.';
        }
}
$users = [];
if ($pdo)
    $users = $pdo->query('SELECT id,nombre,email,rol,estado,creado_en FROM usuarios ORDER BY id DESC')->fetchAll();
$basePath = '../';
$pageTitle = 'Usuarios';
require __DIR__.'/../includes/header.php';
?>
<section class="page-intro">
    <div class="container"><span class="eyebrow">SUPERUSUARIO</span>
        <h1>Usuarios y permisos</h1>
        <p>Solo el superusuario puede modificar roles y estados.</p>
    </div>
</section>
<section class="section">
    <div class="container"><?php if ($message): ?>
            <p class="form-note" role="alert"><?= e($message) ?></p><?php endif; ?>
        <div class="summary"><?php foreach ($users as $item): ?>
                <div>
                    <span><strong><?= e($item['nombre']) ?></strong><br><?= e($item['email']) ?><br><small><?= e($item['creado_en']) ?></small></span>
                    <form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden"
                            name="user_id" value="<?= (int) $item['id'] ?>"><select name="role"
                            aria-label="Rol"><?php foreach (['cliente', 'admin', 'superadmin'] as $role): ?>
                                <option value="<?= $role ?>" <?= $role === $item['rol'] ? 'selected' : '' ?>><?= $role ?></option>
                            <?php endforeach; ?>
                        </select><select name="state"
                            aria-label="Estado"><?php foreach (['activo', 'bloqueado'] as $state): ?>
                                <option value="<?= $state ?>" <?= $state === $item['estado'] ? 'selected' : '' ?>><?= $state ?>
                                </option><?php endforeach; ?>
                        </select><button class="button button-dark" type="submit">Guardar</button></form>
                </div><?php endforeach; ?>
        </div>
    </div>
</section><?php require '../includes/footer.php'; ?>
