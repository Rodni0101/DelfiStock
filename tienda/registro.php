<?php
require 'config/app.php';
$error='';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET')==='POST') {
    verify_csrf(); $name=trim((string)($_POST['name']??'')); $email=strtolower(trim((string)($_POST['email']??''))); $password=(string)($_POST['password']??'');
    if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8) $error='Completa los datos correctamente. La contraseña debe tener al menos 8 caracteres.';
    else if ($pdo=db()) try { $stmt=$pdo->prepare('INSERT INTO usuarios (nombre,email,password) VALUES (:name,:email,:password)'); $stmt->execute(['name'=>$name,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT)]); header('Location: login.php'); exit; } catch (PDOException $e) { error_log('DelfiStock registro: '.$e->getMessage()); $error=$e->getCode()==='23000'?'Ese correo ya está registrado.':'No se pudo crear la cuenta.'; }
    else $error='El servicio no está disponible en este momento.';
}
$pageTitle='Crear cuenta'; require 'includes/header.php'; ?>
<section class="auth-section"><form class="auth-card" method="post"><span class="eyebrow">MI CUENTA</span><h1>Crea tu cuenta</h1><?php if($error): ?><p class="form-note" role="alert"><?= e($error) ?></p><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><label>Nombre completo<input type="text" name="name" required autocomplete="name"></label><label>Correo electrónico<input type="email" name="email" required autocomplete="email"></label><label>Contraseña<input type="password" name="password" minlength="8" required autocomplete="new-password"></label><button class="button button-primary full">Registrarme</button><p class="form-note">¿Ya tienes cuenta? <a href="login.php">Iniciar sesión</a></p></form></section><?php require 'includes/footer.php'; ?>
