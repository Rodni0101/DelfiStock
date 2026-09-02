<?php
declare(strict_types=1);

function render_sidebar(string $activo, string $csrf): void
{
    $enlaces = [
        'dashboard' => ['dashboard.php', 'bi-house-door', 'Dashboard'],
        'productos' => ['productos.php', 'bi-box-seam', 'Productos'],
        'ventas' => ['ventas.php', 'bi-cart-check', 'Ventas'],
        'pedidos' => ['modulos.php?seccion=pedidos', 'bi-receipt', 'Pedidos'],
        'clientes' => ['modulos.php?seccion=clientes', 'bi-people', 'Clientes'],
        'inventario' => ['inventario.php', 'bi-boxes', 'Inventario'],
        'compras' => ['modulos.php?seccion=compras', 'bi-bag-check', 'Compras'],
        'gastos' => ['modulos.php?seccion=gastos', 'bi-cash-coin', 'Gastos'],
        'reportes' => ['modulos.php?seccion=reportes', 'bi-bar-chart', 'Reportes'],
        'repartidores' => ['modulos.php?seccion=repartidores', 'bi-bicycle', 'Repartidores'],
        'usuarios' => ['usuarios_admin.php', 'bi-person-gear', 'Usuarios y permisos'],
        'sucursales' => ['modulos.php?seccion=sucursales', 'bi-shop', 'Sucursales'],
        'configuracion' => ['modulos.php?seccion=configuracion', 'bi-gear', 'Configuración'],
    ];
    ?>
    <aside class="sidebar">
        <div class="logo"><i class="bi bi-cart3"></i><span>DelfiPOS</span></div>
        <nav>
            <?php foreach ($enlaces as $clave => [$url, $icono, $texto]): ?>
                <a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" class="<?= $activo === $clave ? 'activo' : '' ?>">
                    <i class="bi <?= $icono ?>"></i><span><?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></span>
                </a>
            <?php endforeach; ?>
        </nav>
        <form action="logout.php" method="post" class="cerrar">
            <input type="hidden" name="csrf_token" value="<?= escapar_html($csrf) ?>">
            <button type="submit"><i class="bi bi-box-arrow-right"></i><span>Cerrar sesión</span></button>
        </form>
    </aside>
    <?php
}
