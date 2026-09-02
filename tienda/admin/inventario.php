<?php
require_once __DIR__ . '/../config/app.php';
$admin = require_admin();
$pdo = db();chdir(__DIR__);
$message = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    verify_csrf();
    $id = isset($_POST['product_id']) && is_scalar($_POST['product_id']) ? (int) $_POST['product_id'] : 0;
    $delta = is_scalar($_POST['delta'] ?? null) ? (int) $_POST['delta'] : 0;
    $reason = trim((string) ($_POST['reason'] ?? ''));
    $type = $delta >= 0 ? 'entrada' : 'salida';
    if ($delta === 0 || $reason === '')
        $message = 'Indica una cantidad distinta de cero y el motivo.';
    elseif ($pdo)
        try {
            $pdo->beginTransaction();
            $s = $pdo->prepare('SELECT stock FROM productos WHERE id=:id FOR UPDATE');
            $s->execute(['id' => $id]);
            $old = $s->fetchColumn();
            if ($old === false || ((int) $old + $delta) < 0)
                throw new RuntimeException('Producto inexistente o stock insuficiente.');
            $s = $pdo->prepare('UPDATE productos SET stock=stock+:delta WHERE id=:id');
            $s->execute(['delta' => $delta, 'id' => $id]);
            $s = $pdo->prepare('INSERT INTO movimientos_inventario (producto_id,usuario_id,tipo,cantidad,motivo) VALUES (:product,:user,:type,:quantity,:reason)');
            $s->execute(['product' => $id, 'user' => $admin['id'], 'type' => $type, 'quantity' => abs($delta), 'reason' => $reason]);
            $pdo->commit();
            $message = 'Inventario actualizado.';
        } catch (Throwable $e) {
            if ($pdo->inTransaction())
                $pdo->rollBack();
            error_log('DelfiStock inventario: ' . $e->getMessage());
            $message = $e->getMessage();
        }
}
$products = [];
$moves = [];
if ($pdo) {
    $products = $pdo->query('SELECT id,nombre,sku,stock FROM productos ORDER BY nombre')->fetchAll();
    $moves = $pdo->query('SELECT m.*,p.nombre,u.nombre AS usuario FROM movimientos_inventario m JOIN productos p ON p.id=m.producto_id LEFT JOIN usuarios u ON u.id=m.usuario_id ORDER BY m.id DESC LIMIT 100')->fetchAll();
}
$basePath = '../';
$pageTitle = 'Inventario';
require __DIR__.'/../includes/header.php';
?>
<section class="page-intro">
    <div class="container"><span class="eyebrow">ADMINISTRACIÓN</span>
        <h1>Inventario</h1>
        <p>Entradas, salidas, ventas y devoluciones con trazabilidad.</p>
    </div>
</section>
<section class="section">
    <div class="container">
        <p class="form-note" role="status"><?= e($message) ?></p>
        <form class="auth-card" method="post"><input type="hidden" name="csrf"
                value="<?= e(csrf_token()) ?>"><label>Producto<select name="product_id"
                    required><?php foreach ($products as $product): ?>
                        <option value="<?= (int) $product['id'] ?>"><?= e($product['nombre']) ?> ·
                            <?= (int) $product['stock'] ?> unidades</option><?php endforeach; ?>
                </select></label><label>Ajuste de unidades<input type="number" name="delta" required
                    placeholder="+10 entrada / -2 salida"></label><label>Motivo<input name="reason" required
                    maxlength="255" placeholder="Recepción de proveedor"></label><button class="button button-dark"
                type="submit">Registrar movimiento</button></form>
        <h2>Movimientos recientes</h2>
        <div class="summary"><?php foreach ($moves as $move): ?>
                <div><span><strong><?= e($move['nombre']) ?></strong><br><?= e($move['tipo']) ?> ·
                        <?= (int) $move['cantidad'] ?> unidades<br><small><?= e($move['motivo']) ?> ·
                            <?= e((string) $move['creado_en']) ?></small></span><strong><?= e((string) ($move['usuario'] ?? 'Sistema')) ?></strong>
                </div><?php endforeach; ?><?php if (!$moves): ?>
                <p>No hay movimientos registrados.</p><?php endif; ?>
        </div>
    </div>
</section><?php require '../includes/footer.php'; ?>
