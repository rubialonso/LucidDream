# Base de datos de LucidDream

## Instalación

Desde la raíz del repositorio:

```bash
sudo mariadb < database/lucid_dream.sql
sudo mariadb < database/catalogo_27.sql
```

- `lucid_dream.sql` crea la base `lucid_dream` y las tablas vacías (`usuarios`,
  `productos`, `pedidos`, `pedido_detalles`). Usa `CREATE TABLE IF NOT EXISTS`,
  así que no sobrescribe tablas existentes.
- `catalogo_27.sql` inserta o actualiza los 27 álbumes por ID. Los precios son
  **ficticios, de demostración, en MXN**. Las portadas deben existir en
  `img/albums/` con el mismo nombre que en el SQL.

También se pueden importar ambos archivos desde phpMyAdmin.

## Configuración

```bash
cp php/config.local.example.php php/config.local.php
cp php/config.mail.local.example.php php/config.mail.local.php
composer install
```

- `config.local.php`: credenciales de MariaDB. Usar un usuario dedicado, no `root`.
- `config.mail.local.php`: datos SMTP para el correo de confirmación (por ejemplo,
  Mailtrap Sandbox para pruebas).
- `composer install` descarga PHPMailer en `vendor/`.

Los archivos `*.local.php` y `vendor/` están fuera de Git, y `php/.htaccess`
bloquea el acceso HTTP directo a `php/`.

## Administrador

`admin.php` solo admite cuentas con `rol = 'admin'`:

```bash
sudo mariadb -e "UPDATE lucid_dream.usuarios SET rol = 'admin' WHERE user = 'tu_usuario';"
```

Para quitar el rol, usar `rol = 'cliente'`.

## Pedidos simulados

Los pedidos **no cobran dinero ni generan envíos reales**. Al confirmar el carrito:

1. Se requiere sesión iniciada, correo asociado a la cuenta y token CSRF.
2. El navegador envía solo IDs y cantidades; PHP recalcula los precios desde MariaDB.
3. El pedido se guarda en `pedidos` y `pedido_detalles` dentro de una transacción.
4. Se intenta enviar el correo con PHPMailer; el resultado queda en
   `pedidos.estado_correo` (`pendiente`, `enviado` o `fallido`).

Límites: 20 álbumes distintos, 25 unidades por álbum y 100 unidades por pedido.

## Seguridad

- Contraseñas con `password_hash()` / `password_verify()` y consultas preparadas.
- Páginas privadas protegidas por sesión (`php/sesion.php`).
- El correo de la cuenta no se verifica; no usarlo para recuperar contraseñas.
