<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require __DIR__.'/../config/app.php';
if ($argc !== 4) { fwrite(STDERR, "Uso: php tienda/tools/create_admin.php \"Nombre\" correo contraseña\n"); exit(1); }
[$script,$name,$email,$password]=$argv;$email=strtolower(trim($email));
if (!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12) { fwrite(STDERR,"Correo inválido o contraseña menor de 12 caracteres.\n");exit(1); }
$pdo=db();if(!$pdo){fwrite(STDERR,"No se pudo conectar a DelfiStock.\n");exit(1);}
$s=$pdo->prepare('INSERT INTO usuarios (nombre,email,password,rol,estado) VALUES (:name,:email,:password,"superadmin","activo") ON DUPLICATE KEY UPDATE nombre=VALUES(nombre),password=VALUES(password),rol="superadmin",estado="activo"');
$s->execute(['name'=>$name,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT)]);
fwrite(STDOUT,"Superusuario creado o actualizado: {$email}\n");
