<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/permisos.php';
require_once __DIR__ . '/Configuracion/conexion.php';
requerir_autenticacion();
$items = $_SESSION['carrito'] ?? [];
if (!$items) { header('Location: carrito.php', true, 303); exit; }
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_csrf_valido($_POST['csrf_token'] ?? null)) {
    $nombre = trim((string) ($_POST['nombre_entrega'] ?? ''));
    $telefono = trim((string) ($_POST['telefono_entrega'] ?? ''));
    $direccion = trim((string) ($_POST['direccion_entrega'] ?? ''));
    if ($nombre === '' || strlen($nombre) > 150 || strlen($direccion) === 0 || strlen($direccion) > 255) {
        $error = 'Completa correctamente los datos de entrega.';
    } else {
        try {
            $conexion->begin_transaction();
            $lineas = []; $total = 0.0;
            $q = $conexion->prepare("SELECT p.id_producto,p.nombre,p.precio_venta,i.stock FROM productos p INNER JOIN inventario i ON i.id_producto=p.id_producto AND i.id_sucursal=1 WHERE p.id_producto=? AND p.estado='Activo' FOR UPDATE");
            foreach ($items as $id => $cantidad) {
                $id = (int) $id; $cantidad = (int) $cantidad;
                $q->bind_param('i', $id); $q->execute(); $producto = $q->get_result()->fetch_assoc();
                if (!$producto || $cantidad < 1 || (int) $producto['stock'] < $cantidad) throw new RuntimeException('Stock insuficiente para un producto del carrito.');
                $subtotal = $cantidad * (float) $producto['precio_venta']; $lineas[] = [$producto, $cantidad, $subtotal]; $total += $subtotal;
            }
            $q->close(); $uid = (int) $_SESSION['id_usuario']; $estado = 'PENDIENTE';
            $q = $conexion->prepare('INSERT INTO pedidos(id_usuario,nombre_entrega,telefono_entrega,direccion_entrega,subtotal,total,estado) VALUES(?,?,?,?,?,?,?)');
            $q->bind_param('isssdds', $uid, $nombre, $telefono, $direccion, $total, $total, $estado); $q->execute(); $pedido = $conexion->insert_id; $q->close();
            foreach ($lineas as [$producto, $cantidad, $subtotal]) {
                $pid = (int) $producto['id_producto']; $pnombre = (string) $producto['nombre']; $precio = (float) $producto['precio_venta'];
                $q = $conexion->prepare('INSERT INTO detalle_pedidos(id_pedido,id_producto,nombre_producto,cantidad,precio_unitario,subtotal) VALUES(?,?,?,?,?,?)'); $q->bind_param('iisidd', $pedido, $pid, $pnombre, $cantidad, $precio, $subtotal); $q->execute(); $q->close();
                $antes = (int) $producto['stock']; $nuevo = $antes - $cantidad;
                $q = $conexion->prepare('UPDATE inventario SET stock=? WHERE id_producto=? AND id_sucursal=1 AND stock>=?'); $q->bind_param('iii', $nuevo, $pid, $cantidad); $q->execute(); if ($q->affected_rows !== 1) throw new RuntimeException('No fue posible actualizar el inventario.'); $q->close();
                $tipo = 'SALIDA'; $motivo = 'Pedido #' . $pedido;
                $sucursal = 1; $q = $conexion->prepare('INSERT INTO movimientos_inventario(id_producto,id_sucursal,tipo,cantidad,stock_anterior,stock_nuevo,motivo,id_usuario) VALUES(?,?,?,?,?,?,?,?)'); $q->bind_param('iisiiisi', $pid, $sucursal, $tipo, $cantidad, $antes, $nuevo, $motivo, $uid); $q->execute(); $q->close();
            }
            $conexion->commit(); $_SESSION['carrito'] = []; header('Location: pedidos.php?creado=' . $pedido, true, 303); exit;
        } catch (Throwable $exception) { $conexion->rollback(); $error = 'No fue posible crear el pedido. Verifica el stock e inténtalo nuevamente.'; error_log('Checkout: ' . $exception->getMessage()); }
    }
}
$conexion->close();
function e(?string $v): string { return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Checkout | Tienda Los Delfines</title><link rel="stylesheet" href="CSS/tienda.css"></head><body><header class="tienda-header"><a class="marca" href="tienda.php">🐬 <strong>Tienda Los Delfines</strong></a><nav><a href="carrito.php">Carrito</a><a href="pedidos.php">Mis pedidos</a></nav></header><main class="tienda-main"><section class="formulario-tienda"><h1>Confirmar pedido</h1><p>Completa los datos para la entrega.</p><?php if ($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>"><label>Nombre para la entrega<input name="nombre_entrega" maxlength="150" required value="<?= e($_POST['nombre_entrega'] ?? ($_SESSION['nombre'] ?? '')) ?>"></label><label>Teléfono<input name="telefono_entrega" maxlength="40" value="<?= e($_POST['telefono_entrega'] ?? '') ?>"></label><label>Dirección<input name="direccion_entrega" maxlength="255" required value="<?= e($_POST['direccion_entrega'] ?? '') ?>"></label><button type="submit">Confirmar pedido</button></form></section></main></body></html>
