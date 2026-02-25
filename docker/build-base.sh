#!/usr/bin/env bash
set -euo pipefail

echo "Buildando imagem base local: syntaxweb/php-base:local"
docker build -t syntaxweb/php-base:local /sites/docker/imagens/php-base

echo "OK: syntaxweb/php-base:local"
