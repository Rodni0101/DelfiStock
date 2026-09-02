<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/permisos.php';
requerir_autenticacion();
require_once __DIR__ . '/Configuracion/conexion.php';
$csrf = token_csrf();
$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!token_csrf_valido($_POST['csrf_token'] ?? null))
        $error = 'La sesión expiró.';
    elseif (!es_administrador())
        $error = 'No tienes permisos para modificar categorías.';
    else {
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $descripcion = trim((string) ($_POST['descripcion'] ?? ''));
        try {
            if ($nombre === '')
                throw new InvalidArgumentException('El nombre es obligatorio.');
            $q = $conexion->prepare('INSERT INTO categorias(nombre,descripcion) VALUES(?,?)');
            $q->bind_param('ss', $nombre, $descripcion);
            $q->execute();
            $q->close();
            $mensaje = 'Categoría guardada.';
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (mysqli_sql_exception $e) {
            $error = $e->getCode() === 1062 ? 'La categoría ya existe.' : 'No fue posible guardar la categoría.';
        }
    }
}
$categorias = $conexion->query('SELECT nombre,descripcion,estado FROM categorias ORDER BY nombre')->fetch_all(MYSQLI_ASSOC);
?><!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Categorías - DelfiPOS</title>
    <link rel="stylesheet" href="CSS/productos.css">
</head>

<body>
    <main class="contenido">
        <header class="barra-superior">
            <h1>Categorías</h1><a href="productos.php">Productos</a>
        </header>
        <section class="productos">
            <h2>Categorías</h2><?php if ($mensaje): ?>
                <p class="mensaje-exito"><?= escapar_html($mensaje) ?></p><?php endif; ?><?php if ($error): ?>
                <p class="mensaje-error"><?= escapar_html($error) ?></p><?php endif; ?>
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody><?php foreach ($categorias as $c): ?>
                        <tr>
                            <td><?= escapar_html($c['nombre']) ?></td>
                            <td><?= escapar_html($c['descripcion']) ?></td>
                            <td><?= escapar_html($c['estado']) ?></td>
                        </tr><?php endforeach; ?>
                </tbody>
            </table><?php if (es_administrador()): ?>
                <form method="post" class="form-producto">
                    <h3>Nueva categoría</h3><input type="hidden" name="csrf_token" value="<?= escapar_html($csrf) ?>"><input
                        name="nombre" required maxlength="100" placeholder="Nombre"><input name="descripcion"
                        maxlength="255" placeholder="Descripción"><button type="submit">Guardar categoría</button>
                </form><?php endif; ?>
        </section>
    </main>
</body>

</html>