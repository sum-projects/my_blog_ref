.PHONY: up down stop restart build bash logs

up:
	docker compose up -d

down:
	docker compose down

stop:
	docker compose stop

restart:
	docker compose restart

build:
	docker compose build

bash:
	docker compose exec php bash
logs:
	docker compose logs -f
cc:
	docker compose exec php composer clear:cache
