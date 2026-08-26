-- DelfiPOS: esquema mínimo para autenticación y Google OAuth.
-- Importe este archivo con un usuario que pueda crear tablas en DB_NAME.

CREATE TABLE IF NOT EXISTS sucursales (
    id_sucursal INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS roles (
    id_rol TINYINT UNSIGNED PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (id_rol, nombre) VALUES
    (1, 'Administrador'),
    (2, 'Operador'),
    (3, 'Repartidor')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre);

INSERT INTO sucursales (id_sucursal, nombre, estado)
VALUES (1, 'Principal', 'Activo')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), estado = VALUES(estado);

CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL DEFAULT '',
    correo VARCHAR(190) NOT NULL,
    contraseña VARCHAR(255) NULL,
    google_sub VARCHAR(255) NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    id_rol TINYINT UNSIGNED NOT NULL DEFAULT 2,
    id_sucursal INT UNSIGNED NOT NULL DEFAULT 1,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY usuarios_correo_unico (correo),
    UNIQUE KEY usuarios_google_sub_unico (google_sub),
    KEY usuarios_sucursal_indice (id_sucursal),
    CONSTRAINT usuarios_rol_fk FOREIGN KEY (id_rol) REFERENCES roles (id_rol),
    CONSTRAINT usuarios_sucursal_fk FOREIGN KEY (id_sucursal) REFERENCES sucursales (id_sucursal)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
