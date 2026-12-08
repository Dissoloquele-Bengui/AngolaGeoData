#!/bin/sh
set -e
cd /var/www/html

as_www() { su -s /bin/sh -c "$*" www-data; }

# Com argumentos, corre só esse comando (ex.: docker compose run --rm app
# php artisan key:generate --show), sem a inicialização nem o servidor.
if [ "$#" -gt 0 ]; then
    exec "$@"
fi

# Pastas que o git não versiona (e que o volume de storage pode trazer vazias).
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions \
         storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache database/data

if [ -z "$APP_KEY" ]; then
    echo "ERRO: APP_KEY não está definida. Gere uma com:" >&2
    echo "  docker compose run --rm --no-deps app php artisan key:generate --show" >&2
    exit 1
fi

case "${DB_CONNECTION:-sqlite}" in
  mysql|mariadb)
    echo "A aguardar a base de dados em ${DB_HOST}:${DB_PORT:-3306}..."
    tentativas=0
    until php -r 'new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: 3306), getenv("DB_USERNAME"), getenv("DB_PASSWORD"));' 2>/dev/null; do
        tentativas=$((tentativas + 1))
        if [ "$tentativas" -ge 60 ]; then
            echo "ERRO: a base de dados não respondeu em 2 minutos." >&2
            exit 1
        fi
        sleep 2
    done
    ;;
  sqlite)
    ficheiro="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
    mkdir -p "$(dirname "$ficheiro")"
    [ -f "$ficheiro" ] || touch "$ficheiro"
    chown www-data:www-data "$ficheiro" "$(dirname "$ficheiro")"
    ;;
esac

as_www "php artisan config:cache && php artisan route:cache && php artisan view:cache"

[ -L public/storage ] || php artisan storage:link

as_www "php artisan migrate --force"
# Só numa base de dados vazia: não volta a importar o ficheiro de dados por
# cima do que foi editado no painel.
as_www "php artisan app:seed-inicial"

exec supervisord -c /etc/supervisor/conf.d/supervisord.conf
