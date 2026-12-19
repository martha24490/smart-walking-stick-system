#!/bin/sh
set -e

# Render provides PORT (usually 10000). Apache defaults to 80 locally.
: "${PORT:=80}"
sed -i "s|^Listen .*|Listen ${PORT}|" /etc/apache2/ports.conf
sed -i "s|:80>|:${PORT}>|" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
