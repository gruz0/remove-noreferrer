#!/bin/bash
set -euo pipefail

echo "Waiting for database..."

until docker compose -f ./tests/docker-compose.yml exec -T db mysqladmin ping --host=127.0.0.1 --user=wordpress --password=wordpress --silent; do
	sleep 1
done

echo "Database started"
