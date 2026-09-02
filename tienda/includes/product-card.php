<?php
if (!isset($p) || !is_array($p)) return;
$p += ['id'=>0, 'image'=>'🐬', 'stock'=>0, 'category'=>'General', 'name'=>'Producto', 'price'=>0];
?>
<article class="product-card"><a class="product-image"
        href="producto.php?id=<?= (int)$p['id'] ?>"><?php if ($image=product_image_url((string)$p['image'])): ?><img src="<?= e($image) ?>" alt="<?= e((string)$p['name']) ?>" loading="lazy" onerror="this.hidden=true;this.parentElement.classList.add('image-fallback') ?>"><?php else: ?><span><?= e((string)$p['image']) ?></span><?php endif; ?><?php if ((int)$p['stock'] === 0): ?><i>Agotado</i><?php endif; ?></a>
    <div class="product-info"><small><?= e((string)$p['category']) ?></small>
        <h3><a href="producto.php?id=<?= (int)$p['id'] ?>"><?= e((string)$p['name']) ?></a></h3>
        <strong><?= money((float)$p['price']) ?></strong>
        <div class="card-actions"><a class="button button-outline" href="producto.php?id=<?= (int)$p['id'] ?>">Ver
                producto</a><?php if ((int)$p['stock'] > 0): ?>
                <form method="post" action="acciones.php"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="add"><input
                        type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button class="button button-dark" type="submit">Agregar</button>
                </form><?php endif; ?>
        </div>
    </div>
</article>
