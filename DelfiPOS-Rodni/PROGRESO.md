# Estado del proyecto

## Completado

- Esquema MySQL para categorías, productos, inventario, movimientos y ventas.
- CRUD básico de productos, búsqueda y desactivación.
- Diseño original de `productos.php` restaurado desde Git, conservando el CSS existente.
- Placeholder visual para productos sin imágenes y eliminación de enlaces vacíos del menú.
- Alta de categorías.
- Entradas, salidas y ajustes con transacción y bloqueo.
- Venta con detalle, descuento atómico de stock y movimiento `VENTA`.
- Dashboard con tarjetas y alertas consultadas desde MySQL.
- Dashboard con gráfico de ventas de siete días, métodos de pago, productos más vendidos y movimientos reales.
- Categorías iniciales de prueba (`Bebidas`, `Panadería`, `Lácteos`, `Granos`, `Aseo`, `Snacks`) mediante `INSERT IGNORE`.
- Estilos compartidos para formularios, tablas, mensajes y vistas funcionales.
- Permisos básicos de administrador y logout POST con CSRF.

## Pendiente

- Carrito con múltiples productos por venta.
- CRUD de usuarios, clientes y proveedores.
- Paginación backend completa.
- Reportes y gráficos reales.
- Pruebas de integración contra MySQL y navegador.
- Unificación visual del menú de las páginas nuevas.
- La conexión MySQL aún requiere prueba con el servidor local activo.

## Errores conocidos

- No fue posible ejecutar operaciones MySQL en este entorno sin servidor/base configurados.
- Las eliminaciones preexistentes bajo `DelfiPOS-main/` no fueron modificadas.

## Próximo paso

- Ejecutar `php database/instalar.php`, probar flujos reales y completar los módulos restantes.

## Archivos modificados

- `database/schema.sql`, `Configuracion/permisos.php`, `productos.php`, `categorias.php`, `inventario.php`, `ventas.php`, `dashboard.php`, `logout.php`
