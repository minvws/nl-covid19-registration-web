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

all: help

install-dev: ## Install development settings for local development
	composer install
	if [[ -f env/hsm.pem ]] ; then echo "env directory already exists. Run 'make clean' first."; exit 1; fi
	php artisan ide-helper:generate
	mkdir -p env
	${MAKE} generate-keys-dev
	php artisan key:generate
	#TO DO: create database
	php artisan migrate
	#TO DO: seed with some fixture data maybe
	echo "Creating test user jane.doe@example.com"
	php artisan admin:create jane.doe@example.com jane 123456

clean: ## Clean local certificates and data
	@echo -n "This will clear your local certs and data. Are you sure you want to do this? [y/N] " && read ans && [ $${ans:-N} = y ]
	rm ./env/hsm.pem
	rm ./env/yubi.key
	php artisan migrate:fresh --seed

start-dev:  ## Start local development setup
	echo "Installing dependencies"
	composer install
	npm i
	npm run build
	${MAKE} serve-dev

generate-keys-dev: ## Generate key dev
	openssl req -new -x509 -subj /CN=Ontvanger -keyout env/hsm.key -out env/hsm.pem -nodes
	openssl req -new -x509 -subj /CN=Ontvanger -keyout env/yubi.key -out env/yubi.pem -nodes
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
	env/bin/python -m pip install -r tests/robot_framework/requirements.txt
	env/bin/python -m pip install --no-deps robotframework-postgresqldb
	env/bin/rfbrowser init

test-rf: ## Run Robot Framework tests
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -v headless:true tests/robot_framework

test-rf/%: ## Run Robot Framework tests with matching tag
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -i $* -v headless:true tests/robot_framework

test-rf-head/%: ## Run Robot Framework with browser visible, with matching tag
	env/bin/python -m robot -d tests/robot_framework/results -x outputxunit.xml -i $* -v headless:false tests/robot_framework

help: ## Display available commands
	echo "Available make commands:"
	echo
	grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-30s\033[0m %s\n", $$1, $$2}'
