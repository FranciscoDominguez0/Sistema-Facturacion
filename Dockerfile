FROM php:8.4-apache

ENV DEBIAN_FRONTEND=noninteractive

# Habilitar módulos de Apache necesarios para Laravel
RUN a2enmod rewrite headers

# Actualizar paquetes base del SO (incluye parches de Debian y Chromium) e instalar dependencias
RUN apt-get update && apt-get upgrade -y && apt-get install -y --no-install-recommends \
    git curl zip unzip supervisor \
    chromium \
    libpng-dev libjpeg-dev libfreetype6-dev \
    libpq-dev libicu-dev libzip-dev \
    libxml2-dev libonig-dev \
    nodejs npm \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo \
        pdo_pgsql \
        pgsql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        intl \
        xml \
        zip \
        opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Configurar Puppeteer para usar Chromium del sistema
ENV PUPPETEER_SKIP_CHROMIUM_DOWNLOAD=true \
    PUPPETEER_EXECUTABLE_PATH=/usr/bin/chromium

# Instalar Puppeteer globalmente
RUN npm install -g puppeteer

# Instalar Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Configuración de PHP y OPcache
COPY docker/php/local.ini /usr/local/etc/php/conf.d/local.ini
COPY docker/php/opcache.ini /usr/local/etc/php/conf.d/opcache.ini

# Virtual host de Laravel
COPY docker/apache/laravel.conf /etc/apache2/sites-available/000-default.conf

# Script de entrada
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Supervisor: Apache + worker de colas en un mismo contenedor
COPY docker/supervisor/supervisord.conf /etc/supervisor/conf.d/supervisord.conf

WORKDIR /var/www/html

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]