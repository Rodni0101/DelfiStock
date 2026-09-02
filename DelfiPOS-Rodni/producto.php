<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/autenticacion.php';
require_once __DIR__ . '/Configuracion/conexion.php';
iniciar_sesion_segura();
$id = (int) ($_GET['id'] ?? 0);
$q = $conexion->prepare("SELECT p.id_producto,p.nombre,p.descripcion,p.precio_venta,p.imagen,c.nombre AS categoria,COALESCE(i.stock,0) AS stock FROM productos p LEFT JOIN categorias c ON c.id_categoria=p.id_categoria LEFT JOIN inventario i ON i.id_producto=p.id_producto AND i.id_sucursal=1 WHERE p.id_producto=? AND p.estado='Activo'");
$q->bind_param('i', $id); $q->execute(); $producto = $q->get_result()->fetch_assoc(); $q->close(); $conexion->close();
if (!$producto) { http_response_code(404); exit('Producto no encontrado.'); }
if ($_SERVER['REQUEST_METHOD'] === 'POST' && token_csrf_valido($_POST['csrf_token'] ?? null)) {
    $cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));
    if ((int) $producto['stock'] >= $cantidad) {
        $_SESSION['carrito'][$id] = min((int) $producto['stock'], (int) ($_SESSION['carrito'][$id] ?? 0) + $cantidad);
        header('Location: carrito.php', true, 303); exit;
    }
    $error = 'No hay suficientes unidades disponibles.';
}
function e(?string $valor): string { return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($producto['nombre']) ?> | Tienda Los Delfines</title><link rel="stylesheet" href="CSS/tienda.css"></head><body>
<header class="tienda-header"><a class="marca" href="tienda.php">🐬 <strong>Tienda Los Delfines</strong></a><nav><a href="tienda.php">Catálogo</a><a href="carrito.php">Carrito</a></nav></header><main class="tienda-main"><p><a href="tienda.php">← Volver al catálogo</a></p><article class="detalle-producto"><div><?php if ($producto['imagen']): ?><img src="<?= e($producto['imagen']) ?>" alt="<?= e($producto['nombre']) ?>"><?php else: ?><div class="sin-imagen" aria-hidden="true">🐬</div><?php endif; ?></div><div><p class="categoria"><?= e($producto['categoria'] ?? 'General') ?></p><h1><?= e($producto['nombre']) ?></h1><p><?= e($producto['descripcion']) ?></p><strong class="precio">$<?= number_format((float) $producto['precio_venta'], 2, ',', '.') ?></strong><p class="stock"><?= (int) $producto['stock'] ?> unidades disponibles</p><?php if (!empty($error)): ?><p class="error"><?= e($error) ?></p><?php endif; ?><?php if ((int) $producto['stock'] > 0): ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(token_csrf()) ?>"><label>Cantidad <input type="number" name="cantidad" min="1" max="<?= (int) $producto['stock'] ?>" value="1" required></label><button type="submit">Agregar al carrito</button></form><?php else: ?><p>Producto agotado.</p><?php endif; ?></div></article></main></body></html>
