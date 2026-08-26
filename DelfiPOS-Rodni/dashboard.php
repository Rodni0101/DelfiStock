<?php

require_once __DIR__ . '/Configuracion/autenticacion.php';
requerir_autenticacion();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DelfiPOS - Dashboard</title>

    <link rel="stylesheet" href="CSS/dashboard.css">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="contenedor">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">

            <i class="bi bi-cart3"></i>

            <span>DelfiPOS</span>

        </div>


        <nav>

            <a href="dashboard.php" class="activo">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>

           <a href="productos.php">
            <i class="bi bi-box-seam"></i>
             <span>Productos</span>
            </a>

            <a href="#">
                <i class="bi bi-cart-check"></i>
                <span>Ventas</span>
            </a>

            <a href="#">
                <i class="bi bi-receipt"></i>
                <span>Pedidos</span>
            </a>

            <a href="#">
                <i class="bi bi-people"></i>
                <span>Clientes</span>
            </a>

            <a href="#">
                <i class="bi bi-boxes"></i>
                <span>Inventario</span>
            </a>

            <a href="#">
                <i class="bi bi-bag-check"></i>
                <span>Compras</span>
            </a>

            <a href="#">
                <i class="bi bi-cash-coin"></i>
                <span>Gastos</span>
            </a>

            <a href="#">
                <i class="bi bi-bar-chart"></i>
                <span>Reportes</span>
            </a>

            <a href="#">
                <i class="bi bi-bicycle"></i>
                <span>Repartidores</span>
            </a>

            <a href="#">
                <i class="bi bi-person-gear"></i>
                <span>Usuarios</span>
            </a>

            <a href="#">
                <i class="bi bi-shop"></i>
                <span>Sucursales</span>
            </a>

            <a href="#">
                <i class="bi bi-gear"></i>
                <span>Configuración</span>
            </a>

        </nav>


        <a href="logout.php" class="cerrar">

            <i class="bi bi-box-arrow-right"></i>

            <span>Cerrar sesión</span>

        </a>

    </aside>


    <!-- CONTENIDO -->

    <main class="contenido">

        <!-- BARRA SUPERIOR -->

        <header class="barra-superior">

            <div class="titulo">

                <button class="menu-btn">
                    <i class="bi bi-list"></i>
                </button>

                <h1>Dashboard</h1>

            </div>


            <div class="usuario">

                <span>
                    <i class="bi bi-shop"></i>
                    Sucursal: <strong>Principal</strong>
                </span>


                <div class="perfil">

                    <div class="avatar">
                        <i class="bi bi-person-fill"></i>
                    </div>

                    <div>

                        <strong>
                            <?php echo escapar_html($_SESSION["nombre"] ?? 'Usuario'); ?>
                        </strong>

                        <small>
                            Administrador
                        </small>

                    </div>

                </div>

            </div>

        </header>


        <!-- AQUÍ CONSTRUIREMOS EL DASHBOARD -->

        <section class="dashboard">

    <div class="encabezado-dashboard">
        <div>
            <h2>Dashboard</h2>
            <p class="subtitulo">Resumen general de la tienda</p>
        </div>
        <button type="button" class="btn-exportar-dashboard" id="exportarDashboard">
            <i class="bi bi-download"></i>
            Exportar resumen
        </button>
    </div>


    <!-- ================================
         TARJETAS PRINCIPALES
         ================================= -->

    <div class="tarjetas">


        <!-- VENTAS -->

        <div class="tarjeta">

            <div class="icono tarjeta-ventas">

                <i class="bi bi-cart-check"></i>

            </div>

            <div class="informacion">

                <h3>Ventas hoy</h3>

                <p>$1.250.000</p>

                <small class="positivo">

                    <i class="bi bi-arrow-up"></i>

                    12% respecto a ayer

                </small>

            </div>

        </div>


        <!-- PEDIDOS -->

        <div class="tarjeta">

            <div class="icono tarjeta-pedidos">

                <i class="bi bi-receipt"></i>

            </div>

            <div class="informacion">

                <h3>Pedidos hoy</h3>

                <p>45</p>

                <small class="positivo">

                    <i class="bi bi-arrow-up"></i>

                    8% respecto a ayer

                </small>

            </div>

        </div>


        <!-- PRODUCTOS -->

        <div class="tarjeta">

            <div class="icono tarjeta-productos">

                <i class="bi bi-box-seam"></i>

            </div>

            <div class="informacion">

                <h3>Productos</h3>

                <p>1.248</p>

                <small class="positivo">

                    <i class="bi bi-arrow-up"></i>

                    5% respecto al mes pasado

                </small>

            </div>

        </div>


        <!-- CLIENTES -->

        <div class="tarjeta">

            <div class="icono tarjeta-clientes">

                <i class="bi bi-people"></i>

            </div>

            <div class="informacion">

                <h3>Clientes</h3>

                <p>532</p>

                <small class="positivo">

                    <i class="bi bi-arrow-up"></i>

                    16% respecto al mes pasado

                </small>

            </div>

        </div>


    </div>

    <!-- =================================
     GRÁFICOS
     ================================= -->

