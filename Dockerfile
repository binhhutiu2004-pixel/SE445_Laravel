FROM php:8.2-fpm

WORKDIR /var/www/html

# Cài đặt dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    && rm -rf /var/lib/apt/lists/*

# Cài PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    gd \
    bcmath \
    pcntl \
    sockets

# Cài Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Fix git ownership issue
RUN git config --global --add safe.directory /var/www/html

# Copy project files
COPY . .

# Cài dependencies
RUN composer install --no-interaction --optimize-autoloader

EXPOSE 9000

CMD ["php-fpm"]
