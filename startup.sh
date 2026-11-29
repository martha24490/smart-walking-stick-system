#!/bin/sh
set -e

# Wait for Render's private MySQL service, then create/seed tables if needed.
if [ -n "$DB_HOST" ]; then
    DB_PORT="${DB_PORT:-3306}"
    export MYSQL_PWD="${DB_PASS:-}"

    echo "Waiting for MySQL at $DB_HOST:$DB_PORT..."
    attempts=0
    until mysqladmin ping -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" --silent; do
        attempts=$((attempts + 1))
        if [ "$attempts" -ge 30 ]; then
            echo "MySQL did not become ready in time." >&2
            exit 1
        fi
        sleep 2
    done

    echo "Creating tables and demo data (safe to re-run)..."
    mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" "$DB_NAME" < /var/www/html/init.sql
    unset MYSQL_PWD
fi

# Render provides PORT (usually 10000). Apache defaults to 80 locally.
: "${PORT:=80}"
sed -i "s|^Listen .*|Listen ${PORT}|" /etc/apache2/ports.conf
sed -i "s|:80>|:${PORT}>|" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
