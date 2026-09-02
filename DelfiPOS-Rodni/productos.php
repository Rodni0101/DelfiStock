<?php
require_once __DIR__ . '/Configuracion/permisos.php';
require_once __DIR__ . '/Configuracion/navegacion.php';
requerir_autenticacion();
require_once __DIR__ . '/Configuracion/conexion.php';
$csrf = token_csrf();
$mensaje = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!token_csrf_valido($_POST['csrf_token'] ?? null))
        $error = 'La sesión expiró.';
    elseif (!es_administrador())
        $error = 'No tienes permisos para modificar productos.';
    else {
        $id = (int) ($_POST['id_producto'] ?? 0);
        $codigo = trim((string) ($_POST['codigo'] ?? ''));
        $nombre = trim((string) ($_POST['nombre'] ?? ''));
        $categoria = (int) ($_POST['id_categoria'] ?? 0);
        $compra = (float) ($_POST['precio_compra'] ?? 0);
        $venta = (float) ($_POST['precio_venta'] ?? 0);
        $minimo = (int) ($_POST['stock_minimo'] ?? 0);
        $inicial = (int) ($_POST['stock_inicial'] ?? 0);
        try {
            if ($codigo === '' || $nombre === '' || $venta <= 0 || $compra < 0 || $minimo < 0 || $inicial < 0)
                throw new InvalidArgumentException('Completa correctamente los campos.');
            if ($id) {
                $q = $conexion->prepare('UPDATE productos SET codigo=?,nombre=?,id_categoria=NULLIF(?,0),precio_compra=?,precio_venta=?,stock_minimo=? WHERE id_producto=?');
                $q->bind_param('ssiddii', $codigo, $nombre, $categoria, $compra, $venta, $minimo, $id);
            } else {
                $q = $conexion->prepare('INSERT INTO productos(codigo,nombre,id_categoria,precio_compra,precio_venta,stock_minimo) VALUES(?,?,NULLIF(?,0),?,?,?)');
                $q->bind_param('ssiddi', $codigo, $nombre, $categoria, $compra, $venta, $minimo);
            }
            $q->execute();
            $nuevo = $id ?: $conexion->insert_id;
            $q->close();
            if (!$id) {
                $q = $conexion->prepare('INSERT INTO inventario(id_producto,id_sucursal,stock) VALUES(?,?,?)');
                $s = (int) ($_SESSION['id_sucursal'] ?? 1);
                $q->bind_param('iii', $nuevo, $s, $inicial);
                $q->execute();
                $q->close();
                if ($inicial > 0) {
                    $tipo = 'ENTRADA';
                    $motivo = 'Stock inicial';
                    $q = $conexion->prepare('INSERT INTO movimientos_inventario(id_producto,id_sucursal,tipo,cantidad,stock_anterior,stock_nuevo,motivo,id_usuario) VALUES(?,?,?,?,?,?,?,?)');
                    $uid = (int) $_SESSION['id_usuario'];
                    $cero = 0;
                    $q->bind_param('iisiiisi', $nuevo, $s, $tipo, $inicial, $cero, $inicial, $motivo, $uid);
                    $q->execute();
                    $q->close();
                }
            }
            $mensaje = 'Producto guardado correctamente.';
        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (Throwable $e) {
            $error = $e->getCode() === 1062 ? 'El código ya existe.' : 'No fue posible guardar el producto.';
            error_log('Productos: ' . $e->getMessage());
        }
    }
}
$sucursal = (int) ($_SESSION['id_sucursal'] ?? 1);
$busqueda = trim((string) ($_GET['q'] ?? ''));
$categorias = $conexion->query("SELECT id_categoria,nombre FROM categorias WHERE estado='Activo' ORDER BY nombre")->fetch_all(MYSQLI_ASSOC);
$q = $conexion->prepare("SELECT p.*,c.nombre categoria,COALESCE(i.stock,0) stock FROM productos p LEFT JOIN categorias c ON c.id_categoria=p.id_categoria LEFT JOIN inventario i ON i.id_producto=p.id_producto AND i.id_sucursal=? WHERE p.estado='Activo' AND (p.nombre LIKE CONCAT('%',?,'%') OR p.codigo LIKE CONCAT('%',?,'%') OR c.nombre LIKE CONCAT('%',?,'%')) ORDER BY p.id_producto DESC");
$q->bind_param('isss', $sucursal, $busqueda, $busqueda, $busqueda);
$q->execute();
$productos = $q->get_result()->fetch_all(MYSQLI_ASSOC);
$q->close();
$editar = null;
if (es_administrador() && isset($_GET['editar'])) {
    $idEditar = (int) $_GET['editar'];
    $q = $conexion->prepare("SELECT * FROM productos WHERE id_producto=? AND estado='Activo'");
    $q->bind_param('i', $idEditar);
    $q->execute();
    $editar = $q->get_result()->fetch_assoc() ?: null;
    $q->close();
}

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

</head>


