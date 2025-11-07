FROM php:8.2-fpm

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libjpeg-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mysqli zip gd

# install composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# create working dir
WORKDIR /var/www/html

# init themes
COPY web/app/themes/toutpourvostravaux/ ./
RUN npm install && npm run build

COPY --from=frontend /app/public/build /var/www/html/web/app/themes/toutpourvostravaux/public/build

# ensure www-data owns files (useful for permissions)
RUN usermod -u 1000 www-data || true
