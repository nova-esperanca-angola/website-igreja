#!/bin/bash
set -e

echo "=== Iniciando Deploy Portal IMNE (website-igreja) na Hostinger ==="
SITE_DIR="/home/u451023057/domains/imne.ao/website-igreja"
cd "$SITE_DIR"

echo "1. Atualizando codigo via Git (reset hard para origin/main)..."
git fetch origin main
git reset --hard origin/main
git clean -fd

echo "2. Instalando dependencias Composer de producao (se necessario)..."
if [ -f composer.json ]; then
  /opt/alt/php83/usr/bin/php /home/u451023057/composer install --no-dev --optimize-autoloader --no-interaction
fi

echo "=== Deploy website-igreja concluido com sucesso! ==="