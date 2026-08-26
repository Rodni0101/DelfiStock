<?php

require_once __DIR__ . '/Configuracion/autenticacion.php';
requerir_autenticacion();

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>DelfiPOS - Productos</title>

    <!-- CSS -->
    <link rel="stylesheet" href="CSS/productos.css">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>


<body>

<div class="contenedor">


    <!-- =========================================
         MENÚ LATERAL
         ========================================= -->

    <aside class="sidebar">


        <!-- LOGO -->

        <div class="logo">

            <i class="bi bi-cart3"></i>

            <span>DelfiPOS</span>

        </div>


        <!-- MENÚ -->

        <nav>

            <a href="dashboard.php">

                <i class="bi bi-house-door"></i>

                <span>Dashboard</span>

            </a>


            <a href="productos.php" class="activo">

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


        <!-- CERRAR SESIÓN -->

        <a href="logout.php" class="cerrar">

            <i class="bi bi-box-arrow-right"></i>

            <span>Cerrar sesión</span>

        </a>

    </aside>



    <!-- =========================================
         CONTENIDO PRINCIPAL
         ========================================= -->

    <main class="contenido">


        <!-- BARRA SUPERIOR -->

        <header class="barra-superior">

            <div class="titulo">

                <button class="menu-btn">

                    <i class="bi bi-list"></i>

                </button>

                <h1>Productos</h1>

            </div>


            <div class="usuario">

                <span>

                    <i class="bi bi-shop"></i>

                    Sucursal:

                    <strong>Principal</strong>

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



        <!-- =========================================
             CONTENIDO PRODUCTOS
             ========================================= -->

        <section class="productos">


            <!-- ENCABEZADO -->

            <div class="encabezado-productos">

                <div>

                    <h2>Productos</h2>

                    <p>Gestiona los productos de la tienda</p>

                </div>


                <button type="button" class="btn-nuevo" id="btnNuevoProducto">
                <i class="bi bi-plus-lg"></i>
                Nuevo producto
                </button>

            </div>



            <!-- =========================================
                 HERRAMIENTAS
                 ========================================= -->

            <div class="herramientas">


                <!-- BUSCADOR -->

                <div class="buscador">

                    <i class="bi bi-search"></i>

                    <input
                    type="text"
                    id="buscarProducto"
                    placeholder="Buscar producto..."
                    >

                </div>


               <!-- EXPORTAR -->

<div class="exportar-contenedor">

    <button type="button" class="btn-exportar" id="btnExportar">

        <i class="bi bi-download"></i>

        Exportar

        <i class="bi bi-chevron-down"></i>

    </button>

    <div class="menu-exportar" id="menuExportar">

        <button type="button" id="exportarCSV">

            <i class="bi bi-filetype-csv"></i>

            Exportar CSV

        </button>

    </div>

</div>

            </div>



            <!-- =========================================
                 TABLA
                 ========================================= -->

            <div class="tabla-container">

                <table>


                    <thead>

                        <tr>

                            <th>ID</th>

                            <th>Imagen</th>

                            <th>Producto</th>

                            <th>Categoría</th>

                            <th>Precio venta</th>

                            <th>Stock</th>

                            <th>Estado</th>

                            <th>Acciones</th>

                        </tr>

                    </thead>


                    <tbody>


                        <!-- PRODUCTO 1 -->

                        <tr>

                            <td>1</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/coca-cola.png"
                                        alt="Coca Cola"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Coca Cola 600 ml</strong>

                            </td>

                            <td>Bebidas</td>

                            <td>$2.500</td>

                            <td>25</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                <button class="editar" data-id="1">

                                        <i class="bi bi-pencil"></i>
                                      


                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 2 -->

                        <tr>

                            <td>2</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/pan-bimbo.png"
                                        alt="Pan Tajado Bimbo"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Pan Tajado Bimbo</strong>

                            </td>

                            <td>Panadería</td>

                            <td>$3.200</td>

                            <td>15</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 3 -->

                        <tr>

                            <td>3</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/leche.png"
                                        alt="Leche Entera"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Leche Entera x 1L</strong>

                            </td>

                            <td>Lácteos</td>

                            <td>$4.800</td>

                            <td>12</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 4 -->

                        <tr>

                            <td>4</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/huevos.png"
                                        alt="Huevos"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Huevos x 30</strong>

                            </td>

                            <td>Lácteos</td>

                            <td>$15.000</td>

                            <td>8</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 5 -->

                        <tr>

                            <td>5</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/arroz.png"
                                        alt="Arroz"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Arroz x 1kg</strong>

                            </td>

                            <td>Granos</td>

                            <td>$2.600</td>

                            <td>0</td>

                            <td>

                                <span class="estado sin-stock">

                                    Sin stock

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 6 -->

                        <tr>

                            <td>6</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/axion.png"
                                        alt="Axion"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Detergente Axion 450g</strong>

                            </td>

                            <td>Aseo</td>

                            <td>$3.500</td>

                            <td>20</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 7 -->

                        <tr>

                            <td>7</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/papel.png"
                                        alt="Papel Higiénico"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Papel Higiénico Familia</strong>

                            </td>

                            <td>Aseo</td>

                            <td>$6.200</td>

                            <td>18</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>



                        <!-- PRODUCTO 8 -->

                        <tr>

                            <td>8</td>

                            <td>

                                <div class="imagen-producto">

                                    <img
                                        src="imagenes/galletas.png"
                                        alt="Galletas"
                                    >

                                </div>

                            </td>

                            <td>

                                <strong>Galletas Saltín Noel</strong>

                            </td>

                            <td>Snacks</td>

                            <td>$2.000</td>

                            <td>30</td>

                            <td>

                                <span class="estado activo">

                                    Activo

                                </span>

                            </td>

                            <td>

                                <div class="acciones">

                                    <button class="editar">

                                        <i class="bi bi-pencil"></i>

                                    </button>

                                    <button class="eliminar">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </div>

                            </td>

                        </tr>


                    </tbody>

                </table>

            </div>



            <!-- =========================================
                 PAGINACIÓN
                 ========================================= -->

            <div class="paginacion">

                <button>

                    <i class="bi bi-chevron-left"></i>

                    Anterior

                </button>


                <button class="pagina-activa">

                    1

                </button>


                <button>2</button>

                <button>3</button>

                <button>4</button>

                <button>5</button>


                <button>

                    Siguiente

                    <i class="bi bi-chevron-right"></i>

                </button>

            </div>


        </section>


    </main>


