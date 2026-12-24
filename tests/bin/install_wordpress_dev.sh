#!/bin/bash
#
# Downloads a WordPress release and its PHPUnit test library.
#
# Usage: tests/bin/install_wordpress_dev.sh [version], for example 7.2 or 6.7.1

set -euo pipefail

WP_VERSION=${1:-latest}
TARGET_DIR=./tests/wordpress-dev

if [ "$WP_VERSION" == "latest" ]; then
	WP_VERSION=$(curl -fsSL "https://api.wordpress.org/core/version-check/1.7/" | grep -oE '"version":"[0-9.]+"' | head -n 1 | grep -oE '[0-9.]+')
fi

echo "Installing WordPress $WP_VERSION"

rm -rf "${TARGET_DIR:?}"
mkdir -p "$TARGET_DIR"

curl -fsSL "https://wordpress.org/wordpress-$WP_VERSION.tar.gz" | tar xz -C "$TARGET_DIR"

TESTS_URL="https://develop.svn.wordpress.org/tags/$WP_VERSION"

svn export -q "$TESTS_URL/tests/phpunit/includes" "$TARGET_DIR/includes"
svn export -q "$TESTS_URL/tests/phpunit/data" "$TARGET_DIR/data"

svn cat "$TESTS_URL/wp-tests-config-sample.php" |
	sed -e "s#dirname( __FILE__ ) . '/src/'#__DIR__ . '/wordpress/'#" \
		-e "s/youremptytestdbnamehere/${DB_NAME:-wordpress}/" \
		-e "s/yourusernamehere/${DB_USER:-wordpress}/" \
		-e "s/yourpasswordhere/${DB_PASSWORD:-wordpress}/" \
		-e "s/'localhost'/'${DB_HOST:-127.0.0.1:3307}'/" \
		>"$TARGET_DIR/wp-tests-config.php"
