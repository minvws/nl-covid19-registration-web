# Makefile
#
# This file contains the commands most used in DEV.
#
# The commands are to be organized semantically and alphabetically.
# The goal is that similar commands are next to each other and we can compare them and update them easily.
#
# For example in a format like `subject-action-environment`, ie:
#
#   test:               # Clear cache, run static analysis and tests.a

# Suppresses Make-specific output. Remove for more debugging info.
.SILENT:

# Make commands be run with `bash` instead of the default `sh`
#SHELL='/usr/bin/env bash'
SAIL = vendor/bin/sail

all: help

install-dev: ## Install development settings for local development
	${MAKE} create-env-file
	composer install
	php artisan key:generate
	${MAKE} generate-keys-dev
	php artisan migrate
	php artisan ide-helper:generate
	echo "Creating test user jane.doe@example.com"
	php artisan admin:create jane.doe@example.com jane 123456

sail-install: ## Install development settings for local development in docker
	${MAKE} create-env-file
	${MAKE} sail-set-db-in-env
	composer install
	php artisan key:generate
	${MAKE} sail-start
	${MAKE} sail-post-install

sail-post-install: ## Post install development settings for local development in docker
	container=`$(SAIL) ps | grep laravel.test`; \
	if [ -z "$${container}" ]; then \
		echo "Sail is not up. Check for possible errors."; \
		echo "After sail is up. Please run 'make sail-post-install'."; \
		exit 1; \
	fi
	${SAIL} root-shell -c 'make generate-keys-dev'
	${SAIL} artisan migrate
	${SAIL} root-shell -c 'php artisan ide-helper:generate'
	${SAIL} root-shell -c 'chown -R sail:sail storage'
	${MAKE} npm-install-and-build

sail-set-db-in-env: ## Set sail db in .env
	echo "Update database connection in .env "
	sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=pgsql/g' .env
	sed -i 's/DB_HOST=.*/DB_HOST=frontend_db/g' .env
	sed -i 's/DB_PORT=.*/DB_PORT=5432/g' .env
	sed -i 's/DB_DATABASE=.*/DB_DATABASE=frontend_db/g' .env
	sed -i 's/DB_USERNAME=.*/DB_USERNAME=user/g' .env
	sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=secret/g' .env

sail-start: SHELL:=/bin/bash
sail-start: ## Ask if you want to start sail
	@read -p "Do you want to start sail? [y/N] " -n 1 -r; \
	if [[ $$REPLY =~ ^[Yy] ]]; \
	then \
		${SAIL} up -d; \
	fi

create-env-file: ## Create .env file
	if [ ! -f .env ]; then \
		echo "Create .env from .env.example"; \
		cp .env.example .env; \
	fi

clean: ## Clean local certificates and data
	@echo -n "This will clear your local certs and data. Are you sure you want to do this? [y/N] " && read ans && [ $${ans:-N} = y ]
	rm ./secrets/hsm.pem
	rm ./secrets/yubi.key
	php artisan migrate:fresh --seed

start-dev:  ## Start local development setup
	echo "Installing dependencies"
	composer install
	${MAKE} npm-install-and-build
	${MAKE} serve-dev

npm-install-and-build: ## Install npm dependencies and build frontend assets
	npm i
	npm run build

generate-keys-dev: ## Generate key dev
	mkdir -p secrets
	openssl req -new -x509 -subj /CN=Ontvanger -keyout secrets/hsm.key -out secrets/hsm.pem -nodes
	openssl req -new -x509 -subj /CN=Ontvanger -keyout secrets/yubi.key -out secrets/yubi.pem -nodes
	php artisan dev:generate-keys

serve-dev:  ## Start the local development server
	php artisan serve

test: ## Runs tests
	echo "Clearing cache and running tests."
	php artisan route:clear && php artisan config:clear
	php artisan security-check:now
	vendor/bin/phpstan analyse
	vendor/bin/pest
	vendor/bin/phpcs
	npm run lint
	npm test
	vendor/bin/psalm

test-php:
	echo "Clearing cache and running tests"
	php artisan route:clear && php artisan config:clear
	php artisan security-check:now
	vendor/bin/phpstan analyse
	vendor/bin/pest
	vendor/bin/phpcs
	vendor/bin/psalm

test-js:
	npm run lint
	npm test

install-rf:
	python3 -m venv env
	env/bin/python -m pip install -r tests/robot_framework/requirements.txt --use-deprecated=legacy-resolver
	env/bin/python -m pip install --no-deps robotframework-postgresqldb
	env/bin/rfbrowser init

test-rf: ## Run Robot Framework tests
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -v headless:true tests/robot_framework

test-rf/%: ## Run Robot Framework tests with matching tag
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -i $* -v headless:true tests/robot_framework

test-rf-head/%: ## Run Robot Framework with browser visible, with matching tag
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -i $* -v headless:false tests/robot_framework

update-db-schema: ## Update database schema
	echo "Downloading database repo"
	git clone git@github.com:minvws/nl-rdo-databases ./database/repo
	echo "Building db schema"
	find ./database/repo/frontend_db/v* -type f -name '*.sql' | sort -V | xargs cat > ./database/schema/pgsql-schema.sql
	echo "Removing downloaded database repo"
	rm -rf ./database/repo
	echo "Done"

sail-test: ## Run tests in Sail
	vendor/bin/sail test

help: ## Display available commands
	echo "Available make commands:"
	echo
	grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'
