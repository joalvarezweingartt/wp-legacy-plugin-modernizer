.PHONY: test setup
setup:
	cd modern && composer install
test:
	cd modern && vendor/bin/phpunit
lint:
	find . -name '*.php' -not -path './vendor/*' -exec php -l {} \;
