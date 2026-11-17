# Confirmación de pedidos simulados por correo

Esta funcionalidad **NO cobra dinero ni procesa envíos reales**. Al confirmar el carrito:
1. El usuario debe tener una sesión iniciada y un correo asociado a su cuenta.
2. El navegador envía únicamente IDs y cantidades, junto con un token CSRF y una clave única.
3. PHP recupera los precios desde MariaDB, valida cantidades y registra **pedidos** y **pedido_detalles** en una transacción.
4. PHP intenta enviar un correo con PHPMailer por SMTP; el resultado queda en `pedidos.estado_correo`.

## Instalación en la rama de pedidos

Desde la carpeta principal del repositorio:

```bash
git fetch origin
git switch feature/pedidos-email
```

**Antes de tocar la base de datos, haz un respaldo.** Si ya tienes el catálogo y la columna `usuarios.email`, aplica la migración de pedidos:

```bash
sudo mariadb < database/migracion_pedidos_simulados.sql
```

La migración usa `CREATE TABLE IF NOT EXISTS`, de modo que puedes ejecutarla más de una vez sin borrar pedidos existentes.

Si empiezas de cero, instala `database/lucid_dream.sql` y `database/catalogo_27.sql`. No ejecutes `migracion_email_usuarios.sql` después de una instalación nueva porque el esquema ya incluye esa columna.

## Instalar PHPMailer

Usamos el paquete `phpmailer/phpmailer` mediante Composer. Verifica que esté instalado:

```bash
composer --version
```

Después, en la raíz del repositorio:

```bash
composer install
```

Esto genera `vendor/autoload.php`. La carpeta `vendor/` se ignora en Git.

## Configurar SMTP sin publicar contraseñas

Crea tu configuración privada:

```bash
cp php/config.mail.local.example.php php/config.mail.local.php
```

Edita `php/config.mail.local.php` y coloca los datos reales de tu proveedor SMTP. **No publiques ni compartas esa contraseña.** El archivo privado está ignorado por Git y Apache bloquea el acceso HTTP directo mediante `php/.htaccess`.

### Para probar sin enviar correos reales: Mailtrap Sandbox

Utiliza el host, usuario, contraseña y puerto que Mailtrap te muestre en su sección SMTP Sandbox. Los mensajes se verán en **la bandeja de pruebas de Mailtrap**, **no** en la bandeja real del destinatario.

### Para recibirlo en una bandeja real: SMTP autorizado

Puedes usar un proveedor de correo con SMTP o Gmail con contraseña de aplicación (si está disponible para la cuenta y tiene verificación en dos pasos). El campo `from_email` debe estar autorizado por el proveedor SMTP. La conexión predeterminada es STARTTLS en puerto 587; para SMTPS en puerto 465 cambia `encryption` a `ssl`.

## Diagnosticar SMTP antes de repetir un pedido

Si el pedido se guarda pero el correo aparece como `fallido`, verifica la conexión sin generar otro pedido ni mostrar contraseñas:

```bash
git pull origin feature/pedidos-email
php php/diagnosticar_smtp.php
```

El diagnóstico indica por separado si fallan la configuración, la conexión TCP, STARTTLS o las credenciales SMTP. Si se conectó correctamente, mostrará `[OK] Autenticación SMTP`.

Con **Mailtrap Sandbox**, puedes probar `sandbox.smtp.mailtrap.io` y el puerto **2525** con cifrado `tls` (STARTTLS). Copia el usuario y contraseña **SMTP de la bandeja Sandbox**; no utilices la contraseña de tu cuenta de Mailtrap.

La prueba no envía un correo. Tras corregir cualquier error, registra **un nuevo pedido simulado** para verificar el envío. Los pedidos anteriores se mantienen guardados, pero no se reenvían automáticamente.

## Probar el flujo

1. Inicia Apache y MariaDB.
2. En `Mi cuenta`, inicia sesión y añade un correo válido.
3. En `Productos`, agrega uno o más álbumes y modifica sus cantidades.
4. Presiona **Confirmar pedido simulado**.
5. La página debe mostrar el número de pedido, total calculado por MariaDB y estado del correo.
6. Verifica registros:

```bash
sudo mariadb -e "SELECT id, usuario_id, email, total, estado_correo, fecha FROM lucid_dream.pedidos ORDER BY id DESC LIMIT 10;"
```

```bash
sudo mariadb -e "SELECT pedido_id, album, cantidad, precio_unitario, subtotal FROM lucid_dream.pedido_detalles ORDER BY id DESC LIMIT 20;"
```

Si **todavía no** configuras Composer o SMTP, el pedido igualmente se guarda, con correo **pendiente**. Un error SMTP después de configurarlo se indica como **fallido**, pero el pedido sigue guardado. Cuando un proveedor acepta el envío, aparece **enviado** (esto no garantiza la entrega final en la bandeja).

Un reintento con la misma clave evita crear un pedido duplicado. El sistema **no reenvía automáticamente** los correos pendientes o fallidos: para probar una configuración corregida, realiza un pedido nuevo.

## Seguridad y alcance

- No se aceptan importes enviados por JavaScript; PHP recalcula desde MariaDB.
- Se requiere sesión y token CSRF. Máximo 20 álbumes distintos, 25 unidades por álbum y 100 unidades por pedido.
- El correo debe estar asociado al usuario que inició sesión; no se puede elegir libremente un destinatario durante el pago.
- Las credenciales SMTP no deben subirse al repositorio. No actives el envío con usuarios externos sin verificar primero el correo electrónico.
- `php/registrar_ventas.php` (endpoint anterior sin autenticación) está deshabilitado. `ventas.php` sigue mostrando un historial legado desde `localStorage`; los nuevos pedidos se almacenan en las tablas `pedidos` y `pedido_detalles`.
- No se implementan pasarela de pago, inventario, envío físico ni reintentos automáticos de correo.

## Diagnóstico

```bash
php -l php/registrar_pedido.php
php -l php/enviar_correo_pedido.php
node --check js/carrito.js
```

Si no llega un mensaje, comprueba `estado_correo`, `vendor/autoload.php`, los datos SMTP y el registro de errores de PHP/Apache. Nunca imprimas contraseñas en logs ni envíes capturas de configuraciones privadas.
