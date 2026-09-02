<?php
declare(strict_types=1);
require_once __DIR__ . '/Configuracion/autenticacion.php';
require_once __DIR__ . '/Configuracion/navegacion.php';
requerir_autenticacion();
require_once __DIR__ . '/Configuracion/conexion.php';
$sucursal = (int) ($_SESSION['id_sucursal'] ?? 1);
$csrf = token_csrf();
$q = $conexion->prepare("SELECT COALESCE(SUM(total),0) total,COUNT(*) cantidad FROM ventas WHERE id_sucursal=? AND estado='COMPLETADA' AND DATE(creado_en)=CURDATE()");
$q->bind_param('i', $sucursal);
$q->execute();
$hoy = $q->get_result()->fetch_assoc();
$q->close();
$q = $conexion->prepare("SELECT COUNT(*) n FROM productos WHERE estado='Activo'");
$q->execute();
$productos = (int) $q->get_result()->fetch_assoc()['n'];
$q->close();
$q = $conexion->prepare('SELECT COALESCE(SUM(stock),0) n FROM inventario WHERE id_sucursal=?');
$q->bind_param('i', $sucursal);
$q->execute();
$stock = (int) $q->get_result()->fetch_assoc()['n'];
$q->close();
$q = $conexion->prepare("SELECT COUNT(*) n FROM inventario i JOIN productos p ON p.id_producto=i.id_producto WHERE i.id_sucursal=? AND p.estado='Activo' AND i.stock<=p.stock_minimo AND i.stock>0");
$q->bind_param('i', $sucursal);
$q->execute();
$bajo = (int) $q->get_result()->fetch_assoc()['n'];
$q->close();
$q = $conexion->prepare("SELECT COUNT(*) n FROM inventario i JOIN productos p ON p.id_producto=i.id_producto WHERE i.id_sucursal=? AND p.estado='Activo' AND i.stock=0");
$q->bind_param('i', $sucursal);
$q->execute();
$agotados = (int) $q->get_result()->fetch_assoc()['n'];
$q->close();
$dias = $conexion->query("SELECT DATE(creado_en) fecha,COALESCE(SUM(total),0) total FROM ventas WHERE id_sucursal={$sucursal} AND estado='COMPLETADA' AND creado_en>=DATE_SUB(CURDATE(),INTERVAL 6 DAY) GROUP BY DATE(creado_en) ORDER BY fecha")->fetch_all(MYSQLI_ASSOC);
$pagos = $conexion->query("SELECT metodo_pago,COALESCE(SUM(total),0) total FROM ventas WHERE id_sucursal={$sucursal} AND estado='COMPLETADA' AND DATE(creado_en)=CURDATE() GROUP BY metodo_pago")->fetch_all(MYSQLI_ASSOC);
$top = $conexion->query("SELECT p.nombre,SUM(d.cantidad) cantidad FROM detalle_ventas d JOIN ventas v ON v.id_venta=d.id_venta JOIN productos p ON p.id_producto=d.id_producto WHERE v.id_sucursal={$sucursal} AND v.estado='COMPLETADA' GROUP BY p.id_producto,p.nombre ORDER BY cantidad DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$alertas = $conexion->query("SELECT p.nombre,i.stock,p.stock_minimo FROM inventario i JOIN productos p ON p.id_producto=i.id_producto WHERE i.id_sucursal={$sucursal} AND p.estado='Activo' AND i.stock<=p.stock_minimo ORDER BY i.stock,p.nombre LIMIT 8")->fetch_all(MYSQLI_ASSOC);
$mov = $conexion->query("SELECT m.tipo,m.cantidad,m.stock_nuevo,m.creado_en,p.nombre FROM movimientos_inventario m JOIN productos p ON p.id_producto=m.id_producto WHERE m.id_sucursal={$sucursal} ORDER BY m.id_movimiento DESC LIMIT 8")->fetch_all(MYSQLI_ASSOC);
function moneda_dashboard(float $n): string
{
    return '$' . number_format($n, 2, ',', '.');
}
?><!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>DelfiPOS - Dashboard</title>
    <link rel="stylesheet" href="CSS/dashboard.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <div class="contenedor">
        <?php render_sidebar("dashboard", $csrf); ?>
        <main class="contenido">
            <header class="barra-superior">
                <div class="titulo"><button type="button" class="menu-btn" id="menuDashboard" aria-label="Abrir menú"><i class="bi bi-list"></i></button><h1>Dashboard</h1></div>
                <div class="usuario">
                    <span><i class="bi bi-shop"></i> Sucursal: <strong><?= escapar_html((string)($sucursal === 1 ? 'Principal' : 'Sucursal '.$sucursal)) ?></strong></span>
                    <div class="perfil"><div class="avatar"><i class="bi bi-person-fill"></i></div><div><strong><?= escapar_html($_SESSION['nombre'] ?? 'Usuario') ?></strong><small><?= ((int)($_SESSION['id_rol'] ?? 0) === 1 ? 'Administrador' : 'Operador') ?></small></div></div>
                </div>
            </header>
            <section class="dashboard">
                <div class="encabezado-dashboard">
                    <div>
                        <h2>Resumen de la tienda</h2>
                        <p class="subtitulo">Información actualizada desde MySQL</p>
                    </div>
                </div>
                <div class="tarjetas">
                    <div class="tarjeta">
                        <div class="icono tarjeta-ventas"><i class="bi bi-cart-check"></i></div>
                        <div class="informacion">
                            <h3>Ventas hoy</h3>
                            <p><?= moneda_dashboard((float) $hoy['total']) ?></p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="icono tarjeta-pedidos"><i class="bi bi-receipt"></i></div>
                        <div class="informacion">
                            <h3>Ventas realizadas</h3>
                            <p><?= (int) $hoy['cantidad'] ?></p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="icono tarjeta-productos"><i class="bi bi-box-seam"></i></div>
                        <div class="informacion">
                            <h3>Productos activos</h3>
                            <p><?= $productos ?></p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="icono tarjeta-clientes"><i class="bi bi-boxes"></i></div>
                        <div class="informacion">
                            <h3>Stock disponible</h3>
                            <p><?= $stock ?></p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="informacion">
                            <h3>Stock bajo</h3>
                            <p><?= $bajo ?></p>
                        </div>
                    </div>
                    <div class="tarjeta">
                        <div class="informacion">
                            <h3>Agotados</h3>
                            <p><?= $agotados ?></p>
                        </div>
                    </div>
                </div>
                <div class="graficos">
                    <div class="grafico-card">
                        <div class="card-titulo">
                            <h3>Ventas últimos 7 días</h3>
                        </div>
                        <div class="grafico"><canvas id="ventasChart"></canvas></div>
                    </div>
                    <div class="grafico-card">
                        <div class="card-titulo">
                            <h3>Ventas por método de pago</h3>
                        </div>
                        <div class="grafico-pago"><canvas id="pagosChart"></canvas></div>
                    </div>
                </div>
                <div class="informacion-dashboard">
                    <div class="panel-dashboard">
                        <h3>Productos más vendidos</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Unidades</th>
                                </tr>
                            </thead>
                            <tbody><?php foreach ($top as $item): ?>
                                    <tr>
                                        <td><?= escapar_html($item['nombre']) ?></td>
                                        <td><?= (int) $item['cantidad'] ?></td>
                                    </tr><?php endforeach; ?><?php if (!$top): ?>
                                    <tr>
                                        <td colspan="2">Aún no hay ventas.</td>
                                    </tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="panel-dashboard">
                        <h3>Alertas de inventario</h3>
                        <table>
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th>Stock</th>
                                    <th>Mínimo</th>
                                </tr>
                            </thead>
                            <tbody><?php foreach ($alertas as $item): ?>
                                    <tr>
                                        <td><?= escapar_html($item['nombre']) ?></td>
                                        <td><?= (int) $item['stock'] ?></td>
                                        <td><?= (int) $item['stock_minimo'] ?></td>
                                    </tr><?php endforeach; ?><?php if (!$alertas): ?>
                                    <tr>
                                        <td colspan="3">No hay alertas.</td>
                                    </tr><?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="panel-dashboard">
                    <h3>Movimientos recientes</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Tipo</th>
                                <th>Stock nuevo</th>
                            </tr>
                        </thead>
                        <tbody><?php foreach ($mov as $item): ?>
                                <tr>
                                    <td><?= escapar_html($item['creado_en']) ?></td>
                                    <td><?= escapar_html($item['nombre']) ?></td>
                                    <td><?= escapar_html($item['tipo']) ?></td>
                                    <td><?= (int) $item['stock_nuevo'] ?></td>
                                </tr><?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <script>new Chart(document.getElementById('ventasChart'), { type: 'line', data: { labels: <?= json_encode(array_column($dias, 'fecha'), JSON_UNESCAPED_UNICODE) ?>, datasets: [{ label: 'Ventas', data: <?= json_encode(array_map('floatval', array_column($dias, 'total'))) ?>, borderColor: '#b42318', backgroundColor: 'rgba(180,35,24,.12)', fill: true, tension: .35 }] }, options: { responsive: true, maintainAspectRatio: false } }); new Chart(document.getElementById('pagosChart'), { type: 'doughnut', data: { labels: <?= json_encode(array_column($pagos, 'metodo_pago'), JSON_UNESCAPED_UNICODE) ?>, datasets: [{ data: <?= json_encode(array_map('floatval', array_column($pagos, 'total'))) ?>, backgroundColor: ['#b42318', '#16a34a', '#f59e0b', '#475569'] }] }, options: { responsive: true, maintainAspectRatio: false } });</script>
<script>
const menuDashboard = document.getElementById('menuDashboard');
const sidebarDashboard = document.querySelector('.sidebar');
if (menuDashboard && sidebarDashboard) {
    menuDashboard.addEventListener('click', () => sidebarDashboard.classList.toggle('menu-abierto'));
}
</script>
</body>

</html>
