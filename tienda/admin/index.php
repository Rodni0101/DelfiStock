<?php
require_once __DIR__ . '/../config/app.php';
chdir(__DIR__);
$admin = require_admin();
$pdo = db();
$message = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $id = is_scalar($_POST['order_id'] ?? null) ? (int) $_POST['order_id'] : 0;
    $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
    if ($pdo && isset(order_statuses()[$status])) {
        try {
            $pdo->beginTransaction();
            $stmt = $pdo->prepare('SELECT estado FROM pedidos WHERE id=:id FOR UPDATE');
            $stmt->execute(['id' => $id]);
            $old = $stmt->fetchColumn();
            if ($old === false) throw new RuntimeException('Pedido inexistente.');
            if ($old === 'cancelado' && $status !== 'cancelado') throw new RuntimeException('Un pedido cancelado no puede reactivarse.');
            if ($old !== 'cancelado' && $status === 'cancelado') {
                $stmt = $pdo->prepare('SELECT producto_id,cantidad FROM pedido_items WHERE pedido_id=:id');
                $stmt->execute(['id' => $id]);
                $stock = $pdo->prepare('UPDATE productos SET stock=stock+:quantity WHERE id=:id');
                $move = $pdo->prepare('INSERT INTO movimientos_inventario (producto_id,usuario_id,tipo,cantidad,motivo) VALUES (:product,:user,\"devolucion\",:quantity,:reason)');
                foreach ($stmt as $item) {
                    $stock->execute(['quantity' => $item['cantidad'], 'id' => $item['producto_id']]);
                    $move->execute(['product' => $item['producto_id'], 'user' => $admin['id'], 'quantity' => $item['cantidad'], 'reason' => 'Cancelación de pedido #'.$id]);
                }
            }
            $stmt = $pdo->prepare('UPDATE pedidos SET estado=:status WHERE id=:id');
            $stmt->execute(['status' => $status, 'id' => $id]);
            $pdo->commit();
            $message = 'Estado actualizado.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $message = $e->getMessage();
        }
    }
}

$stats = ['sales'=>0,'orders'=>0,'pending'=>0,'customers'=>0,'low_stock'=>0];
$days = []; $top = []; $orders = [];
if ($pdo) {
    $stats['sales'] = (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM ventas WHERE estado='completada' AND DATE(creado_en)=CURDATE()")->fetchColumn();
    $stats['sales'] += (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM pedidos WHERE estado <> 'cancelado' AND DATE(creado_en)=CURDATE()")->fetchColumn();
    $stats['orders'] = (int)$pdo->query('SELECT COUNT(*) FROM pedidos')->fetchColumn() + (int)$pdo->query('SELECT COUNT(*) FROM ventas')->fetchColumn();
    $stats['pending'] = (int)$pdo->query("SELECT COUNT(*) FROM pedidos WHERE estado='pendiente'")->fetchColumn();
    $stats['customers'] = (int)$pdo->query("SELECT COUNT(*) FROM usuarios WHERE rol='cliente'")->fetchColumn();
    $stats['low_stock'] = (int)$pdo->query('SELECT COUNT(*) FROM productos WHERE stock<=5')->fetchColumn();
    $days = $pdo->query("SELECT fecha,SUM(total) total FROM (SELECT DATE(creado_en) fecha,total FROM ventas WHERE estado='completada' AND creado_en>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) UNION ALL SELECT DATE(creado_en),total FROM pedidos WHERE estado<>'cancelado' AND creado_en>=DATE_SUB(CURDATE(),INTERVAL 6 DAY)) x GROUP BY fecha ORDER BY fecha")->fetchAll();
    $top = $pdo->query('SELECT nombre_producto nombre,SUM(cantidad) cantidad FROM venta_items GROUP BY producto_id,nombre_producto ORDER BY cantidad DESC LIMIT 5')->fetchAll();
    $orders = $pdo->query('SELECT p.id,p.numero,p.estado,p.total,p.creado_en,u.nombre FROM pedidos p JOIN usuarios u ON u.id=p.usuario_id ORDER BY p.id DESC LIMIT 25')->fetchAll();
}
$basePath = '../'; $pageTitle = 'Administración'; require __DIR__.'/../includes/header.php';
?>
<section class="page-intro"><div class="container"><span class="eyebrow">SUPERUSUARIO</span><h1>Panel de control</h1><p>Ventas, pedidos e inventario.</p></div></section>
<section class="section"><div class="container">
<div class="trust-grid"><div><strong><?= money($stats['sales']) ?></strong><span>Ventas de hoy</span></div><div><strong><?= $stats['orders'] ?></strong><span>Operaciones</span></div><div><strong><?= $stats['pending'] ?></strong><span>Pedidos pendientes</span></div><div><strong><?= $stats['low_stock'] ?></strong><span>Stock bajo</span></div></div>
<p class="admin-links"><a class="button button-dark" href="ventas.php">Punto de venta</a><a class="button button-outline" href="inventario.php">Inventario</a><a class="button button-outline" href="productos.php">Productos</a><a class="button button-outline" href="categorias.php">Categorías</a><?php if(($admin['role']??'')==='superadmin'): ?><a class="button button-outline" href="usuarios.php">Usuarios</a><?php endif; ?></p>
<?php if($message): ?><p class="form-note" role="status"><?= e($message) ?></p><?php endif; ?>
<div class="graficos"><div class="grafico-card"><h3>Ventas últimos 7 días</h3><canvas id="salesChart"></canvas></div><div class="grafico-card"><h3>Productos más vendidos</h3><div class="summary"><?php foreach($top as $item): ?><div><span><?= e($item['nombre']) ?></span><strong><?= (int)$item['cantidad'] ?></strong></div><?php endforeach; ?><?php if(!$top): ?><p>Aún no hay ventas directas.</p><?php endif; ?></div></div></div>
<h2>Pedidos recientes</h2><div class="summary"><?php foreach($orders as $order): ?><div><span><strong><?= e($order['numero']) ?></strong><br><?= e($order['nombre']) ?><br><small><?= e($order['creado_en']) ?></small></span><strong><?= money((float)$order['total']) ?></strong><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>"><select name="status" aria-label="Estado"><?php foreach(order_statuses() as $key=>$label): ?><option value="<?= e($key) ?>" <?= $key===$order['estado']?'selected':'' ?>><?= e($label) ?></option><?php endforeach; ?></select><button class="button button-dark" type="submit">Guardar</button></form></div><?php endforeach; ?><?php if(!$orders): ?><p>No hay pedidos online registrados.</p><?php endif; ?></div>
</div></section><script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script>new Chart(document.getElementById('salesChart'),{type:'line',data:{labels:<?= json_encode(array_column($days,'fecha'),JSON_UNESCAPED_UNICODE) ?>,datasets:[{label:'Ventas',data:<?= json_encode(array_map('floatval',array_column($days,'total'))) ?>,borderColor:'#0d6870',backgroundColor:'rgba(13,104,112,.12)',fill:true,tension:.35}]},options:{responsive:true,plugins:{legend:{display:false}}}});</script><?php require __DIR__.'/../includes/footer.php'; ?>
