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
SHELL='/bin/bash'

install-dev:
	mkdir -p env
	${MAKE} generate-keys-dev
	php artisan key:generate
	#TO DO: create database
	php artisan migrate
	#TO DO: seed with some fixture data maybe
	@echo "Creating test user jane.doe@example.com"
	php artisan admin:create jane.doe@example.com jane 123456

start-dev:
	@echo "Installing dependencies"
	composer install
	yarn
	yarn build
	${MAKE} serve-dev

generate-keys-dev:
	openssl req -new -x509 -subj /CN=Ontvanger -keyout env/ontvanger.key -out env/ontvanger.pem -nodes
	php artisan dev:generate-keys

serve-dev:
	php artisan serve

test:
	@echo "Clearing cache and running tests."
	php artisan route:clear && php artisan config:clear
	vendor/bin/phpstan analyse
	vendor/bin/pest
	vendor/bin/psalm
	vendor/bin/phpcs

