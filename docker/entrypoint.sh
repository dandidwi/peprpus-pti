#!/bin/sh
set -e

cd /var/www/html

# 1. Pastikan .env ada
if [ ! -f .env ]; then
    echo ">> Membuat .env dari .env.example..."
    cp .env.example .env
fi

# 2. Install dependency PHP jika vendor belum ada
if [ ! -f vendor/autoload.php ]; then
    echo ">> Menjalankan composer install..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# 3. Generate APP_KEY jika masih kosong
if ! grep -q '^APP_KEY=base64:' .env; then
    echo ">> Generating APP_KEY..."
    php artisan key:generate --force
fi

# 4. Tunggu MariaDB siap
echo ">> Menunggu database siap..."
until php -r "new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_DATABASE'), getenv('DB_USERNAME'), getenv('DB_PASSWORD'));" 2>/dev/null; do
    sleep 2
done
echo ">> Database terhubung!"

# 5. Migrasi & Seeder otomatis
echo ">> Menjalankan migrasi & seeder..."
php artisan migrate --force
php artisan db:seed --force

# 6. Storage link
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

# 7. Build frontend (Vue/Vite) jika belum ada
if [ ! -f public/build/manifest.json ]; then
    echo ">> Building frontend assets (npm install && npm run build)..."
    npm install
    npm run build
fi

# 8. Pastikan permission storage & cache aman (Linux/Mac/WSL)
chmod -R 775 storage bootstrap/cache 2>/dev/null || true

echo ">> Aplikasi siap! Menjalankan php-fpm..."
exec php-fpm
