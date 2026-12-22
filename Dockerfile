FROM php:8.4-cli
RUN apt-get update \
    && apt-get install -y \
       libpq-dev \
       libicu-dev \
       unzip \
       git \
    && docker-php-ext-install \
       pdo_pgsql \
       intl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
COPY . .
RUN composer install
CMD ["php", "artisan","serve","--host=0.0.0.0", "--port=8001"]


