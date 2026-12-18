# Dockerfile LaPeace (Laravel 10) - PHP 8.2 + Apache
FROM php:8.2-apache

# 1) Paket sistem + ekstensi PHP tambahan (pdo_mysql wajib untuk MySQL)
RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libzip-dev \
 && docker-php-ext-install pdo_mysql bcmath zip \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# 2) Apache: document root diarahkan ke folder public milik Laravel
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
 && printf '<Directory ${APACHE_DOCUMENT_ROOT}>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/laravel.conf \
 && echo 'ServerName localhost' > /etc/apache2/conf-available/servername.conf \
 && a2enconf laravel servername

# 3) Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# 4) Pasang dependensi dulu (supaya layer ini di-cache kalau kode berubah saja)
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader --prefer-dist

# 5) Salin kode aplikasi, lalu bangun autoload
COPY . .
RUN composer dump-autoload --optimize --no-dev --no-interaction \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rwX storage bootstrap/cache

EXPOSE 80
# Perintah bawaan image (apache2-foreground) dipakai, jadi tidak perlu CMD
