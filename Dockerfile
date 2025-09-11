FROM php:7.4-apache

# Встановлюємо розширення, які часто потрібні для CMS
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    zip \
    unzip \
    git \
    libcurl4-openssl-dev \
    libxml2-dev \
    libonig-dev \
    libssl-dev \
 && docker-php-ext-configure gd --with-freetype --with-jpeg \
 && docker-php-ext-install -j$(nproc) pdo pdo_mysql mysqli gd zip \
    curl \
    sockets \
    exif \
    soap \
 && a2enmod rewrite \
 && apt-get clean && rm -rf /var/lib/apt/lists/*

# Встановлюємо робочу директорію
WORKDIR /var/www/html
RUN echo "upload_max_filesize = 128M\npost_max_size = 128M\nmemory_limit = 256M\nmax_execution_time = 300" \
    > /usr/local/etc/php/conf.d/custom.ini
