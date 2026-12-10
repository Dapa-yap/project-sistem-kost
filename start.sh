#!/bin/sh
set -e
PORT="${PORT:-8080}"

# Isi uploads/ (mis. volume yang masih kosong) dengan foto kamar bawaan tanpa menimpa file yang sudah ada
mkdir -p /var/www/html/uploads
cp -n /opt/uploads-seed/* /var/www/html/uploads/ 2>/dev/null || true
chown -R www-data:www-data /var/www/html/uploads

sed -ri "s/^Listen [0-9]+/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground