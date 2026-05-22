#!/bin/sh

# Permissões das pastas essenciais do Laravel
chmod -R 777 storage bootstrap/cache

# Limpa e otimiza caches do framework inteligentemente apenas se necessário
# Evitando bloquear a subida com caches desnecessários que matam tempo local
php artisan clear-compiled
php artisan optimize:clear

# No ambiente local (Docker no Windows), recompilar routes cache ajuda muito
# mas se a aplicação for atualizada constantemente, comente a linha abaixo.
php artisan route:cache

# Inicia o PHP-FPM
php-fpm
