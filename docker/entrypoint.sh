#!/bin/sh
set -eu

APP_DIR="/var/www/html"
cd "$APP_DIR"

echo "[SIRUKA Entrypoint] Initializing container runtime..."

# 1. Sync freshly built public assets (including Vite public/build) into shared Nginx volume
if [ -d /var/www/public-dist ]; then
    rm -rf "$APP_DIR/public/build"
    cp -rf /var/www/public-dist/. "$APP_DIR/public/"
fi

# 2. Ensure writable Laravel runtime directories exist
mkdir -p \
    "$APP_DIR/storage/app/private" \
    "$APP_DIR/storage/app/public" \
    "$APP_DIR/storage/framework/cache/data" \
    "$APP_DIR/storage/framework/cache/locks" \
    "$APP_DIR/storage/framework/sessions" \
    "$APP_DIR/storage/framework/views" \
    "$APP_DIR/storage/logs" \
    "$APP_DIR/bootstrap/cache"

# 3. Ensure .env exists inside the container
if [ ! -f "$APP_DIR/.env" ]; then
    cp "$APP_DIR/.env.example" "$APP_DIR/.env"
fi

# 4. Generate and persist APP_KEY automatically if not supplied via environment
KEY_FILE="$APP_DIR/storage/app/private/.app_key"
if [ -z "${APP_KEY:-}" ]; then
    if [ -f "$KEY_FILE" ] && [ -s "$KEY_FILE" ]; then
        APP_KEY="$(cat "$KEY_FILE")"
        export APP_KEY
        echo "[SIRUKA Entrypoint] Loaded persisted APP_KEY."
    else
        echo "[SIRUKA Entrypoint] Generating new APP_KEY..."
        APP_KEY="$(php artisan key:generate --show --no-ansi)"
        export APP_KEY
        printf '%s' "$APP_KEY" > "$KEY_FILE"
        chmod 600 "$KEY_FILE"
    fi
fi

if grep -q '^APP_KEY=' "$APP_DIR/.env"; then
    sed -i "s|^APP_KEY=.*|APP_KEY=${APP_KEY}|" "$APP_DIR/.env"
else
    printf '\nAPP_KEY=%s\n' "$APP_KEY" >> "$APP_DIR/.env"
fi

# 5. Link public storage for uploaded files
php artisan storage:link --force --no-interaction || true

# 6. Wait for database readiness and optionally run pending migrations
if [ "${AUTO_MIGRATE:-true}" = "true" ]; then
    echo "[SIRUKA Entrypoint] Waiting for database (${DB_CONNECTION:-mysql}://${DB_HOST:-db}:${DB_PORT:-3306}/${DB_DATABASE:-siruka})..."
    MAX_TRIES=30
    COUNT=0
    until php -r '
        $driver = getenv("DB_CONNECTION") ?: "mysql";
        $host = getenv("DB_HOST") ?: "db";
        $port = getenv("DB_PORT") ?: ($driver === "pgsql" ? "5432" : "3306");
        $db = getenv("DB_DATABASE") ?: "siruka";
        $user = getenv("DB_USERNAME") ?: "root";
        $pass = getenv("DB_PASSWORD") ?: "";
        $dsn = sprintf("%s:host=%s;port=%s;dbname=%s", $driver, $host, $port, $db);
        try {
            new PDO($dsn, $user, $pass, [PDO::ATTR_TIMEOUT => 3]);
            exit(0);
        } catch (Throwable $e) {
            exit(1);
        }
    '; do
        COUNT=$((COUNT + 1))
        if [ "$COUNT" -ge "$MAX_TRIES" ]; then
            echo "[SIRUKA Entrypoint] ERROR: Database unreachable after ${MAX_TRIES} attempts." >&2
            exit 1
        fi
        sleep 2
    done

    echo "[SIRUKA Entrypoint] Running database migrations..."
    php artisan migrate --force --no-interaction
fi

# 7. Optimize caches for production mode
if [ "${APP_ENV:-production}" = "production" ]; then
    echo "[SIRUKA Entrypoint] Caching config, routes, and views..."
    php artisan config:cache --no-interaction
    php artisan route:cache --no-interaction
    php artisan view:cache --no-interaction
else
    php artisan optimize:clear --no-interaction
fi

echo "[SIRUKA Entrypoint] Ready. Executing: $*"
exec "$@"
