UID := $(shell id -u)
GID := $(shell id -g)

.PHONY: up down logs shell test fresh composer-install

up: ## Build and start app + MySQL (migrates and seeds automatically)
	docker compose up --build -d
	@echo "→ http://localhost:8000"

down: ## Stop the stack (data persists; `docker compose down -v` drops it)
	docker compose down

logs: ## Tail application logs
	docker compose logs -f app

shell: ## Open a shell inside the app container
	docker compose exec app bash

test: ## Run the test suite (SQLite in-memory; MySQL not required)
	docker compose run --rm --no-deps --entrypoint "" app php artisan test

fresh: ## Reset the demo database (stack must be up)
	docker compose exec app php artisan migrate:fresh --seed --force

composer-install: ## Install vendor/ on the host, e.g. for IDE support
	docker run --rm -u $(UID):$(GID) -e HOME=/tmp -v $(CURDIR):/app -w /app composer:2 composer install
