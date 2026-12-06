# Base de datos reconstruida de LucidDream

> **Actualización:** para los pedidos simulados con correo SMTP, sigue [PEDIDOS_SIMULADOS.md](PEDIDOS_SIMULADOS.md). Las secciones de abajo describen la recuperación histórica del proyecto; parte del estado antiguo del carrito y la autenticación ya cambió con las ramas de sesiones y pedidos.

## Origen y alcance
Este esquema se **infiere del código de la rama main**, no de un volcado original de MySQL.

- `php/conexion.php`: nombre original de la base de datos: `lucid_dream`.
- `login.php` y `sign-up.php`: tabla `usuarios`, columnas `user` y `password`.
- `productos.php`: catálogo dinámico de productos con `id`, `album`, `artista`, `precio` e `imagen`.
- `php/registrar_ventas.php`: tabla `ventas`, columnas `id_producto`, `cantidad`, `precio_unitario`.
- `ventas.php` muestra fecha/hora, producto, cantidad y precio; `fecha` se propone como columna adicional.
- Las claves primarias, tipos, índices y relación de ventas a productos son **decisiones de reconstrucción**, no hechos confirmados del esquema perdido.

## Instalar en MariaDB/MySQL
Desde la raíz del repositorio, con una instancia de MariaDB/MySQL disponible y un usuario autorizado:

```bash
mariadb -u root -p < database/lucid_dream.sql
```

En algunas instalaciones el administrador local utiliza `sudo mariadb`; también se puede importar el archivo mediante phpMyAdmin.

## Catálogo definitivo y registros
El esquema `lucid_dream.sql` crea las tablas vacías. `catalogo_27.sql` inserta o actualiza los 27 álbumes por ID con las rutas JPEG elegidas y sustituye TABBER/CHANGMO por BamBam/ENHYPEN. El catálogo incluye precios **ficticios de demostración en MXN** para los 27 álbumes. Al importar, también actualiza los precios existentes por ID; no son cotizaciones reales ni precios verificados.

El catálogo es dinámico y ya no está limitado a 15 productos. Las portadas deben existir como archivos locales en `img/albums/`, con nombres exactamente iguales a los del SQL.

**No volver a ejecutar el antiguo ALTER TABLE**: el esquema actualizado ya contiene la columna `imagen`. Respaldar antes de aplicar sobre una base con información importante, especialmente si sus IDs 1–27 corresponden a otros registros.

Instalación nueva:

```bash
sudo mariadb < database/lucid_dream.sql
sudo mariadb < database/catalogo_27.sql
```

Instalación existente ya migrada:

```bash
sudo mariadb < database/catalogo_27.sql
```

Estos archivos no recrean usuarios ni ventas perdidas ni incluyen imágenes binarias.

## Seguridad: no publicar tal como está
1. `sign-up.php` guarda contraseñas en texto plano y `login.php` las compara directamente. Migrar a `password_hash()` y `password_verify()`, consultas preparadas y sesiones antes de habilitar cuentas en producción. El tamaño VARCHAR(255) deja espacio para los hashes, pero **no corrige por sí solo** la lógica de PHP.
2. `ventas.php` no exige autenticación y el inicio de sesión no crea una sesión para proteger rutas.
3. `js/carrito.js` guarda compras en `localStorage`, no en MySQL. `php/registrar_ventas.php` intenta insertar en MySQL, pero la interfaz no llama a ese endpoint; además utiliza `include 'php/conexion.php'` desde la carpeta `php/`, una ruta que debe corregirse a `__DIR__ . '/conexion.php'`. Los precios y cantidades deben validarse del lado del servidor; nunca confiar en importes enviados por el navegador.
4. `php/conexion.php` emplea `root`. Crear un usuario dedicado con los permisos mínimos y configurar las credenciales fuera del repositorio; rotar cualquier credencial que hubiera quedado expuesta.
5. Actualizar PHP y revisar la versión **efectiva del servidor web** antes de desplegar. No se ha confirmado la causa por la que el hosting deshabilitó el sitio.

## Qué falta para una recuperación funcional
- Conseguir los títulos/artistas/precios reales (o volver a capturarlos) y cargar los 15 registros.
- Probar en una instalación local de PHP/MariaDB.
- Integrar registro de ventas real y autenticación segura.
- Hacer copia de seguridad previa a cualquier importación en una base ya existente.

El archivo usa `CREATE TABLE IF NOT EXISTS` para no sobrescribir tablas existentes, pero siempre conviene respaldar la base antes de importarlo.



## Correos electrónicos en cuentas

Para instalaciones nuevas, `database/lucid_dream.sql` ya define `usuarios.email` como una columna opcional con índice único.

Para instalaciones existentes, **haz una copia de seguridad** antes de ejecutar una sola vez la migración:

```bash
mariadb -u root -p < database/migracion_email_usuarios.sql
```

También puedes importar ese SQL desde phpMyAdmin. No ejecutes la migración por segunda vez cuando ya exista la columna email.

- El registro de usuarios nuevos solicita username, correo y contraseña; comprueba formato y duplicados, y cifra la contraseña con `password_hash`.
- Los usuarios anteriores siguen existiendo: su email permanece `NULL` hasta que lo completen desde **Mi cuenta**.
- La actualización de email requiere sesión activa, formulario POST y token CSRF.
- **No hay verificación de la propiedad del correo** todavía. No emplear esta dirección como prueba de identidad ni para recuperación de contraseñas hasta implementar verificación.
- **Aún no se envían mensajes de compra.** El siguiente paso es integrar compras simuladas, SMTP y una plantilla clara que indique que no hubo cobros reales.
