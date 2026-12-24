#!/bin/bash

set -euo pipefail

BIN=$(dirname "$0")
export BIN

PLUGIN_VERSION=$1

for version in 6.2 latest; do
	"$BIN/run.sh" "$version" "$PLUGIN_VERSION"
done
