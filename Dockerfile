# Dockerfile
FROM dunglas/frankenphp:1-php8.3

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    openssl \
    postgresql-client \
    && rm -rf /var/lib/apt/lists/*

# Install PHP extensions
RUN install-php-extensions \
    pdo_pgsql \
    redis \
    opcache \
    apcu \
    intl \
    zip

# Set working directory
WORKDIR /app

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . /app

# Make scripts executable
RUN chmod +x scripts/*.sh || echo "No scripts directory found"

# Install dependencies
RUN composer install --optimize-autoloader

# Create necessary directories
RUN mkdir -p var/cache var/log var/sessions config/jwt && \
    chown -R www-data:www-data var/ config/jwt

# Generate JWT keys automatically
RUN php bin/console lexik:jwt:generate-keypair --skip-if-exists || \
    echo "JWT keys already exist or generation failed - will retry at runtime"

# Configure FrankenPHP
RUN echo '{\n    frankenphp\n    order php_server before file_server\n}\n\n:80 {\n    root * /app/public\n    php_server\n}' > /etc/caddy/Caddyfile

EXPOSE 80

CMD ["frankenphp", "run", "--config", "/etc/caddy/Caddyfile"]