<div class="graficos">


    <!-- VENTAS DE LOS ÚLTIMOS 7 DÍAS -->

    <div class="grafico-card">

        <div class="card-titulo">

            <h3>Ventas de los últimos 7 días</h3>

        </div>

        <div class="grafico">

            <canvas id="graficoVentas"></canvas>

        </div>

    </div>


    <!-- MÉTODOS DE PAGO -->

    <div class="grafico-card">

        <div class="card-titulo">

            <h3>Métodos de pago (hoy)</h3>

        </div>

        <div class="grafico-pago">

            <canvas id="graficoPagos"></canvas>

        </div>

    </div>


</div>

<!-- =================================
     INFORMACIÓN INFERIOR
     ================================= -->

<div class="informacion-dashboard">

    <!-- PRODUCTOS MÁS VENDIDOS -->

    <div class="panel-dashboard">

        <h3>Productos más vendidos (hoy)</h3>

        <div class="lista-productos">

            <div class="producto-item">
                <span class="numero">1</span>
                <span class="producto-nombre">Coca Cola 600 ml</span>
                <strong>126</strong>
            </div>

            <div class="producto-item">
                <span class="numero">2</span>
                <span class="producto-nombre">Pan Tajado Bimbo</span>
                <strong>95</strong>
            </div>

            <div class="producto-item">
                <span class="numero">3</span>
                <span class="producto-nombre">Leche Entera x 1L</span>
                <strong>80</strong>
            </div>

            <div class="producto-item">
                <span class="numero">4</span>
                <span class="producto-nombre">Huevos x 30</span>
                <strong>65</strong>
            </div>

            <div class="producto-item">
                <span class="numero">5</span>
                <span class="producto-nombre">Arroz x 1kg</span>
                <strong>50</strong>
            </div>

        </div>

    </div>


    <!-- AQUÍ DESPUÉS PONDREMOS -->
    <!-- ÚLTIMOS PEDIDOS -->


    <!-- AQUÍ DESPUÉS PONDREMOS -->
    <!-- ALERTAS -->



<!-- =================================
     ÚLTIMOS PEDIDOS
     ================================= -->

<div class="panel-dashboard">

    <h3>Últimos pedidos</h3>

    <div class="lista-pedidos">


        <div class="pedido-item">

            <div>

                <strong>#00045</strong>

                <span>María López</span>

            </div>

            <strong>$38.200</strong>

            <span class="estado entregado">
                Entregado
            </span>

        </div>


        <div class="pedido-item">

            <div>

                <strong>#00044</strong>

                <span>Juan Pérez</span>

            </div>

            <strong>$45.500</strong>

            <span class="estado pendiente">
                Pendiente
            </span>

        </div>


        <div class="pedido-item">

            <div>

                <strong>#00043</strong>

                <span>Ana Gómez</span>

            </div>

            <strong>$120.000</strong>

            <span class="estado entregado">
                Entregado
            </span>

        </div>


        <div class="pedido-item">

            <div>

                <strong>#00042</strong>

                <span>Carlos Ruiz</span>

            </div>

            <strong>$68.000</strong>

            <span class="estado cancelado">
                Cancelado
            </span>

        </div>


        <div class="pedido-item">

            <div>

                <strong>#00041</strong>

                <span>Laura Díaz</span>

            </div>

            <strong>$95.000</strong>

            <span class="estado entregado">
                Entregado
            </span>
        
    </div>

    

</div>



        </div>

        <!-- =================================
     ALERTAS DE INVENTARIO
     ================================= -->

<div class="panel-dashboard">

    <h3>Alertas</h3>

    <div class="lista-alertas">

        <div class="alerta-item">

            <div class="alerta-icono alerta-roja">
                <i class="bi bi-exclamation-circle-fill"></i>
            </div>

            <div class="alerta-info">

                <strong>Pocas unidades de Coca Cola 600 ml</strong>

                <span>Stock: 8</span>

            </div>

        </div>


        <div class="alerta-item">

            <div class="alerta-icono alerta-naranja">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>

            <div class="alerta-info">

                <strong>Quedan 2 unidades de Leche Entera x 1L</strong>

                <span>Stock: 2</span>

            </div>

        </div>


        <div class="alerta-item">

            <div class="alerta-icono alerta-roja">
                <i class="bi bi-x-circle-fill"></i>
            </div>

            <div class="alerta-info">

                <strong>Arroz x 1kg sin stock</strong>

                <span>Stock: 0</span>

            </div>

        </div>

    </div>

