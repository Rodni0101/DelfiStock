<?php $pageTitle = 'Inicio';
require 'includes/header.php';
$featured = array_slice(products(), 0, 4); ?>
<section class="hero">
    <div class="container hero-inner">
        <div class="hero-copy"><span class="eyebrow">NUEVA COLECCIÓN · 2026</span>
            <h1>Todo lo que necesitas,<br><em>en un solo lugar.</em></h1>
            <p>Descubre productos seleccionados para hacer tus días más simples, cómodos y especiales.</p><a
                class="button button-primary" href="productos.php">Ver productos <span>→</span></a>
        </div>
        <div class="hero-art" aria-label="Ilustración decorativa">
            <div class="sun"></div>
            <div class="wave wave-one"></div>
            <div class="wave wave-two"></div><span class="dolphin">🐬</span>
        </div>
    </div>
</section>
<section class="section" id="categorias">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">EXPLORA</span>
                <h2>Compra por categoría</h2>
            </div><a class="text-link" href="productos.php">Ver todas →</a>
        </div>
        <div class="category-grid"><?php foreach (categories() as $c): ?><a class="category-card"
                    href="productos.php?categoria=<?= $c['id'] ?>"><span><?= $c['icon'] ?></span><strong><?= e($c['name']) ?></strong><small>Explorar
                        colección →</small></a><?php endforeach; ?></div>
    </div>
</section>
<section class="section soft">
    <div class="container">
        <div class="section-heading">
            <div><span class="eyebrow">SELECCIÓN DEL DÍA</span>
                <h2>Productos destacados</h2>
            </div><a class="text-link" href="productos.php">Ver catálogo →</a>
        </div>
        <div class="product-grid"><?php foreach ($featured as $p)
            require 'includes/product-card.php'; ?></div>
    </div>
</section>
<section class="trust">
    <div class="container trust-grid">
        <div><strong>Envíos a todo el país</strong><span>Recibe tus productos donde estés.</span></div>
        <div><strong>Compra segura</strong><span>Tu información siempre protegida.</span></div>
        <div><strong>Atención cercana</strong><span>Estamos aquí para ayudarte.</span></div>
    </div>
</section>
<?php require 'includes/footer.php'; ?>