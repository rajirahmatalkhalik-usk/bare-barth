# ============================================================
# BARE BARTH — image produksi (Railway / Render / Koyeb) (PHP 8.3 + Apache)
# Tidak perlu Node/Vite: CSS & JS sudah statis di public/ (Tailwind via CDN)
# ============================================================
FROM php:8.3-apache

# Ekstensi PHP yang dibutuhkan Laravel + MySQL/TiDB
RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libzip-dev ca-certificates \
    && docker-php-ext-install pdo_mysql zip bcmath opcache \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Document root Laravel = folder public/
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Pengaturan PHP produksi
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && { echo 'upload_max_filesize=8M'; echo 'post_max_size=10M'; echo 'expose_php=Off'; echo 'opcache.validate_timestamps=0'; } > "$PHP_INI_DIR/conf.d/app.ini"

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Install dependency dulu (cache layer), baru salin kode
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --no-interaction --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-dev \
    && rm -f public/hot public/storage \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Log Laravel ke stdout/stderr agar terlihat di dashboard hosting
ENV LOG_CHANNEL=stderr

EXPOSE 8080
ENTRYPOINT ["entrypoint.sh"]
