PHP = docker-compose exec php

composer:
	$(PHP) composer $(filter-out $@,$(MAKECMDGOALS))

artisan:
	$(PHP) php artisan $(filter-out $@,$(MAKECMDGOALS))

up:
	docker-compose up -d

down:
	docker-compose down

build:
	docker-compose up -d --build

bash:
	$(PHP) bash

%:
	@:
