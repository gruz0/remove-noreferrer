#!/bin/bash

set -euo pipefail

TESTS="${BIN}/../tests"

$TESTS/test-without-options.sh
$TESTS/test-widget-text.sh
$TESTS/test-widget-custom-html.sh
$TESTS/test-widget-block.sh
$TESTS/test-homepage.sh
$TESTS/test-post.sh
$TESTS/test-post-comment.sh
$TESTS/test-page.sh
$TESTS/test-page-comment.sh
$TESTS/test-uninstall-removes-plugin-options.sh
$TESTS/test-uninstall-does-not-remove-plugin-options.sh
$TESTS/test-options-must-not-be-created.sh
$TESTS/test-upgrade-plugin-from-1.2.0.sh

# NOTE: Keep this test last
$TESTS/test-debug-log.sh
