-- Ejecutar una vez en MySQL. La aplicación usa esta base por defecto.
CREATE DATABASE IF NOT EXISTS DelfiStock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE DelfiStock;

CREATE TABLE IF NOT EXISTS categorias (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS productos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT UNSIGNED NULL,
    nombre VARCHAR(180) NOT NULL,
    descripcion TEXT NULL,
    marca VARCHAR(120) NULL,
    sku VARCHAR(80) NOT NULL,
    precio DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    imagen VARCHAR(255) NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_productos_sku (sku),
    KEY idx_productos_categoria (categoria_id),
    KEY idx_productos_stock (stock),
    CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(30) NOT NULL DEFAULT 'cliente',
    estado ENUM('activo','bloqueado') NOT NULL DEFAULT 'activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_usuarios_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS direcciones (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    alias VARCHAR(80) NOT NULL DEFAULT 'Principal',
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    es_principal TINYINT(1) NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_direcciones_usuario (usuario_id),
    CONSTRAINT fk_direcciones_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedidos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    numero VARCHAR(24) NOT NULL,
    usuario_id INT UNSIGNED NOT NULL,
    estado ENUM('pendiente','confirmado','preparando','enviado','entregado','cancelado') NOT NULL DEFAULT 'pendiente',
    metodo_pago ENUM('contra_entrega','transferencia') NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    envio DECIMAL(12,2) NOT NULL DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_pedidos_numero (numero),
    KEY idx_pedidos_usuario_estado (usuario_id,estado),
    KEY idx_pedidos_estado_fecha (estado,creado_en),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pedido_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    pedido_id BIGINT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    nombre_producto VARCHAR(180) NOT NULL,
    sku VARCHAR(80) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_pedido_items_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    CONSTRAINT fk_pedido_items_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS movimientos_inventario (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    producto_id INT UNSIGNED NOT NULL,
    usuario_id INT UNSIGNED NULL,
    tipo ENUM('entrada','salida','ajuste','devolucion','venta','compra') NOT NULL,
    cantidad INT NOT NULL,
    motivo VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_movimientos_producto_fecha (producto_id,creado_en),
    CONSTRAINT fk_movimientos_producto FOREIGN KEY (producto_id) REFERENCES productos(id),
    CONSTRAINT fk_movimientos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS ventas (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    metodo_pago ENUM('efectivo','tarjeta','transferencia','otro') NOT NULL DEFAULT 'efectivo',
    estado ENUM('completada','anulada') NOT NULL DEFAULT 'completada',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_ventas_fecha (creado_en),
    CONSTRAINT fk_ventas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS venta_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    venta_id BIGINT UNSIGNED NOT NULL,
    producto_id INT UNSIGNED NOT NULL,
    nombre_producto VARCHAR(180) NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    cantidad INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_venta_items_venta FOREIGN KEY (venta_id) REFERENCES ventas(id) ON DELETE CASCADE,
    CONSTRAINT fk_venta_items_producto FOREIGN KEY (producto_id) REFERENCES productos(id)
) ENGINE=InnoDB;

INSERT INTO categorias (nombre) VALUES ('Tecnología'), ('Accesorios'), ('Hogar'), ('Moda')
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);

INSERT INTO productos (categoria_id,nombre,descripcion,marca,sku,precio,stock,imagen)
SELECT c.id, v.nombre, v.descripcion, v.marca, v.sku, v.precio, v.stock, v.imagen
FROM categorias c JOIN (SELECT 'Tecnología' categoria,'Teclado mecánico Delfines' nombre,'Respuesta rápida, iluminación RGB y diseño cómodo para trabajar o jugar.' descripcion,'Delfines' marca,'DLF-TEC-001' sku,159900 precio,12 stock,'⌨️' imagen UNION ALL
SELECT 'Tecnología','Audífonos Wave Pro','Sonido envolvente, micrófono integrado y hasta 30 horas de batería.','Wave','DLF-AUD-002',89900,8,'🎧' UNION ALL
SELECT 'Accesorios','Mochila urbana azul','Compartimento acolchado para portátil y materiales resistentes al uso diario.','Delfines','DLF-MOC-003',124900,5,'🎒' UNION ALL
SELECT 'Hogar','Botella térmica océano','Conserva tus bebidas frías o calientes durante todo el día.','Delfines','DLF-BOT-004',69900,0,'🧴' UNION ALL
SELECT 'Hogar','Lámpara de escritorio','Luz cálida regulable para crear un espacio de trabajo agradable.','Lumen','DLF-LAM-005',109900,16,'💡' UNION ALL
SELECT 'Moda','Camiseta ola clásica','Camiseta de algodón suave con estampado inspirado en el mar.','Delfines','DLF-CAM-006',59900,21,'👕') v ON v.categoria=c.nombre
ON DUPLICATE KEY UPDATE nombre=VALUES(nombre);
