<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/permisos.php';
require_once __DIR__ . '/Configuracion/navegacion.php';
requerir_autenticacion();
require_once __DIR__ . '/Configuracion/conexion.php';

$csrf = token_csrf();
$mensaje = '';
$error = '';
$sucursal = (int) ($_SESSION['id_sucursal'] ?? 0);
$usuario = (int) ($_SESSION['id_usuario'] ?? 0);
$tiposMovimiento = ['ENTRADA', 'SALIDA', 'AJUSTE', 'DEVOLUCION'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $enTransaccion = false;
    try {
        if (!token_csrf_valido($_POST['csrf_token'] ?? null)) throw new RuntimeException('La sesión expiró. Recarga la página e inténtalo de nuevo.');
        if (!es_administrador()) throw new RuntimeException('Solo un administrador puede ajustar el inventario.');
        $producto = filter_var($_POST['id_producto'] ?? 0, FILTER_VALIDATE_INT);
        $cantidad = filter_var($_POST['cantidad'] ?? 0, FILTER_VALIDATE_INT);
        $tipo = strtoupper(trim((string) ($_POST['tipo'] ?? '')));
        $motivo = trim((string) ($_POST['motivo'] ?? ''));
        if (!$producto || !$cantidad || $cantidad < 1 || !in_array($tipo, $tiposMovimiento, true)) throw new InvalidArgumentException('Selecciona un producto, tipo de movimiento y cantidad válida.');
        if ($motivo === '' || mb_strlen($motivo) > 255) throw new InvalidArgumentException('El motivo es obligatorio y no puede superar 255 caracteres.');

        $q = $conexion->prepare("SELECT id_sucursal FROM sucursales WHERE id_sucursal = ? AND estado = 'Activo'");
        $q->bind_param('i', $sucursal); $q->execute();
        if (!$q->get_result()->fetch_assoc()) throw new RuntimeException('La sucursal activa de la sesión no es válida.');
        $q->close();
        $q = $conexion->prepare("SELECT id_usuario FROM usuarios WHERE id_usuario = ? AND estado = 'Activo'");
        $q->bind_param('i', $usuario); $q->execute();
        if (!$q->get_result()->fetch_assoc()) throw new RuntimeException('El usuario de la sesión no es válido.');
        $q->close();

        $conexion->begin_transaction(); $enTransaccion = true;
        $q = $conexion->prepare("SELECT i.stock FROM inventario i INNER JOIN productos p ON p.id_producto = i.id_producto WHERE i.id_producto = ? AND i.id_sucursal = ? AND p.estado = 'Activo' FOR UPDATE");
        $q->bind_param('ii', $producto, $sucursal); $q->execute(); $fila = $q->get_result()->fetch_assoc(); $q->close();
        if (!$fila) throw new RuntimeException('El producto no tiene inventario configurado para esta sucursal.');
        $antes = (int) $fila['stock'];
        $nuevo = match ($tipo) { 'ENTRADA', 'DEVOLUCION' => $antes + $cantidad, 'SALIDA' => $antes - $cantidad, 'AJUSTE' => $cantidad };
        if ($nuevo < 0) throw new RuntimeException('Stock insuficiente para registrar la salida.');
        $q = $conexion->prepare('UPDATE inventario SET stock = ? WHERE id_producto = ? AND id_sucursal = ?');
        $q->bind_param('iii', $nuevo, $producto, $sucursal); $q->execute(); $q->close();
        $q = $conexion->prepare('INSERT INTO movimientos_inventario (id_producto, id_sucursal, tipo, cantidad, stock_anterior, stock_nuevo, motivo, id_usuario) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $q->bind_param('iisiiisi', $producto, $sucursal, $tipo, $cantidad, $antes, $nuevo, $motivo, $usuario); $q->execute(); $q->close();
        $conexion->commit(); $enTransaccion = false; $mensaje = 'Movimiento registrado correctamente.';
    } catch (Throwable $e) {
        if ($enTransaccion) $conexion->rollback();
        $error = $e instanceof InvalidArgumentException || $e instanceof RuntimeException ? $e->getMessage() : 'No fue posible registrar el movimiento.';
        error_log('Inventario: ' . $e->getMessage());
    }
}

$q = $conexion->prepare("SELECT p.id_producto, p.codigo, p.nombre, p.stock_minimo, c.nombre AS categoria, COALESCE(i.stock, 0) AS stock FROM productos p LEFT JOIN categorias c ON c.id_categoria = p.id_categoria LEFT JOIN inventario i ON i.id_producto = p.id_producto AND i.id_sucursal = ? WHERE p.estado = 'Activo' ORDER BY p.nombre");
$q->bind_param('i', $sucursal); $q->execute(); $productos = $q->get_result()->fetch_all(MYSQLI_ASSOC); $q->close();
$q = $conexion->prepare("SELECT m.creado_en, m.tipo, m.cantidad, m.stock_nuevo, m.motivo, p.nombre, u.nombre AS usuario_nombre FROM movimientos_inventario m INNER JOIN productos p ON p.id_producto = m.id_producto INNER JOIN usuarios u ON u.id_usuario = m.id_usuario WHERE m.id_sucursal = ? ORDER BY m.id_movimiento DESC LIMIT 30");
$q->bind_param('i', $sucursal); $q->execute(); $movimientos = $q->get_result()->fetch_all(MYSQLI_ASSOC); $q->close();
$totalProductos = count($productos);
$totalUnidades = array_sum(array_map(static fn (array $p): int => (int) $p['stock'], $productos));
$agotados = count(array_filter($productos, static fn (array $p): bool => (int) $p['stock'] === 0));
$bajos = count(array_filter($productos, static fn (array $p): bool => (int) $p['stock'] > 0 && (int) $p['stock'] <= (int) $p['stock_minimo']));
function estado_inventario(int $stock, int $minimo): array { return $stock === 0 ? ['Agotado', 'sin-stock'] : ($stock <= $minimo ? ['Stock bajo', 'stock-bajo'] : ['Normal', 'activo']); }
?>
<!doctype html>
<html lang="es"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Inventario | DelfiPOS</title><link rel="stylesheet" href="CSS/productos.css"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"></head>
<body><div class="contenedor"><?php render_sidebar('inventario', $csrf); ?><main class="contenido">
<header class="barra-superior"><div class="titulo"><button type="button" class="menu-btn" id="menuVista" aria-label="Abrir menú"><i class="bi bi-list"></i></button><h1>Inventario</h1></div><div class="usuario"><span><i class="bi bi-shop"></i> Sucursal: <strong><?= $sucursal ?></strong></span><div class="perfil"><div class="avatar"><i class="bi bi-person-fill"></i></div><div><strong><?= escapar_html($_SESSION['nombre'] ?? 'Usuario') ?></strong><small><?= es_administrador() ? 'Administrador' : 'Operador' ?></small></div></div></div></header>
<section class="productos inventario-vista"><div class="encabezado-productos"><div><span class="eyebrow">Control por sucursal</span><h2>Existencias actuales</h2><p>Consulta el stock y registra movimientos de forma segura.</p></div></div>
<?php if ($mensaje): ?><p class="mensaje-exito"><?= escapar_html($mensaje) ?></p><?php endif; ?><?php if ($error): ?><p class="mensaje-error"><?= escapar_html($error) ?></p><?php endif; ?>
<div class="inventario-resumen"><article><span class="resumen-icono"><i class="bi bi-box-seam"></i></span><div><small>Productos activos</small><strong><?= $totalProductos ?></strong></div></article><article><span class="resumen-icono verde"><i class="bi bi-stack"></i></span><div><small>Unidades en stock</small><strong><?= $totalUnidades ?></strong></div></article><article><span class="resumen-icono amarillo"><i class="bi bi-exclamation-triangle"></i></span><div><small>Stock bajo</small><strong><?= $bajos ?></strong></div></article><article><span class="resumen-icono rojo"><i class="bi bi-slash-circle"></i></span><div><small>Agotados</small><strong><?= $agotados ?></strong></div></article></div>
<div class="tabla-container inventario-tabla"><table><thead><tr><th>Producto</th><th>Código</th><th>Categoría</th><th>Stock</th><th>Mínimo</th><th>Estado</th></tr></thead><tbody><?php if (!$productos): ?><tr><td colspan="6" class="estado-vacio">No hay productos activos para mostrar en esta sucursal.</td></tr><?php endif; ?><?php foreach ($productos as $p): [$estado, $clase] = estado_inventario((int) $p['stock'], (int) $p['stock_minimo']); ?><tr><td><strong><?= escapar_html($p['nombre']) ?></strong></td><td><?= escapar_html($p['codigo']) ?></td><td><?= escapar_html($p['categoria'] ?: 'Sin categoría') ?></td><td class="cantidad-stock"><?= (int) $p['stock'] ?></td><td><?= (int) $p['stock_minimo'] ?></td><td><span class="estado <?= $clase ?>"><?= $estado ?></span></td></tr><?php endforeach; ?></tbody></table></div>
<?php if (es_administrador()): ?><form method="post" class="form-producto inventario-form"><div class="form-titulo"><h3>Registrar movimiento</h3><small>Los cambios se aplican a la sucursal activa.</small></div><input type="hidden" name="csrf_token" value="<?= escapar_html($csrf) ?>"><div class="inventario-form-grid"><label>Producto<select name="id_producto" required><option value="">Selecciona un producto</option><?php foreach ($productos as $p): ?><option value="<?= (int) $p['id_producto'] ?>"><?= escapar_html($p['nombre']) ?> · <?= (int) $p['stock'] ?> disponibles</option><?php endforeach; ?></select></label><label>Tipo<select name="tipo" required><option value="ENTRADA">Entrada</option><option value="SALIDA">Salida</option><option value="DEVOLUCION">Devolución</option><option value="AJUSTE">Ajuste (nueva existencia)</option></select></label><label>Cantidad<input name="cantidad" type="number" min="1" required placeholder="Ej. 10"></label><label>Motivo<input name="motivo" required maxlength="255" placeholder="Compra, conteo físico..."></label><button type="submit"><i class="bi bi-arrow-left-right"></i> Registrar</button></div></form><?php else: ?><div class="aviso-inventario"><i class="bi bi-info-circle"></i> Puedes consultar el inventario. Los ajustes de stock requieren permisos de administrador.</div><?php endif; ?>
<div class="subtitulo-seccion"><div><span class="eyebrow">Trazabilidad</span><h3>Movimientos recientes</h3></div><span class="contador-registros"><?= count($movimientos) ?> registros</span></div><div class="tabla-container inventario-tabla"><table><thead><tr><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Stock nuevo</th><th>Motivo</th><th>Usuario</th></tr></thead><tbody><?php if (!$movimientos): ?><tr><td colspan="7" class="estado-vacio">Todavía no hay movimientos registrados en esta sucursal.</td></tr><?php endif; ?><?php foreach ($movimientos as $m): ?><tr><td><?= escapar_html($m['creado_en']) ?></td><td><strong><?= escapar_html($m['nombre']) ?></strong></td><td><span class="badge-movimiento <?= strtolower($m['tipo']) ?>"><?= escapar_html($m['tipo']) ?></span></td><td><?= (int) $m['cantidad'] ?></td><td class="cantidad-stock"><?= (int) $m['stock_nuevo'] ?></td><td><?= escapar_html($m['motivo']) ?></td><td><?= escapar_html($m['usuario_nombre']) ?></td></tr><?php endforeach; ?></tbody></table></div>
</section></main></div><script>const menuVista=document.getElementById('menuVista'),sidebarVista=document.querySelector('.sidebar');if(menuVista&&sidebarVista)menuVista.addEventListener('click',()=>sidebarVista.classList.toggle('menu-abierto'));</script></body></html>
