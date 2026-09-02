<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/autenticacion.php';
require_once __DIR__ . '/Configuracion/conexion.php';
iniciar_sesion_segura();
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_csrf_valido($_POST['csrf_token'] ?? null)) {
    $id = (int) ($_POST['id_producto'] ?? 0);
    if (isset($_POST['vaciar'])) { $_SESSION['carrito'] = []; }
    elseif ($id > 0 && isset($_SESSION['carrito'][$id])) {
        $cantidad = (int) ($_POST['cantidad'] ?? 0);
        if ($cantidad > 0) $_SESSION['carrito'][$id] = $cantidad; else unset($_SESSION['carrito'][$id]);
    }
}
$carrito = $_SESSION['carrito'] ?? [];
$items = []; $total = 0.0;
if ($carrito) {
    $ids = array_map('intval', array_keys($carrito)); $marcadores = implode(',', array_fill(0, count($ids), '?')); $tipos = str_repeat('i', count($ids));
    $q = $conexion->prepare("SELECT p.id_producto,p.nombre,p.precio_venta,p.imagen,COALESCE(i.stock,0) stock FROM productos p LEFT JOIN inventario i ON i.id_producto=p.id_producto AND i.id_sucursal=1 WHERE p.id_producto IN ($marcadores) AND p.estado='Activo'");
    $q->bind_param($tipos, ...$ids); $q->execute(); $filas = $q->get_result()->fetch_all(MYSQLI_ASSOC); $q->close();
    foreach ($filas as $item) { $item['cantidad'] = min((int) $carrito[$item['id_producto']], (int) $item['stock']); if ($item['cantidad'] < 1) { unset($_SESSION['carrito'][$item['id_producto']]); continue; } $item['subtotal'] = $item['cantidad'] * (float) $item['precio_venta']; $total += $item['subtotal']; $items[] = $item; }
}
$conexion->close();
function e(?string $valor): string { return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Carrito | Tienda Los Delfines</title><link rel="stylesheet" href="CSS/tienda.css"></head><body><header class="tienda-header"><a class="marca" href="tienda.php">🐬 <strong>Tienda Los Delfines</strong></a><nav><a href="tienda.php">Catálogo</a><?php if (!empty($_SESSION['id_usuario'])): ?><a href="pedidos.php">Mis pedidos</a><?php else: ?><a href="index.php">Iniciar sesión</a><?php endif; ?></nav></header><main class="tienda-main"><h1>Tu carrito</h1><?php if (!$items): ?><p class="vacio">Tu carrito está vacío. <a href="tienda.php">Ver catálogo</a></p><?php else: ?><section class="carrito-lista"><?php foreach ($items as $item): ?><article class="linea-carrito"><div><h2><?= e($item['nombre']) ?></h2><p>$<?= number_format((float) $item['precio_venta'], 2, ',', '.') ?> · <?= (int) $item['stock'] ?> disponibles</p></div><form method="post"><input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>"><input type="hidden" name="id_producto" value="<?= (int) $item['id_producto'] ?>"><input type="number" name="cantidad" min="0" max="<?= (int) $item['stock'] ?>" value="<?= (int) $item['cantidad'] ?>"><button>Actualizar</button></form><strong>$<?= number_format($item['subtotal'], 2, ',', '.') ?></strong></article><?php endforeach; ?></section><div class="resumen-carrito"><h2>Total: $<?= number_format($total, 2, ',', '.') ?></h2><?php if (!empty($_SESSION['id_usuario'])): ?><a class="boton" href="checkout.php">Continuar compra</a><?php else: ?><a class="boton" href="index.php">Inicia sesión para comprar</a><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>"><button name="vaciar" value="1">Vaciar carrito</button></form></div><?php endif; ?></main></body></html>
