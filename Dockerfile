FROM php:8.2-cli

# 1. Instalar dependencias del sistema necesarias
# Añadimos git, zip y unzip que son vitales para Composer y Symfony
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-install mysqli pdo pdo_mysql zip

# 2. Copiar tu archivo php.ini personalizado al contenedor
# Esto asegura que tu configuración (php.ini) se cargue
COPY php.ini /usr/local/etc/php/php.ini

# 3. Instalar Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 4. Instalar Symfony CLI
RUN curl -sS https://get.symfony.com/cli/installer | bash && mv /root/.symfony*/bin/symfony /usr/local/bin/symfony

RUN apt-get update && apt-get install -y libicu-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-install intl pdo pdo_mysql


WORKDIR /var/www/symfony