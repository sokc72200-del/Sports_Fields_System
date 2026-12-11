FROM php:8.4-cli

WORKDIR /var/www/html

ENV PATH="/opt/frankenphp:${PATH}"

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    curl \
    supervisor \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    default-mysql-client \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql mbstring bcmath gd zip pcntl sockets \
    && rm -rf /var/lib/apt/lists/*

RUN { \
    echo 'opcache.enable=1'; \
    echo 'opcache.enable_cli=1'; \
    echo 'opcache.validate_timestamps=1'; \
    echo 'opcache.revalidate_freq=1'; \
    echo 'opcache.max_accelerated_files=20000'; \
} > "$PHP_INI_DIR/conf.d/opcache.ini"

COPY docker/laravel/*.sh /usr/local/bin/

COPY --from=composer:2.9 /usr/bin/composer /usr/bin/composer

COPY --from=node:latest /usr/local /usr/local

RUN chmod +x /usr/local/bin/*.sh

EXPOSE 8000

