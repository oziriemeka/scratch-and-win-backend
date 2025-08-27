FROM php:8.3-fpm-alpine

# Arguments for non-root user
ARG user=igiftuser
ARG uid=1000

# Install system dependencies and PHP extensions commonly needed by Laravel
RUN apk add --no-cache \
    bash \
    shadow \
    curl \
    git \
    icu-dev \
    libzip-dev \
    oniguruma-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    libwebp-dev \
    freetype-dev \
    mariadb-client \
    $PHPIZE_DEPS && \
    docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp && \
    docker-php-ext-install pdo_mysql mbstring zip exif pcntl bcmath intl gd && \
    apk del --no-network $PHPIZE_DEPS

# Install Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Configure PHP-FPM to listen on 9000 (default) and create a non-root user
RUN useradd -G www-data,root -u ${uid} -d /home/${user} ${user} || adduser -D -u ${uid} ${user} && \
    mkdir -p /home/${user} && \
    chown -R ${user}:${user} /home/${user}

WORKDIR /var/www

# Use the non-root user by default
USER ${user}

# Expose PHP-FPM port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]



