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
    erro=""
    # Uma linha por tentativa falhada (e não um "Fatal error" PHP inteiro).
    until erro=$(php -d display_errors=stderr -r '
        try {
            new PDO("mysql:host=".getenv("DB_HOST").";port=".(getenv("DB_PORT") ?: 3306),
                    getenv("DB_USERNAME"), getenv("DB_PASSWORD"), [PDO::ATTR_TIMEOUT => 3]);
        } catch (Throwable $e) { echo $e->getMessage(); exit(1); }' 2>&1); do
        tentativas=$((tentativas + 1))
        [ $((tentativas % 10)) -eq 1 ] && echo "  ainda sem ligação (${tentativas}): ${erro}"
        if [ "$tentativas" -ge 60 ]; then
            echo "ERRO: a base de dados em ${DB_HOST}:${DB_PORT:-3306} não respondeu em 2 minutos." >&2
            echo "  Último erro: ${erro}" >&2
            case "$erro" in
              *"name resolution"*|*"getaddrinfo"*|*"Name or service not known"*)
                echo "  O nome '${DB_HOST}' não existe na rede deste contentor: o serviço da base de dados" >&2
                echo "  não está a correr, tem outro nome, ou está noutra rede. No Coolify, use o build pack" >&2
                echo "  Docker Compose (docker-compose.coolify.yml), que cria o MySQL junto da aplicação." >&2 ;;
              *"Access denied"*)
                echo "  O servidor respondeu mas recusou as credenciais: verifique DB_USERNAME e DB_PASSWORD." >&2 ;;
            esac
            exit 1
        fi
        sleep 2
    done
    echo "Base de dados disponível."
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
