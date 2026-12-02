#!/bin/sh
set -e

PORT="${PORT:-7860}"
if [ "$PORT" != "7860" ]; then
    sed -i "s/Listen 7860/Listen ${PORT}/g" /etc/apache2/ports.conf
    sed -i "s/<VirtualHost \*:7860>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
fi

if [ -n "$DATABASE_URL" ]; then
    echo "Checking PostgreSQL database..."
    TABLE_EXISTS=$(psql "$DATABASE_URL" -tAc "SELECT to_regclass('public.pelanggan');" 2>/dev/null || echo "")
    if [ "$TABLE_EXISTS" != "pelanggan" ]; then
        echo "Initializing database schema and seed data..."
        psql "$DATABASE_URL" -v ON_ERROR_STOP=1 -f /var/www/html/database/tabel.sql
        psql "$DATABASE_URL" -v ON_ERROR_STOP=1 -f /var/www/html/database/data.sql
        echo "Database initialized successfully."
    else
        echo "Database already initialized."
    fi
fi

exec apache2-foreground
