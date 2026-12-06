# Panel de administración

`admin.php` muestra (solo lectura) un resumen de ventas, usuarios, todos los pedidos y el top de álbumes más vendidos. Solo pueden entrar cuentas con `usuarios.rol = 'admin'`; el rol se consulta en la base de datos en cada petición.

## Instalación

Haz un respaldo y aplica la migración (el usuario `luciddream` de la app no tiene permiso `ALTER`, por eso se usa `sudo mariadb`):

```bash
sudo mariadb < database/migracion_admin.sql
```

En instalaciones nuevas no hace falta: `lucid_dream.sql` ya incluye la columna `rol`.

## Nombrar un administrador

```bash
sudo mariadb -e "UPDATE lucid_dream.usuarios SET rol = 'admin' WHERE user = 'tu_usuario';"
```

Después, en **Mi cuenta** aparecerá el botón **Panel de administración**. Para quitar el rol, usa `rol = 'cliente'`.

## Notas

- Sin la migración, nadie es administrador y `admin.php` responde 403; el resto del sitio funciona igual.
- La sección Ventas muestra hasta 200 pedidos (los más recientes) por filtro.
- La gráfica de ventas por día siempre muestra los últimos 14 días; los demás datos respetan el filtro de periodo.
