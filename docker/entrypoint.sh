#!/bin/sh
set -e
# Railway asigna el puerto en $PORT.
sed -ri "s/^Listen .*/Listen ${PORT:-8080}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT:-8080}>/" /etc/apache2/sites-enabled/000-default.conf

# Crea tablas y catálogo si faltan (no detiene el arranque si falla).
php /var/www/html/database/instalar.php || true

exec "$@"
