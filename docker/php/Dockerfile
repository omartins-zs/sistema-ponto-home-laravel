FROM php:8.3-fpm

# Instala extensões de sistema necessárias
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Limpa o cache do apt
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Instala extensões do PHP
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd opcache

# Configurações do entrypoint
COPY docker/scripts/start-app.sh /usr/local/bin/start-app
RUN chmod +x /usr/local/bin/start-app

WORKDIR /var/www/html

CMD ["start-app"]
