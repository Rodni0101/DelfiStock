<?php $pageTitle = 'Carrito';
require 'includes/header.php';
$items = cart_items();
$total = array_sum(array_column($items, 'total')); ?>
<section class="page-intro">
    <div class="container"><span class="eyebrow">TU COMPRA</span>
        <h1>Carrito</h1>
    </div>
</section>
<section class="section">
    <div class="container cart-layout"><?php if (!$items): ?>
            <div class="empty"><span>🛒</span>
                <h2>Tu carrito está vacío</h2>
                <p>Agrega productos para comenzar tu compra.</p><a class="button button-primary"
                    href="productos.php">Explorar productos</a>
            </div><?php else: ?>
            <form class="cart-list" method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action"
                    value="update"><?php foreach ($items as $p): ?>
                    <div class="cart-row">
                        <div class="cart-thumb"><?= e((string)$p['image']) ?></div>
                        <div><a
                                href="producto.php?id=<?= $p['id'] ?>"><strong><?= e($p['name']) ?></strong></a><small><?= e($p['category']) ?></small>
                        </div><input type="number" name="quantity[<?= $p['id'] ?>]" value="<?= $p['quantity'] ?>" min="1"
                            max="<?= $p['stock'] ?>"><strong><?= money($p['total']) ?></strong><button class="remove"
                            formaction="acciones.php" name="action" value="remove" formmethod="post" type="submit">×<input
                                type="hidden" name="id" value="<?= $p['id'] ?>"></button>
                    </div><?php endforeach; ?><button class="button button-outline" type="submit">Actualizar cantidades</button>
            </form>
            <aside class="summary">
                <h2>Resumen</h2>
                <div><span>Subtotal</span><strong><?= money($total) ?></strong></div>
                <div><span>Envío</span><span>Se calcula al pagar</span></div>
                <hr>
                <div class="summary-total"><span>Total</span><strong><?= money($total) ?></strong></div><button
                    <?php if (current_user()): ?><a class="button button-primary full" href="checkout.php">Continuar al pago</a><?php else: ?><a class="button button-primary full" href="login.php">Inicia sesión para pagar</a><?php endif; ?>
                <form method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="clear"><button
                        class="text-link" type="submit">Vaciar carrito</button></form>
            </aside><?php endif; ?>
    </div>
</section><?php require 'includes/footer.php'; ?>
