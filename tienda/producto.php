<?php
require_once __DIR__ . '/config/app.php';
$id = isset($_GET['id']) && is_scalar($_GET['id']) ? (int) $_GET['id'] : 0;
$p = product($id);
if (!$p) {
    http_response_code(404);
    $pageTitle = 'Producto no encontrado';
    require 'includes/header.php';
    echo '<section class="section container empty"><h1>Producto no encontrado</h1><a class="button button-dark" href="productos.php">Volver al catálogo</a></section>';
    require 'includes/footer.php';
    exit;
}
$pageTitle = $p['name'];
require 'includes/header.php'; ?>
<section class="section">
    <div class="container detail">
        <div class="detail-image"><?php if ($image=product_image_url((string)$p['image'])): ?><img src="<?= e($image) ?>" alt="<?= e($p['name']) ?>" onerror="this.hidden=true;this.parentElement.classList.add('image-fallback') ?>"><?php else: ?><span><?= e((string)$p['image']) ?></span><?php endif; ?></div>
        <div class="detail-copy"><span class="eyebrow"><?= e($p['category']) ?></span>
            <h1><?= e($p['name']) ?></h1>
            <p class="sku">SKU <?= e($p['sku']) ?></p><strong class="detail-price"><?= money($p['price']) ?></strong>
            <p><?= e($p['description']) ?></p>
            <div class="stock <?= $p['stock'] ? '' : 'out' ?>">
                <?= $p['stock'] ? '● Disponible · ' . $p['stock'] . ' unidades' : '● Agotado' ?></div>
            <?php if ($p['stock']): ?>
                <form class="buy-form" method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action"
                        value="add"><input type="hidden" name="id" value="<?= $p['id'] ?>"><label>Cantidad<input
                            type="number" name="quantity" value="1" min="1" max="<?= $p['stock'] ?>"></label><button
                        class="button button-primary" type="submit">Agregar al carrito →</button></form><?php endif; ?>
        </div>
    </div>
</section><?php require 'includes/footer.php'; ?>
