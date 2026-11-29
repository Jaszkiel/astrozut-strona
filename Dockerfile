ARG PHP=8.4
FROM docker.io/library/php:${PHP}-apache

# GD (zmniejszanie zdjęć, z WebP) i EXIF (obracanie zdjęć z telefonu)
RUN apt-get update \
 && apt-get install -y --no-install-recommends libjpeg62-turbo-dev libpng-dev libwebp-dev \
 && docker-php-ext-configure gd --with-jpeg --with-webp \
 && docker-php-ext-install -j"$(nproc)" gd exif \
 && a2enmod rewrite expires \
 && rm -rf /var/lib/apt/lists/*