</div>

<!-- =========================================
     MODAL NUEVO PRODUCTO
     ========================================= -->

<div class="modal" id="modalProducto">

    <div class="modal-contenido">

        <!-- ENCABEZADO -->

        <div class="modal-header">

            <div>
                <h2>Nuevo producto</h2>
                <p>Registra un nuevo producto en la tienda</p>
            </div>

            <button class="cerrar-modal" id="cerrarModal">
                <i class="bi bi-x-lg"></i>
            </button>

        </div>


        <!-- FORMULARIO -->

        <form id="formProducto">

            <div class="form-grid">


                <!-- NOMBRE -->

                <div class="campo campo-completo">

                    <label for="nombre">
                        Nombre del producto
                    </label>

                    <input
                        type="text"
                        id="nombre"
                        placeholder="Ej: Coca Cola 600 ml"
                        required
                    >

                </div>


                <!-- CATEGORÍA -->

                <div class="campo">

                    <label for="categoria">
                        Categoría
                    </label>

                    <select id="categoria" required>

                        <option value="">
                            Seleccionar categoría
                        </option>

                        <option value="Bebidas">
                            Bebidas
                        </option>

                        <option value="Panadería">
                            Panadería
                        </option>

                        <option value="Lácteos">
                            Lácteos
                        </option>

                        <option value="Granos">
                            Granos
                        </option>

                        <option value="Aseo">
                            Aseo
                        </option>

                        <option value="Snacks">
                            Snacks
                        </option>

                    </select>

                </div>


                <!-- CÓDIGO -->

                <div class="campo">

                    <label for="codigo">
                        Código de barras
                    </label>

                    <input
                        type="text"
                        id="codigo"
                        placeholder="Ej: 770123456789"
                    >

                </div>


                <!-- PRECIO COMPRA -->

                <div class="campo">

                    <label for="precioCompra">
                        Precio de compra
                    </label>

                    <div class="input-precio">

                        <span>$</span>

                        <input
                            type="number"
                            id="precioCompra"
                            placeholder="0"
                            min="0"
                        >

                    </div>

                </div>


                <!-- PRECIO VENTA -->

                <div class="campo">

                    <label for="precioVenta">
                        Precio de venta
                    </label>

                    <div class="input-precio">

                        <span>$</span>

                        <input
                            type="number"
                            id="precioVenta"
                            placeholder="0"
                            min="0"
                            required
                        >

                    </div>

                </div>


                <!-- STOCK -->

                <div class="campo">

                    <label for="stock">
                        Stock inicial
                    </label>

                    <input
                        type="number"
                        id="stock"
                        placeholder="0"
                        min="0"
                        required
                    >

                </div>


                <!-- ESTADO -->

                <div class="campo">

                    <label for="estado">
                        Estado
                    </label>

                    <select id="estado">

                        <option value="Activo">
                            Activo
                        </option>

                        <option value="Inactivo">
                            Inactivo
                        </option>

                    </select>

                </div>


                <!-- IMAGEN -->

                <div class="campo campo-completo">

                    <label for="imagen">
                        Imagen del producto
                    </label>

                    <div class="subir-imagen">

                        <i class="bi bi-cloud-arrow-up"></i>

                        <span>
                            Selecciona una imagen
                        </span>

                        <small>
                            PNG, JPG o WEBP
                        </small>

                        <input
                            type="file"
                            id="imagen"
                            accept="image/png,image/jpeg,image/webp"
                        >

                    </div>

                </div>


            </div>


            <!-- BOTONES -->

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn-cancelar"
                    id="btnCancelar"
                >
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="btn-guardar"
                >

                    <i class="bi bi-check-lg"></i>

                    Guardar producto

                </button>

            </div>

        </form>

    </div>

</div>


<script>

