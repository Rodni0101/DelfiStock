<?php require_once __DIR__ . '/../config/app.php';
$pageTitle = $pageTitle ?? STORE_NAME; ?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle) ?> · <?= STORE_NAME ?></title>
    <link rel="stylesheet" href="<?= e($basePath ?? '') ?>assets/css/tienda.css">
</head>

<body>
    <header class="site-header">
        <div class="container nav"><a class="brand" href="<?= e($basePath ?? '') ?>index.php"><span class="brand-mark">◒</span><span>Tienda
                    <strong>Los Delfines</strong></span></a><button class="menu-toggle"
                aria-label="Abrir menú">☰</button>
            <nav class="main-nav"><a href="<?= e($basePath ?? '') ?>index.php">Inicio</a><a href="<?= e($basePath ?? '') ?>productos.php">Productos</a><a
                    href="<?= e($basePath ?? '') ?>productos.php#categorias">Categorías</a></nav>
            <form class="nav-search" action="<?= e($basePath ?? '') ?>productos.php"><input name="buscar" placeholder="Buscar productos..."
                    aria-label="Buscar productos"><button type="submit">⌕</button></form><a class="cart-link" href="<?= e($basePath ?? '') ?>carrito.php">🛒
                <span>Carrito</span><b><?= cart_count() ?></b></a>
            <?php if (!empty($_SESSION['user'])): ?>
                <a class="user-link" href="<?= e($basePath ?? '') ?>cuenta.php" title="Cuenta de <?= e((string)$_SESSION['user']['name']) ?>">
                    <span class="user-icon" aria-hidden="true"></span>
                    <span class="user-name"><?= e((string)$_SESSION['user']['name']) ?></span>
                </a>
                <?php if (is_admin()): ?><a class="login-link" href="<?= e($basePath ?? '') ?>admin/index.php">Admin</a><?php endif; ?>
                <a class="login-link logout-link" href="<?= e($basePath ?? '') ?>logout.php">Salir</a>
            <?php else: ?>
                <a class="login-link" href="<?= e($basePath ?? '') ?>login.php">◯ <span>Iniciar sesión</span></a>
            <?php endif; ?>
        </div>
    </header>
    <main>
