#!/bin/sh
set -e

# Railway/Render/Koyeb memberi port lewat variabel PORT
PORT="${PORT:-8080}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Jika memakai database MySQL bawaan Railway (tanpa mengisi DB_*), pakai variabelnya otomatis
if [ -z "$DB_HOST" ] && [ -z "$DB_URL" ] && [ -n "$MYSQLHOST" ]; then
    export DB_CONNECTION=mysql
    export DB_HOST="$MYSQLHOST" DB_PORT="${MYSQLPORT:-3306}" DB_DATABASE="${MYSQLDATABASE:-railway}"
    export DB_USERNAME="${MYSQLUSER:-root}" DB_PASSWORD="$MYSQLPASSWORD"
    echo "[boot] Memakai MySQL Railway: $DB_HOST:$DB_PORT/$DB_DATABASE"
fi

# Pemeriksaan pengaturan agar error terlihat jelas di log
if [ -z "$APP_KEY" ]; then
    echo "[boot] ERROR: APP_KEY belum diisi. Jalankan 'php artisan key:generate --show' lalu isi variabel APP_KEY (termasuk awalan base64:)." >&2
    exit 1
fi
case "$APP_KEY" in
    base64:*) ;;
    *) echo "[boot] PERINGATAN: APP_KEY tidak diawali 'base64:' — pastikan disalin lengkap." >&2 ;;
esac
echo "[boot] APP_ENV=${APP_ENV:-?} DB_CONNECTION=${DB_CONNECTION:-?} DB_HOST=${DB_HOST:-?} DB_PORT=${DB_PORT:-?} DB_DATABASE=${DB_DATABASE:-?} SSL_CA=${MYSQL_ATTR_SSL_CA:-tidak diisi}"

cd /var/www/html

php artisan config:clear >/dev/null 2>&1 || true
php artisan package:discover --ansi
php artisan storage:link --force || true

# Uji koneksi database sebelum lanjut
if ! php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); try { Illuminate\Support\Facades\DB::connection()->getPdo(); } catch (Throwable $e) { fwrite(STDERR, "[boot] ERROR database: ".$e->getMessage().PHP_EOL); exit(1); }'; then
    exit 1
fi
echo "[boot] Koneksi database OK"

# Jalankan migrasi otomatis setiap deploy (hanya migrasi yang belum ada)
if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php artisan migrate --force
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R www-data:www-data storage bootstrap/cache

echo "[boot] Siap di port ${PORT}"
exec apache2-foreground
