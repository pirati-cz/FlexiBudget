# vim: set tabstop=8 softtabstop=8 noexpandtab:
.PHONY: help
help: ## Displays this list of targets with descriptions
	@grep -E '^[a-zA-Z0-9_-]+:.*?## .*$$' $(MAKEFILE_LIST) | sort | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[32m%-30s\033[0m %s\n", $$1, $$2}'

vendor: composer.json composer.lock
	composer install

.PHONY: migration
migration: vendor ## Creates or updates the database schema
	vendor/bin/phinx migrate -c phinx-adapter.php

.PHONY: seed
seed: vendor ## Fills a development database with demo data
	vendor/bin/phinx seed:run -c phinx-adapter.php -s UserSeeder -s BudgetSeeder -s IntendSeeder

.PHONY: newmigration
newmigration: ## Creates a new migration
	@read -p "Enter CamelCase migration name: " name ; vendor/bin/phinx create $$name -c phinx-adapter.php

.PHONY: serve
serve: vendor ## Runs the application on http://localhost:8000
	php -S localhost:8000 -t src

.PHONY: tests
tests: vendor ## Runs the test suite
	vendor/bin/phpunit

.PHONY: static-code-analysis
static-code-analysis: vendor ## Runs phpstan
	vendor/bin/phpstan analyse --memory-limit=-1

.PHONY: cs
cs: vendor ## Fixes coding standards
	vendor/bin/php-cs-fixer fix --config=.php-cs-fixer.dist.php --diff
