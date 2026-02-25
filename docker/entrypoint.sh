#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

php artisan down || true
php artisan key:generate --force || true
php artisan config:clear || true

php -r '
$host = getenv("DB_HOST") ?: "host.docker.internal";
$port = getenv("DB_PORT") ?: "3306";
$db   = getenv("DB_DATABASE") ?: "gestao_sistemas";
$user = getenv("DB_USERNAME") ?: "root";
$pass = getenv("DB_PASSWORD") ?: "root";
$max = 60;
for ($i = 1; $i <= $max; $i++) {
    try {
        new PDO("mysql:host={$host};port={$port};dbname={$db}", $user, $pass, [PDO::ATTR_TIMEOUT => 2]);
        fwrite(STDOUT, "Banco conectado.\n");
        exit(0);
    } catch (Throwable $e) {
        fwrite(STDOUT, "Aguardando banco ({$i}/{$max})...\n");
        sleep(2);
    }
}
fwrite(STDERR, "Nao foi possivel conectar ao banco.\n");
exit(1);
'

php artisan migrate --force
php artisan up || true

exec /usr/bin/supervisord -c /etc/supervisord.conf
