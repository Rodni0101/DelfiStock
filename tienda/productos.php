<?php
require_once __DIR__ . '/config/app.php';
$pageTitle = 'Productos';
$filters = ['search' => isset($_GET['buscar']) && is_string($_GET['buscar']) ? trim($_GET['buscar']) : '', 'category' => isset($_GET['categoria']) && is_scalar($_GET['categoria']) ? (int) $_GET['categoria'] : 0, 'availability' => isset($_GET['disponibilidad']) && is_string($_GET['disponibilidad']) ? $_GET['disponibilidad'] : ''];
$items = products($filters);
require 'includes/header.php'; ?>
<section class="page-intro">
    <div class="container"><span class="eyebrow">CATÁLOGO</span>
        <h1>Encuentra tus favoritos</h1>
        <p>Explora nuestra selección y descubre algo especial.</p>
    </div>
</section>
<section class="section">
    <div class="container catalog-layout">
        <aside class="filters">
            <form><label>Buscar<input name="buscar" value="<?= e($filters['search']) ?>"
                        placeholder="Nombre, marca o SKU"></label><label>Categoría<select name="categoria">
                        <option value="0">Todas</option><?php foreach (categories() as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filters['category'] == $c['id'] ? 'selected' : '' ?>>
                                <?= e($c['name']) ?></option><?php endforeach; ?>
                    </select></label><label>Disponibilidad<select name="disponibilidad">
                        <option value="">Todas</option>
                        <option value="available" <?= $filters['availability'] === 'available' ? 'selected' : '' ?>>Disponibles
                        </option>
                    </select></label><button class="button button-dark" type="submit">Aplicar filtros</button></form>
        </aside>
        <div class="catalog-results">
            <div class="results-top"><span><?= count($items) ?>
                    productos</span><?php if ($filters['search']): ?><span>Resultados para
                        “<?= e($filters['search']) ?>”</span><?php endif; ?></div>
            <div class="product-grid">
                <?php foreach ($items as $p):
                    require 'includes/product-card.php'; endforeach;
                if (!$items): ?>
                    <div class="empty"><span>◌</span>
                        <h3>No encontramos productos</h3>
                        <p>Prueba con otra búsqueda o limpia los filtros.</p><a class="button button-outline"
                            href="productos.php">Ver todo</a>
                    </div><?php endif; ?>
            </div>
        </div>
    </div>
</section><?php require 'includes/footer.php'; ?>
