#!/bin/bash

set -euo pipefail

docker compose $COMPOSER_ARGS down
docker compose $COMPOSER_ARGS up --build -d --remove-orphans

for _ in $(seq 1 60); do
	if curl -L "$WP_HOST" --silent | grep 'Continue' > /dev/null; then
		exit 0
	fi

	sleep 1
done

echo "WordPress did not start in 60 seconds"
docker compose $COMPOSER_ARGS logs --tail 20

exit 1
