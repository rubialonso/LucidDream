# Base de datos reconstruida de LucidDream

## Origen y alcance
Este esquema se **infiere del código de la rama main**, no de un volcado original de MySQL.

- `php/conexion.php`: nombre original de la base de datos: `lucid_dream`.
- `login.php` y `sign-up.php`: tabla `usuarios`, columnas `user` y `password`.
- `productos.php`: tabla `productos`, columnas `id`, `album`, `artista`, `precio`; necesita **15 registros** (el código usa `$albumes[0]` a `$albumes[14]`).
- `php/registrar_ventas.php`: tabla `ventas`, columnas `id_producto`, `cantidad`, `precio_unitario`.
- `ventas.php` muestra fecha/hora, producto, cantidad y precio; `fecha` se propone como columna adicional.
- Las claves primarias, tipos, índices y relación de ventas a productos son **decisiones de reconstrucción**, no hechos confirmados del esquema perdido.

## Instalar en MariaDB/MySQL
Desde la raíz del repositorio, con una instancia de MariaDB/MySQL disponible y un usuario autorizado:

```bash
mariadb -u root -p < database/lucid_dream.sql
```

En algunas instalaciones el administrador local utiliza `sudo mariadb`; también se puede importar el archivo mediante phpMyAdmin.

## Importante: catálogo y registros
Este script **solo crea tablas vacías**. No reconstruye usuarios, contraseñas, ventas ni los 15 discos perdidos. Antes de usar `productos.php`, inserta los productos reales con IDs 1–15, porque la página accede a las primeras 15 posiciones del arreglo sin comprobar que existan y asocia las imágenes fijas en ese orden.

Ejemplo de formato **sin datos inventados**:

```sql
INSERT INTO productos (id, album, artista, precio)
VALUES (1, 'TÍTULO_REAL', 'ARTISTA_REAL', 0.00);
```

Sustituye por información verdadera; el importe cero es solo un marcador de ejemplo, no un precio sugerido.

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


## Catálogo nuevo de 27 lanzamientos (noviembre de 2026)

La usuaria eligió 27 discos/lanzamientos; están preparados en `database/catalogo_27.sql` con nombre y artista. Las canciones publicadas como sencillos, y las pistas pertenecientes a EP, se identifican en el nombre del producto para conservar la elección original (por ejemplo, `ZONE (Closer)`).

**Si ya importaste el SQL inicial antes de incorporar la columna de imágenes**, en la raíz del proyecto ejecuta:

```bash
sudo mariadb < database/catalogo_27.sql
```

Esta migración crea `productos.imagen` como `VARCHAR(500)` (ruta relativa de archivo, no contenido binario), permite precios `NULL` y añade los 27 títulos sin crear duplicados por coincidencia exacta de título y artista. **Ejecutarla una vez por instalación**: el `ALTER TABLE ADD COLUMN` volverá a fallar si ya se ejecutó. Si creas una base NUEVA a partir del esquema actualizado, la columna ya existe; en ese caso omite el `ALTER TABLE` del archivo de catálogo antes de usarlo.

Los nuevos productos quedan con `precio = NULL` e `imagen = NULL`: no se inventan precios ni se asignan portadas incorrectas. `productos.php` ahora obtiene todas las filas dinámicamente, muestra una imagen genérica mientras no haya portada y no permite añadir al carrito los productos sin precio.

Para asociar una portada autorizada, copia el archivo dentro de `img/albums/` y actualiza su ruta, por ejemplo:

```sql
UPDATE productos SET imagen = 'img/albums/perfume.jpg' WHERE album = 'Perfume' AND artista = 'NCT DOJAEJUNG';
```

Solo se aceptan rutas simples dentro de `img/albums/` y extensiones `.jpg`, `.jpeg`, `.png`, `.webp` para las imágenes proporcionadas por la tienda. La página usa el SVG genérico cuando falta la ruta; no hace falta subir portadas de terceros al repositorio para importar el catálogo.

**Revisión pendiente antes de desplegar:** se ha cambiado la visualización del catálogo, pero NO se ha completado un proceso de cobro real, las cuentas aún usan contraseñas en claro ni se han hecho pruebas de integración en el servidor de la usuaria. No desplegar esto directamente a producción.
