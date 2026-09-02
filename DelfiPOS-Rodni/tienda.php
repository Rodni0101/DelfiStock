<?php
declare(strict_types=1);

require_once __DIR__ . '/Configuracion/autenticacion.php';
require_once __DIR__ . '/Configuracion/conexion.php';
iniciar_sesion_segura();

$busqueda = trim((string) ($_GET['q'] ?? ''));
$categoria = (int) ($_GET['categoria'] ?? 0);
$orden = (string) ($_GET['orden'] ?? 'recientes');
$ordenes = [
    'recientes' => 'p.id_producto DESC',
    'nombre' => 'p.nombre ASC',
    'precio_asc' => 'p.precio_venta ASC',
    'precio_desc' => 'p.precio_venta DESC',
];

$categorias = $conexion->query("SELECT id_categoria, nombre FROM categorias WHERE estado='Activo' ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
$sql = "SELECT p.id_producto,p.nombre,p.descripcion,p.precio_venta,p.imagen,c.nombre AS categoria,COALESCE(i.stock,0) AS stock
        FROM productos p
        LEFT JOIN categorias c ON c.id_categoria=p.id_categoria
        LEFT JOIN inventario i ON i.id_producto=p.id_producto AND i.id_sucursal=1
        WHERE p.estado='Activo' AND (p.nombre LIKE CONCAT('%',?,'%') OR p.descripcion LIKE CONCAT('%',?,'%') OR p.codigo LIKE CONCAT('%',?,'%'))";
if ($categoria > 0) {
    $sql .= ' AND p.id_categoria=?';
}
$sql .= ' ORDER BY ' . $ordenes[$orden] . ', p.nombre';
$q = $conexion->prepare($sql);
if ($categoria > 0) {
    $q->bind_param('sssi', $busqueda, $busqueda, $busqueda, $categoria);
} else {
    $q->bind_param('sss', $busqueda, $busqueda, $busqueda);
}
$q->execute();
$productos = $q->get_result()->fetch_all(MYSQLI_ASSOC);
$q->close();
$conexion->close();
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Tienda Los Delfines | Catálogo</title>
    <meta name="description" content="Compra productos de Tienda Los Delfines.">
    <link rel="stylesheet" href="CSS/tienda.css">
</head>

<body>
    <header class="tienda-header"><a class="marca" href="tienda.php">🐬 <strong>Tienda Los Delfines</strong></a>
        <nav><a href="tienda.php">Catálogo</a><a href="carrito.php">Carrito
                (<?= (int) array_sum($_SESSION['carrito'] ?? []) ?>)</a><?php if (!empty($_SESSION['id_usuario'])): ?><a
                    href="pedidos.php">Mis pedidos</a><a href="dashboard.php">Administración</a><?php else: ?><a
                    href="index.php">Iniciar sesión</a><?php endif; ?></nav>
    </header>
    <main class="tienda-main">
        <section class="hero">
            <p class="eyebrow">Compra fácil y rápido</p>
            <h1>Productos para tu hogar</h1>
            <p>Consulta nuestro catálogo y recibe tus productos.</p>
        </section>
        <form class="filtros" method="get"><input name="q" value="<?= e($busqueda) ?>"
                placeholder="Buscar productos..."><select name="categoria">
                <option value="0">Todas las categorías</option><?php foreach ($categorias as $c): ?>
                    <option value="<?= (int) $c['id_categoria'] ?>" <?= $categoria === (int) $c['id_categoria'] ? 'selected' : '' ?>><?= e($c['nombre']) ?></option><?php endforeach; ?>
            </select><select name="orden">
                <option value="recientes">Más recientes</option>
                <option value="nombre" <?= $orden === 'nombre' ? 'selected' : '' ?>>Nombre</option>
                <option value="precio_asc" <?= $orden === 'precio_asc' ? 'selected' : '' ?>>Precio menor</option>
                <option value="precio_desc" <?= $orden === 'precio_desc' ? 'selected' : '' ?>>Precio mayor</option>
            </select><button>Filtrar</button></form>
        <section class="grid-productos"><?php if (!$productos): ?>
                <p class="vacio">No encontramos productos con esos criterios.</p>
            <?php endif; ?><?php foreach ($productos as $p): ?>
                <article class="producto"><a
                        href="producto.php?id=<?= (int) $p['id_producto'] ?>"><?php if ($p['imagen']): ?><img
                                src="<?= e($p['imagen']) ?>" alt="<?= e($p['nombre']) ?>"><?php else: ?>
                            <div class="sin-imagen" aria-hidden="true">🐬</div><?php endif; ?>
                        <p class="categoria"><?= e($p['categoria'] ?? 'General') ?></p>
                        <h2><?= e($p['nombre']) ?></h2><strong
                            class="precio">$<?= number_format((float) $p['precio_venta'], 2, ',', '.') ?></strong>
                    </a>
                    <p class="stock"><?= (int) $p['stock'] > 0 ? 'Disponible' : 'Agotado' ?></p>
                </article><?php endforeach; ?>
        </section>
    </main>
</body>

</html>