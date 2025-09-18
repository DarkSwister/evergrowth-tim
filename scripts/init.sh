#!/bin/bash
set -e

echo "🔧 Initializing Evergrowth Contacts API..."

# Wait for database
echo "⏳ Waiting for database..."
sleep 5

# Generate JWT keys if they don't exist
if [ ! -f config/jwt/private.pem ]; then
    echo "🔑 Generating JWT keys..."
    mkdir -p config/jwt
    openssl genpkey -algorithm rsa -out config/jwt/private.pem -pkeyopt rsa_keygen_bits:4096
    openssl rsa -pubout -in config/jwt/private.pem -out config/jwt/public.pem
    chown -R www-data:www-data config/jwt
fi

# Run database migrations
echo "🗄️ Running database migrations..."
php bin/console doctrine:database:create --if-not-exists --no-interaction
php bin/console doctrine:migrations:migrate --no-interaction

# Load fixtures (test users)
echo "👥 Creating test users..."
php bin/console doctrine:fixtures:load --no-interaction

echo "✅ Initialization complete!"