const btnNuevoProducto = document.getElementById("btnNuevoProducto");

const modalProducto = document.getElementById("modalProducto");

const cerrarModal = document.getElementById("cerrarModal");

const btnCancelar = document.getElementById("btnCancelar");


// ABRIR MODAL

btnNuevoProducto.addEventListener("click", function () {

    modalProducto.classList.add("mostrar");

});


// CERRAR MODAL

cerrarModal.addEventListener("click", function () {

    modalProducto.classList.remove("mostrar");

});


btnCancelar.addEventListener("click", function () {

    modalProducto.classList.remove("mostrar");

});


// CERRAR AL HACER CLICK AFUERA

modalProducto.addEventListener("click", function (e) {

    if (e.target === modalProducto) {

        modalProducto.classList.remove("mostrar");

    }

});


// FORMULARIO

document.getElementById("formProducto").addEventListener("submit", function (e) {

    e.preventDefault();

    alert("Producto preparado para guardar. Más adelante lo conectaremos con MySQL.");

});

// BUSCAR PRODUCTOS
const buscarProducto = document.getElementById("buscarProducto");

buscarProducto.addEventListener("input", function () {

    const texto = this.value.toLowerCase().trim();

    const filas = document.querySelectorAll("tbody tr");

    filas.forEach(function (fila) {

        const nombreProducto = fila
            .querySelector("td:nth-child(3)")
            .textContent
            .toLowerCase();

        if (nombreProducto.includes(texto)) {
            fila.style.display = "";
        } else {
            fila.style.display = "none";
        }

    });

});

// =========================================
// EDITAR PRODUCTO
// =========================================

const botonesEditar = document.querySelectorAll(".editar");

botonesEditar.forEach(function (boton) {

    boton.addEventListener("click", function () {

        // Obtener la fila del producto
        const fila = this.closest("tr");

        // Obtener datos de la tabla
        const idProducto = this.dataset.id;

        const nombreProducto = fila
            .querySelector("td:nth-child(3)")
            .textContent
            .trim();

        const categoriaProducto = fila
            .querySelector("td:nth-child(4)")
            .textContent
            .trim();

        const precioVentaProducto = fila
            .querySelector("td:nth-child(5)")
            .textContent
            .replace("$", "")
            .replace(".", "")
            .trim();

        const stockProducto = fila
            .querySelector("td:nth-child(6)")
            .textContent
            .trim();

        const estadoProducto = fila
            .querySelector(".estado")
            .textContent
            .trim();


        // =========================================
        // CARGAR DATOS EN EL FORMULARIO
        // =========================================

        document.getElementById("nombre").value = nombreProducto;

        document.getElementById("categoria").value = categoriaProducto;

        document.getElementById("precioVenta").value = precioVentaProducto;

        document.getElementById("stock").value = stockProducto;

        document.getElementById("estado").value = estadoProducto;


        // =========================================
        // LIMPIAR CAMPOS QUE TODAVÍA NO TENEMOS
        // =========================================

        document.getElementById("codigo").value = "";

        document.getElementById("precioCompra").value = "";


        // =========================================
        // CAMBIAR TÍTULO DEL MODAL
        // =========================================

        document.querySelector(".modal-header h2").textContent =
            "Editar producto";

        document.querySelector(".modal-header p").textContent =
            "Modifica la información del producto";


        // =========================================
        // ABRIR MODAL
        // =========================================

        modalProducto.classList.add("mostrar");


        // Mostrar en consola para comprobar
        console.log("Editando producto:", idProducto);

    });

});

// =========================================
// EXPORTAR PRODUCTOS
// =========================================

const btnExportar = document.getElementById("btnExportar");
const menuExportar = document.getElementById("menuExportar");
const exportarCSV = document.getElementById("exportarCSV");

btnExportar.addEventListener("click", function (e) {
    e.stopPropagation();
    menuExportar.classList.toggle("mostrar");
});

document.addEventListener("click", function (e) {
    if (!btnExportar.contains(e.target) && !menuExportar.contains(e.target)) {
        menuExportar.classList.remove("mostrar");
    }
});

exportarCSV.addEventListener("click", function () {
    const tabla = document.querySelector(".tabla-container table");
    const filas = [];

    tabla.querySelectorAll("thead tr, tbody tr").forEach(function (fila) {
        if (fila.style.display === "none") {
            return;
        }

        const celdas = Array.from(fila.querySelectorAll("th, td"));
        filas.push(celdas.slice(0, 7).map(function (celda) {
            const texto = celda.textContent.replace(/\s+/g, " ").trim().replace(/"/g, '""');
            return /^[=+\-@]/.test(texto) ? `"'${texto}"` : `"${texto}"`;
        }).join(","));
    });

    const archivo = new Blob(["\uFEFF" + filas.join("\r\n")], { type: "text/csv;charset=utf-8;" });
    const enlace = document.createElement("a");
    enlace.href = URL.createObjectURL(archivo);
    enlace.download = "productos.csv";
    enlace.click();
    URL.revokeObjectURL(enlace.href);
    menuExportar.classList.remove("mostrar");
});

</script>

</body>

</html>
