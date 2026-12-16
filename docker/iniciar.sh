#!/bin/sh
# Arranque del contenedor:
# 1) Apache escucha en el puerto que asigne la plataforma (variable PORT)
# 2) Se crean las tablas si no existen (no borra datos)
# 3) Se inicia Apache
set -e

PUERTO="${PORT:-80}"
sed -i "s/^Listen 80$/Listen ${PUERTO}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PUERTO}>/" /etc/apache2/sites-available/000-default.conf

php /var/www/html/database/instalar.php || echo "Aviso: no se pudo preparar la base de datos. Revisa las variables DB_*."

exec apache2-foreground
