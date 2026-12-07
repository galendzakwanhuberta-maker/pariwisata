#!/bin/sh
# Jalankan migrasi (dan seed sekali) saat container hidup, lalu nyalakan web server.
cd /app
if [ "${RUN_MIGRATIONS:-1}" = "1" ]; then
  echo "[entrypoint] migrate..."
  php artisan migrate --force || echo "[entrypoint] migrate GAGAL (cek DB_URL / variabel DB)"
fi
if [ "${RUN_SEED:-0}" = "1" ]; then
  echo "[entrypoint] seed..."
  php artisan db:seed --force || echo "[entrypoint] seed GAGAL / sudah pernah"
fi
exec frankenphp run --config /etc/frankenphp/Caddyfile
