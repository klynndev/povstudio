FROM php:8.2-fpm-alpine

# Arguments
ARG USER_ID=1000
ARG GROUP_ID=1000

# Install dependencies
RUN apk add --no-cache \
    curl \
    git \
    zip \
    unzip \
    bash \
    su-exec \
    icu-dev \
    oniguruma-dev \
    libpng \
    libjpeg-turbo \
    freetype \
    npm \
    yarn

# Clear cache and install PHP extensions
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql bcmath gd intl opcache

# Get latest Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www

# Create system user to match UID/GID
RUN addgroup -g ${GROUP_ID} www && \
    adduser -u ${USER_ID} -G www -s /bin/bash -D

# Copy project files
COPY . .

# Set permissions
RUN chown -R www:www /var/www/storage /var/www/bootstrap/cache \
    && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Expose port
EXPOSE 9000

# Start PHP-FPM
CMD ["php-fpm"]