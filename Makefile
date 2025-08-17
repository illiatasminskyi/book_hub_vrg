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

# Usage examples:
# make up
# make down
# make bash
# make artisan cmd="cache:clear"
# make composer cmd="install"
# make npm cmd="run dev"
