# Desplegar LucidDream en Railway

El repositorio ya trae lo necesario: `Dockerfile`, `railway.json` y `docker/`.
Al arrancar, el contenedor crea las tablas y carga el catálogo de 27 álbumes si la base está vacía (`database/instalar.php`).

## 1. Sube los cambios a GitHub

Railway despliega desde el repositorio, así que todos los archivos (incluidos `admin.php`, `composer.lock`, etc.) deben estar en la rama que despliegues.
Los archivos `php/config.local.php` y `php/config.mail.local.php` **no** se suben: en Railway la configuración va en variables.

## 2. Crea el proyecto

1. En [railway.com](https://railway.com) → **New Project** → **Deploy from GitHub repo** → elige `LucidDream`.
2. En el mismo proyecto: **+ Create** → **Database** → **MySQL**.

## 3. Variables del servicio web

En el servicio de LucidDream → **Variables**, agrega (las `${{ }}` son referencias que Railway resuelve solo):

| Variable | Valor |
|---|---|
| `MYSQLHOST` | `${{MySQL.MYSQLHOST}}` |
| `MYSQLPORT` | `${{MySQL.MYSQLPORT}}` |
| `MYSQLUSER` | `${{MySQL.MYSQLUSER}}` |
| `MYSQLPASSWORD` | `${{MySQL.MYSQLPASSWORD}}` |
| `MYSQLDATABASE` | `${{MySQL.MYSQLDATABASE}}` |
| `ADMIN_EMAIL` | correo de la cuenta que será administradora |

Correo de pedidos (opcional; sin estas variables los pedidos quedan con correo "pendiente"):

| Variable | Ejemplo |
|---|---|
| `SMTP_HOST` | `sandbox.smtp.mailtrap.io` |
| `SMTP_PORT` | `587` |
| `SMTP_ENCRYPTION` | `tls` (o `ssl` con el puerto 465) |
| `SMTP_USERNAME` | tu usuario SMTP |
| `SMTP_PASSWORD` | tu contraseña SMTP |
| `SMTP_FROM_EMAIL` | remitente autorizado |
| `SMTP_FROM_NAME` | `LucidDream` |

## 4. Dominio

Servicio web → **Settings** → **Networking** → **Generate Domain**. La app escucha en el puerto que Railway asigna (`$PORT`).

## 5. Administrador

La base de Railway empieza vacía (sin las cuentas de tu equipo local):

1. Entra al sitio publicado y **regístrate** con el correo que pusiste en `ADMIN_EMAIL`.
2. En Railway, **Restart** (o redeploy) el servicio web. Al arrancar se asigna `rol = 'admin'` a esa cuenta.
3. Inicia sesión: en **Mi cuenta** aparece **Panel de administración**.

## Notas

- Las rutas internas (`database/`, `vendor/`, `docker/`, `.sql`, `.md`, archivos `.local.php`) responden 403.
- Detrás del proxy HTTPS de Railway la cookie de sesión se marca como `Secure`.
- En local nada cambia: si existen `php/config.local.php` y `php/config.mail.local.php`, se usan esos archivos.