<body>

    <div class="contenedor">


        <!-- =========================================
         MENÚ LATERAL
         ========================================= -->

        <?php render_sidebar("productos", $csrf); ?>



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
                <?php if ($mensaje): ?>
                    <p class="mensaje-exito"><?php echo escapar_html($mensaje); ?></p><?php endif; ?>
                <?php if ($error): ?>
                    <p class="mensaje-error"><?php echo escapar_html($error); ?></p><?php endif; ?>


                <!-- ENCABEZADO -->

                <div class="encabezado-productos">

                    <div>

                        <h2>Productos</h2>

                        <p>Gestiona los productos de la tienda</p>

                    </div>


                <?php if (es_administrador()): ?><button type="button" class="btn-nuevo" id="btnNuevoProducto">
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

                        <input type="text" id="buscarProducto" placeholder="Buscar producto...">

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
                            <?php foreach ($productos as $producto): ?>
                                <tr>
                                    <td><?= (int) $producto['id_producto'] ?></td>
                                    <td>
                                        <div class="imagen-producto">
                                            <div class="placeholder-imagen"><i class="bi bi-box-seam"></i></div>
                                        </div>
                                    </td>
                                    <td><strong><?= escapar_html($producto['nombre']) ?></strong></td>
                                    <td><?= escapar_html($producto['categoria'] ?? 'Sin categoría') ?></td>
                                    <td>$<?= number_format((float) $producto['precio_venta'], 2, ',', '.') ?></td>
                                    <td><?= (int) $producto['stock'] ?></td>
                                    <td><span
                                            class="estado <?= (int) $producto['stock'] === 0 ? 'sin-stock' : 'activo' ?>"><?= (int) $producto['stock'] === 0 ? 'Sin stock' : 'Activo' ?></span>
                                    </td>
                                    <td>
                                        <div class="acciones"><a class="editar-link"
                                                href="?editar=<?= (int) $producto['id_producto'] ?>"><i
                                                    class="bi bi-pencil"></i></a></div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$productos): ?>
                                <tr>
                                    <td colspan="8" class="sin-resultados">No hay productos registrados.</td>
                                </tr><?php endif; ?>
                        </tbody>

                    </table>

                </div>



                <!-- =========================================
                 PAGINACIÓN
                 ========================================= -->

                <div class="paginacion"><a href="?q=<?= rawurlencode($busqueda) ?>">Actualizar resultados</a></div>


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
                </button><?php endif; ?>

            </div>


            <!-- FORMULARIO -->

            <form id="formProducto" method="post" action="productos.php">
                <input type="hidden" name="csrf_token" value="<?php echo escapar_html($csrf); ?>">
                <input type="hidden" name="id_producto" value="<?php echo (int) ($editar['id_producto'] ?? 0); ?>">

                <div class="form-grid">


                    <!-- NOMBRE -->

                    <div class="campo campo-completo">

                        <label for="nombre">
                            Nombre del producto
                        </label>

                        <input type="text" id="nombre" name="nombre" placeholder="Ej: Coca Cola 600 ml" value="<?php echo escapar_html($editar['nombre'] ?? ''); ?>" required>

                    </div>


                    <!-- CATEGORÍA -->

                    <div class="campo">

                        <label for="categoria">
                            Categoría
                        </label>

                        <select id="categoria" name="id_categoria" required>

                            <option value="">Seleccionar categoría</option>
                            <?php foreach ($categorias as $categoria): ?>
                                <option value="<?= (int) $categoria['id_categoria'] ?>" <?= ((int)($editar['id_categoria'] ?? 0) === (int)$categoria['id_categoria']) ? 'selected' : '' ?>>
                                    <?= escapar_html($categoria['nombre']) ?></option>
                            <?php endforeach; ?>
                        </select>

                    </div>


                    <!-- CÓDIGO -->

                    <div class="campo">

                        <label for="codigo">
                            Código de barras
                        </label>

                        <input type="text" id="codigo" name="codigo" placeholder="Ej: 770123456789" value="<?php echo escapar_html($editar['codigo'] ?? ''); ?>">

                    </div>


                    <!-- PRECIO COMPRA -->

                    <div class="campo">

                        <label for="precioCompra">
                            Precio de compra
                        </label>

                        <div class="input-precio">

                            <span>$</span>

                            <input type="number" id="precioCompra" name="precio_compra" placeholder="0" min="0" value="<?php echo escapar_html((string)($editar['precio_compra'] ?? '0')); ?>">

                        </div>

                    </div>


                    <!-- PRECIO VENTA -->

                    <div class="campo">

                        <label for="precioVenta">
                            Precio de venta
                        </label>

                        <div class="input-precio">

                            <span>$</span>

                            <input type="number" id="precioVenta" name="precio_venta" placeholder="0" min="0" required value="<?php echo escapar_html((string)($editar['precio_venta'] ?? '')); ?>">

                        </div>

                    </div>


                    <!-- STOCK -->

                    <div class="campo">

                        <label for="stock">
                            Stock inicial
                        </label>

                        <input type="number" id="stock" name="stock_inicial" placeholder="0" min="0" required>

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

                            <input type="file" id="imagen" accept="image/png,image/jpeg,image/webp">

                        </div>

                    </div>


                </div>


                <!-- BOTONES -->

                <div class="modal-footer">

                    <button type="button" class="btn-cancelar" id="btnCancelar">
                        Cancelar
                    </button>

                    <button type="submit" class="btn-guardar">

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

        if (btnNuevoProducto) {
            btnNuevoProducto.addEventListener("click", function () {
                modalProducto.classList.add("mostrar");
            });
        }

        <?php if ($editar): ?>
        modalProducto.classList.add("mostrar");
        <?php endif; ?>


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


        // El formulario se envía al backend.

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
