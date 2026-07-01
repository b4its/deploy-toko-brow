FROM php:8.4-fpm

# 1. Install system dependencies
RUN apt-get update && apt-get install -y \
    # GD dependencies
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libwebp-dev \
    # Zip
    libzip-dev \
    # Intl
    libicu-dev \
    # Imagick
    libmagickwand-dev \
    # Utilities
    zip unzip git curl mariadb-client \
    && rm -rf /var/lib/apt/lists/*

# 2. Node.js 20 (pisah layer agar cache efisien)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs \
    && rm -rf /var/lib/apt/lists/*

# 3. Configure & install PHP extensions
RUN docker-php-ext-configure gd \
        --with-freetype \
        --with-jpeg \
        --with-webp \
    && docker-php-ext-install -j$(nproc) \
        pdo_mysql \
        gd \
        zip \
        intl \
        opcache \
        pcntl \
        bcmath

# 4. Imagick via PECL
RUN pecl install imagick \
    && docker-php-ext-enable imagick

# 5. Git safe directory fix
RUN git config --global --add safe.directory /var/www/html

# 6. Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
