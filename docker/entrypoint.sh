#!/usr/bin/env bash
set -euo pipefail

echo "[velorah-bitrix] Waiting for MariaDB (${DB_HOST:-db}:3306)..."
for i in $(seq 1 60); do
    if php -r 'try { new PDO("mysql:host=".(getenv("DB_HOST")?:"db").";dbname=".(getenv("DB_NAME")?:"bitrix"), getenv("DB_USER")?:"bitrix", getenv("DB_PASS")?:"bitrix_pass"); exit(0); } catch (Throwable $e) { exit(1); }' >/dev/null 2>&1; then
        echo "[velorah-bitrix] MariaDB is ready."
        break
    fi
    sleep 1
done

# 1. Extract 1C-Bitrix Standard core into /var/www/html on first boot
if [ ! -d /var/www/html/bitrix/modules/main ]; then
    echo "[velorah-bitrix] Extracting 1C-Bitrix Standard core..."
    tar -xzf /usr/src/bitrix/standard_encode.tar.gz -C /var/www/html/
    chown www-data:www-data /var/www/html /var/www/html/*.php /var/www/html/.htaccess 2>/dev/null || true
    chown -R www-data:www-data /var/www/html/bitrix /var/www/html/upload 2>/dev/null || true
    echo "[velorah-bitrix] Extraction complete."
fi

# 2. Sync public section files if Bitrix core is already installed
if [ -f /var/www/html/bitrix/.settings.php ] && [ -d /var/www/public-src ]; then
    echo "[velorah-bitrix] Syncing VELORAH public entrypoints..."
    cp -r /var/www/public-src/. /var/www/html/
    cp /usr/src/bitrix-htaccess /var/www/html/.htaccess
fi

mkdir -p /var/www/html/upload /var/www/html/bitrix/cache /var/www/html/bitrix/managed_cache /var/www/html/bitrix/stack_cache
chown -R www-data:www-data /var/www/html/upload /var/www/html/bitrix/cache /var/www/html/bitrix/managed_cache /var/www/html/bitrix/stack_cache 2>/dev/null || true

echo "[velorah-bitrix] Starting Apache..."
exec "$@"
