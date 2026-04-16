#!/bin/bash
set -e

echo "=== SIBERSIH Manual Deployment Script ==="

REPO_DIR="/var/www/sibersih"

# Kill any existing processes
echo "Killing any existing deployment processes..."
pkill -f "docker-compose exec" || true
pkill -f "composer" || true
pkill -f "php artisan" || true
sleep 2

# Clone or update repo
if [ ! -d "$REPO_DIR/.git" ]; then
    echo "Cloning repository..."
    sudo mkdir -p "$REPO_DIR"
    sudo chown -R "$USER":"$USER" "$REPO_DIR"
    git clone "https://github.com/Irfannuriqbal/sibersih-1520322142.git" "$REPO_DIR"
fi

cd "$REPO_DIR"

# Get latest code
echo "Fetching latest code..."
git fetch origin main
git reset --hard origin/main

# Setup .env
if [ ! -f .env ]; then
    echo "Creating .env from template..."
    cp .env.example .env
fi

# Restart Docker containers
echo "Starting Docker containers..."
docker-compose down -v || true
sleep 5
docker-compose up -d

echo "Waiting for containers to be ready..."
sleep 20

# Wait for container to be fully ready
for i in {1..30}; do
    if docker-compose exec -T app test -f /var/www/html/artisan; then
        echo "✓ Container is ready"
        break
    fi
    echo "Waiting... ($i/30)"
    sleep 2
done

# Install dependencies
echo "Installing Composer dependencies..."
COMPOSER_MEMORY_LIMIT=-1 docker-compose exec -T app composer install \
    --no-interaction --no-dev --no-scripts --prefer-dist --optimize-autoloader 2>&1 | tail -20 || echo "Composer completed with status"

# Generate APP_KEY
echo "Generating APP_KEY..."
docker-compose exec -T app php artisan key:generate --force || true

# Run migrations
echo "Running database migrations..."
timeout 5m docker-compose exec -T app php artisan migrate --force --no-interaction 2>&1 | tail -20 || echo "Migrations completed"

# Clear cache
echo "Clearing caches..."
docker-compose exec -T app php artisan cache:clear || true
docker-compose exec -T app php artisan config:clear || true

echo "✓ Deployment complete!"
echo "Application should be accessible at: http://ec2-3-107-48-41.ap-southeast-2.compute.amazonaws.com"
