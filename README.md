# Lucid Dream

Tienda en línea de álbumes musicales hecha con PHP y MariaDB. Es un proyecto de demostración: los pedidos son **simulados**, no se cobra dinero ni se envían productos. Al confirmar un pedido, el cliente recibe un correo de confirmación.

## Funciones

- **Catálogo** de 27 álbumes con portada, artista y precio (precios ficticios en MXN).
- **Carrito de compras**: agregar álbumes, cambiar cantidades y confirmar el pedido.
- **Cuentas de usuario**: registro, inicio y cierre de sesión, y cambio de correo.
- **Mis pedidos**: historial de pedidos de cada cliente.
- **Correo de confirmación** de cada pedido, enviado con PHPMailer.
- **Panel de administración** con resumen de ventas, usuarios, pedidos y álbumes más vendidos.

## Tecnologías

| Parte | Tecnología |
|---|---|
| Servidor | PHP 8.1 o superior (extensiones `mysqli` y `json`) |
| Base de datos | MariaDB / MySQL |
| Correo | PHPMailer 7 (se instala con Composer) |
| Interfaz | HTML, CSS y JavaScript sin frameworks |

## Estructura

```
LucidDream/
├── index.php, productos.php, acercade.php   # Páginas públicas
├── login.php, sign-up.php, logout.php       # Cuentas
├── mis-pedidos.php, actualizar-email.php    # Área del cliente
├── admin.php                                # Panel de administración
├── includes/   # Partes compartidas: menú, banner, footer, tarjeta de pedido
├── php/        # Lógica del servidor: conexión, sesión, pedidos, correo
├── js/         # Carrito, slider y menú
├── css/        # Hojas de estilo
├── img/, fonts/
└── database/   # Esquema SQL y catálogo
```

## Instalación

Necesitas PHP 8.1+, MariaDB, Composer y un servidor web (Apache o XAMPP).

**1. Clonar el repositorio** dentro de la carpeta del servidor web:

```bash
git clone https://github.com/rubialonso/LucidDream.git
cd LucidDream
```

**2. Crear la base de datos y cargar el catálogo:**

```bash
sudo mariadb < database/lucid_dream.sql
sudo mariadb < database/catalogo_27.sql
```

También puedes importar los dos archivos desde phpMyAdmin.

**3. Configurar las credenciales:**

```bash
cp php/config.local.example.php php/config.local.php
cp php/config.mail.local.example.php php/config.mail.local.php
```

- En `php/config.local.php` escribe el usuario y la contraseña de MariaDB.
- En `php/config.mail.local.php` escribe los datos SMTP. Para pruebas puedes usar [Mailtrap](https://mailtrap.io).

Estos archivos están en `.gitignore`: no se suben a GitHub.

**4. Instalar las dependencias:**

```bash
composer install
```

**5. Abrir el sitio** en `http://localhost/LucidDream/`.

## Cuenta de administrador

Registra una cuenta desde el sitio y dale el rol de administrador:

```bash
sudo mariadb -e "UPDATE lucid_dream.usuarios SET rol = 'admin' WHERE user = 'tu_usuario';"
```

Después, en "Mi cuenta" aparece el enlace al panel.

## Cómo funciona un pedido

1. El cliente agrega álbumes al carrito y pulsa "Confirmar pedido".
2. El servidor revisa que haya sesión iniciada y toma los precios de la base de datos.
3. Guarda el pedido en las tablas `pedidos` y `pedido_detalles`.
4. Envía el correo de confirmación y anota si se envió.
5. La página vacía el carrito y muestra el pedido confirmado.

Más detalles de la base de datos en [`database/README.md`](database/README.md).

## Seguridad

- Contraseñas guardadas con `password_hash()`.
- Consultas a la base de datos con sentencias preparadas.
- Protección CSRF en pedidos y cierre de sesión.
- Credenciales fuera del código y del repositorio.
