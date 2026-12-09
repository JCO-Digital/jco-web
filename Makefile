theme := wp-content/themes/jco
lohko := wp-content/plugins/lohko

all: install build

ci: ci-install build

ci-install:
	composer install --no-ansi --no-dev --no-interaction --optimize-autoloader
	cd $(theme); pnpm i
	cd $(lohko); pnpm i

install:
	composer install
	cd $(theme); pnpm i
	cd $(lohko); pnpm i

build:
	cd $(theme); pnpm run build
	cd $(lohko); pnpm run build

watch:
	(cd $(theme) && pnpm run watch) & (cd $(lohko) && pnpm run watch); wait

clean:
	rm -rf $(theme)/dist
	rm -rf $(theme)/node_modules
	rm -rf $(lohko)/build
	rm -rf $(lohko)/node_modules
	rm -rf node_modules
	rm -rf vendor
