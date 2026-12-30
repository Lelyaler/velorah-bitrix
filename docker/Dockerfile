FROM php:8.2-apache

RUN echo 'Acquire::ForceIPv4 "true";' > /etc/apt/apt.conf.d/99force-ipv4 \
    && apt-get update && apt-get install -y --no-install-recommends \
    curl \
    unzip \
    git \
    libpng-dev \
    libjpeg62-turbo-dev \
    libwebp-dev \
    libfreetype6-dev \
    libzip-dev \
    libicu-dev \
    libonig-dev \
    libxml2-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        mysqli \
        gd \
        zip \
        intl \
        opcache \
        exif \
        mbstring \
        xml \
        soap \
        bcmath \
    && a2enmod rewrite headers expires deflate \
    && rm -rf /var/lib/apt/lists/*

# Official 1C-Bitrix PHP 8.2 recommended configuration
RUN { \
    echo "short_open_tag = On"; \
    echo "memory_limit = 512M"; \
    echo "upload_max_filesize = 64M"; \
    echo "post_max_size = 64M"; \
    echo "max_execution_time = 180"; \
    echo "max_input_vars = 10000"; \
    echo "pcre.recursion_limit = 100000"; \
    echo "default_charset = UTF-8"; \
    echo "date.timezone = Europe/Minsk"; \
    echo "opcache.enable = 1"; \
    echo "opcache.memory_consumption = 192"; \
    echo "opcache.max_accelerated_files = 100000"; \
    echo "opcache.revalidate_freq = 0"; \
    echo "display_errors = Off"; \
    echo "log_errors = On"; \
} > /usr/local/etc/php/conf.d/bitrix.ini

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Cache official 1C-Bitrix Standard (30-day trial) archive in image layer
RUN mkdir -p /usr/src/bitrix \
    && curl -4 -fSL "https://www.1c-bitrix.ru/download/files/standard_encode.tar.gz" -o /usr/src/bitrix/standard_encode.tar.gz

COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY docker/htaccess /usr/src/bitrix-htaccess
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html
EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["apache2-foreground"]
