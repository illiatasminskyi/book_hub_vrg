# Makefile for Laravel + Docker

up:
    docker compose up -d --build

down:
    docker compose down

restart:
    docker compose down && docker compose up -d --build

logs:
    docker compose logs -f

ps:
    docker compose ps

bash:
    docker compose exec app bash

artisan:
    docker compose exec app php artisan $(cmd)

composer:
    docker compose exec app composer $(cmd)

npm:
    docker compose exec app npm $(cmd)

migrate:
    docker compose exec app php artisan migrate

seed:
    docker compose exec app php artisan db:seed

test:
    docker compose exec app php artisan test

optimize:
    docker compose exec app php artisan route:clear && \
    docker compose exec app php artisan view:clear && \
    docker compose exec app php artisan optimize && \
    docker compose exec app php artisan config:clear && \
    docker compose exec app php artisan cache:clear && \
    docker compose exec app npm run build

# IDE Helper
ide-helper:
    docker compose exec app php artisan ide-helper:generate

ide-helper-models:
    docker compose exec app php artisan ide-helper:models --nowrite

ide-helper-meta:
    docker compose exec app php artisan ide-helper:meta

# Initialize project
init:
    @echo "🚀 Initializing project..."
    @if [ ! -f src/.env ]; then \
        echo "📝 Creating .env file..."; \
        cp src/.env.example src/.env; \
    fi
    @echo "🐳 Starting Docker containers..."
    @make up
    @echo "⌛ Waiting for containers to be ready..."
    @sleep 5
    @echo "📦 Installing composer dependencies..."
    @make composer cmd="install"
    @echo "🔑 Generating application key..."
    @make artisan cmd="key:generate"
    @echo "📦 Installing npm dependencies..."
    @make npm cmd="install"
    @echo "🏗️ Building frontend assets..."
    @make npm cmd="run build"
    @echo "📁 Setting up storage..."
    @docker compose exec --user root app rm -rf public/storage
    @docker compose exec app php artisan storage:link
    @docker compose exec --user root app chown -R www-data:www-data storage
    @docker compose exec --user root app chmod -R 775 storage
    @docker compose exec --user root app chown -R www-data:www-data public/storage
    @docker compose exec --user root app chmod -R 775 public/storage
    @echo "🔄 Running migrations..."
    @make migrate
    @echo "🌱 Seeding database..."
    @make seed
    @echo "⚡ Optimizing application..."
    @make optimize
    @echo "✨ Project initialization completed!"
    @echo "🌐 Application is available at http://localhost:8080"
    @echo "🔧 phpMyAdmin is available at http://localhost:8081"

# Usage examples:
# make init  - Initialize project (recommended for first run)
# make up    - Start Docker containers
# make down  - Stop Docker containers
# make bash  - Access container's bash
