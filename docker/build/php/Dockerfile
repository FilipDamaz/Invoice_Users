FROM php:8.2-apache

RUN a2enmod rewrite

COPY . /var/www/html/

# aktualizacja i instalacja bibliotek
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        zlib1g-dev \
        libxml2-dev \
        libzip-dev \
        ssh \
        libicu-dev \
        libpq-dev \
        libxslt-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
        libkrb5-dev \
    && docker-php-ext-configure gd \
            --with-freetype \
            --with-jpeg \
    && docker-php-ext-configure intl \
    && docker-php-ext-install \
        pdo_mysql soap opcache calendar zip intl pcntl pdo_pgsql xsl gd bcmath

# xdebug (opcjonalnie)
# RUN pecl install xdebug && docker-php-ext-enable xdebug

# Composer
RUN curl -sS https://getcomposer.org/installer | php && mv composer.phar /usr/local/bin/composer

# wait-for-it
COPY docker/build/php/wait-for-it.sh /usr/bin/wait-for-it
RUN chmod +x /usr/bin/wait-for-it

WORKDIR /var/www/html

# CMD: composer install, migracje, start apache
CMD composer install ; wait-for-it mysql:3306 -t 120 -- bin/console doctrine:migrations:migrate -n ; apache2-foreground