</div>



    </div>

    <!-- =================================
     ACTIVIDAD RECIENTE
     ================================= -->

<div class="actividad">

    <div class="actividad-header">

        <h3>Actividad reciente</h3>

        <button class="btn-actividades">
            Ver todas las actividades
            <i class="bi bi-arrow-right"></i>
        </button>

    </div>


    <div class="actividad-contenido">


        <!-- ACTIVIDAD 1 -->

        <div class="actividad-item">

            <div class="actividad-icono venta">
                <i class="bi bi-cart-check"></i>
            </div>

            <div class="actividad-info">

                <strong>Nueva venta realizada</strong>

                <span>
                    Venta #V-00125 por $56.800
                </span>

            </div>

            <time>
                10:45 a.m.
            </time>

        </div>


        <!-- ACTIVIDAD 2 -->

        <div class="actividad-item">

            <div class="actividad-icono pedido">
                <i class="bi bi-box-seam"></i>
            </div>

            <div class="actividad-info">

                <strong>Nuevo pedido recibido</strong>

                <span>
                    Pedido #00046 de María López
                </span>

            </div>

            <time>
                10:30 a.m.
            </time>

        </div>


        <!-- ACTIVIDAD 3 -->

        <div class="actividad-item">

            <div class="actividad-icono cliente">
                <i class="bi bi-person"></i>
            </div>

            <div class="actividad-info">

                <strong>Cliente registrado</strong>

                <span>
                    Nuevo cliente: Pedro Ramírez
                </span>

            </div>

            <time>
                10:15 a.m.
            </time>

        </div>


        <!-- ACTIVIDAD 4 -->

        <div class="actividad-item">

            <div class="actividad-icono producto">
                <i class="bi bi-box"></i>
            </div>

            <div class="actividad-info">

                <strong>Producto actualizado</strong>

                <span>
                    Arroz x 1kg - Precio actualizado
                </span>

            </div>

            <time>
                10:00 a.m.
            </time>

        </div>


    </div>

</div>


</div>



</section>


    </main>

</div>

<script>

    const botonExportarDashboard = document.getElementById('exportarDashboard');

    botonExportarDashboard.addEventListener('click', function () {
        const filas = [['Indicador', 'Valor']];

        document.querySelectorAll('.tarjetas .tarjeta').forEach(function (tarjeta) {
            const indicador = tarjeta.querySelector('h3')?.textContent.trim();
            const valor = tarjeta.querySelector('.informacion > p')?.textContent.trim();

            if (indicador && valor) {
                filas.push([indicador, valor]);
            }
        });

        const escaparCsv = function (valor) {
            const texto = String(valor).replace(/"/g, '""');
            return /^[=+\-@]/.test(texto) ? `"'${texto}"` : `"${texto}"`;
        };
        const contenido = '\uFEFF' + filas.map(function (fila) {
            return fila.map(escaparCsv).join(',');
        }).join('\r\n');
        const archivo = new Blob([contenido], { type: 'text/csv;charset=utf-8;' });
        const enlace = document.createElement('a');
        enlace.href = URL.createObjectURL(archivo);
        enlace.download = 'resumen-dashboard.csv';
        enlace.click();
        URL.revokeObjectURL(enlace.href);
    });

    /* =================================
       GRÁFICO DE VENTAS
       ================================= */

    const ventas = document.getElementById("graficoVentas");

    new Chart(ventas, {

        type: "line",

        data: {

            labels: [
                "12 May",
                "13 May",
                "14 May",
                "15 May",
                "16 May",
                "17 May",
                "18 May"
            ],

            datasets: [{

                label: "Ventas",

                data: [
                    500000,
                    1000000,
                    1300000,
                    1050000,
                    1750000,
                    1050000,
                    1550000
                ],

                borderColor: "#16a34a",

                backgroundColor: "rgba(22, 163, 74, 0.12)",

                borderWidth: 3,

                tension: 0.4,

                fill: true,

                pointRadius: 5

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    });


    /* =================================
       MÉTODOS DE PAGO
       ================================= */

    const pagos = document.getElementById("graficoPagos");

    new Chart(pagos, {

        type: "doughnut",

        data: {

            labels: [
                "Efectivo",
                "Nequi",
                "Daviplata",
                "Tarjeta"
            ],

            datasets: [{

                data: [
                    660000,
                    310000,
                    200000,
                    100000
                ],

                backgroundColor: [
                    "#c62828",
                    "#16a34a",
                    "#ef4444",
                    "#f59e0b"
                ],

                borderWidth: 0

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: "right"

                }

            }

        }

    });

</script>

</body>

</html>
