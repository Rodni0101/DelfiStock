# DelfiPOS

Aplicación PHP para la gestión de una tienda. Requiere PHP 8.1 o superior, MySQL/MariaDB y las extensiones `mysqli`, `session`, `curl` y `openssl` habilitadas.

## Funcionalidades incluidas

- Inicio de sesión con correo y contraseña hasheada con `password_hash()`.
- Registro local de usuarios: los nuevos registros reciben el rol `Operador` y la sucursal `Principal`.
- Almacenamiento MySQL para producción y almacenamiento local en archivo para desarrollar o probar sin un servicio MySQL activo.
- Inicio y registro mediante Google OAuth 2.0; una cuenta de Google nueva también se crea como `Operador`.
- Sesiones seguras, regeneración de identificador tras iniciar sesión, protección CSRF y escape de salidas HTML.
- Cierre de sesión, protección de las páginas privadas y páginas de configuración no accesibles públicamente.
- Exportación CSV del resumen del dashboard y de los productos visibles.
- Interfaz responsiva, minimalista y consistente para login, registro, dashboard y catálogo.

## Configuración para producción

1. Cree una base de datos y un usuario dedicado con los permisos mínimos necesarios sobre esa base.
2. Copie [`.env.example`](.env.example) a `.env` y ajuste las variables de su entorno. La aplicación carga `.env` en desarrollo, pero las variables definidas por el servidor tienen prioridad en producción.
   - Para probar ahora mismo sin MySQL, use `APP_STORAGE=file`. Los usuarios se guardarán localmente en `storage/usuarios.json`, que está excluido de Git y bloqueado para acceso web.
   - Para producción, use `APP_STORAGE=mysql`, complete `DB_*` y continúe con el paso siguiente.
3. Ejecute `php database/instalar.php` para crear la base definida por `DB_NAME` e importar [`database/schema.sql`](database/schema.sql). El script crea la tabla `usuarios`, los roles y la sucursal principal.
4. Cree el primer administrador sin guardar contraseñas en SQL: `ADMIN_EMAIL=admin@tu-dominio.com ADMIN_PASSWORD='una-clave-de-12-caracteres' php database/crear_admin.php`.
5. Para habilitar Google, cree un cliente OAuth de tipo **Aplicación web** en Google Cloud Console y registre exactamente la URL de `GOOGLE_REDIRECT_URI` (por ejemplo, `https://tu-dominio.com/google_callback.php`). Configure `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET` y `GOOGLE_REDIRECT_URI`; se requiere la extensión PHP `curl`.
6. Publique esta carpeta como document root mediante HTTPS. En Nginx, bloquee el acceso HTTP directo a `Configuracion/` y `database/`; Apache ya cuenta con reglas locales para ello.
7. Compruebe que `display_errors=Off`, `log_errors=On`, las cookies de sesión están habilitadas y que el servidor puede escribir en su directorio de sesiones.

## Verificación previa

Ejecute desde esta carpeta:

```bash
for f in *.php Configuracion/*.php; do php -l "$f"; done
```

Después de desplegar, valide registro local, inicio de sesión, acceso sin sesión a `dashboard.php` y `productos.php`, cierre de sesión, exportación CSV, conexión a MySQL y el retorno de Google OAuth.

## Rutas principales

| Ruta | Propósito |
| --- | --- |
| `index.php` | Inicio de sesión local y acceso con Google. |
| `registro.php` | Registro local y acceso con Google. |
| `login.php` / `registrar.php` | Procesan los formularios; solo aceptan solicitudes POST con CSRF válido. |
| `google_login.php` / `google_callback.php` | Flujo OAuth de Google. |
| `logout.php` | Cierra la sesión actual. |
| `database/schema.sql` | Crea la estructura requerida de MySQL. |
| `database/instalar.php` | Crea la base e importa el esquema desde CLI. |
| `Configuracion/usuarios.php` | Capa de usuarios que elige MySQL o archivo local mediante `APP_STORAGE`. |
| `database/crear_admin.php` | Crea o actualiza el primer administrador desde CLI. |

## Alcance actual

El dashboard y el catálogo contienen datos de demostración; el formulario de productos todavía no persiste datos. Las secciones de ventas, pedidos, clientes e inventario son enlaces de interfaz pendientes de implementar. Ajuste el rol manualmente si un usuario requiere privilegios de administrador.
