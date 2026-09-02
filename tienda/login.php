<?php
require 'config/app.php';
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $pdo = db(); $user = false;
    try {
        if ($pdo) { $stmt=$pdo->prepare('SELECT id,nombre,email,password,rol,estado FROM usuarios WHERE email=:email LIMIT 1'); $stmt->execute(['email'=>$email]); $user=$stmt->fetch(); }
    } catch (PDOException $e) { error_log('DelfiStock login: '.$e->getMessage()); $error='El servicio no está disponible en este momento.'; }
    if ($user && password_verify((string)($_POST['password'] ?? ''), $user['password'])) {
        if (($user['estado'] ?? 'activo') !== 'activo') { $error='Tu cuenta está bloqueada.'; }
        else { session_regenerate_id(true); $_SESSION['user']=['id'=>(int)$user['id'],'name'=>$user['nombre'],'email'=>$user['email'],'role'=>$user['rol'] ?? 'cliente']; header('Location: index.php'); exit; }
    }
    $error='El correo o la contraseña no son correctos.';
}
$pageTitle='Iniciar sesión'; require 'includes/header.php'; ?>
<section class="auth-section"><form class="auth-card" method="post"><span class="eyebrow">MI CUENTA</span><h1>Bienvenido de nuevo</h1>
    <?php if ($error): ?><p class="form-note" role="alert"><?= e($error) ?></p><?php endif; ?>
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Correo electrónico<input type="email" name="email" required autocomplete="email"></label><label>Contraseña<input type="password" name="password" required autocomplete="current-password"></label><button class="button button-primary full">Iniciar sesión</button><p class="form-note">¿Aún no tienes cuenta? <a href="registro.php">Crear una cuenta</a></p>
</form></section><?php require 'includes/footer.php'; ?>
