#!/usr/bin/env bash
#
# Updates src/Schema to the newest state of the specification.
#
# Usage: tools/schema/update.sh [--fetch]
#   --fetch   only update the schemas in tools/schema/spec, and leave the classes as they are

set -euo pipefail

cd "$(dirname "$0")/../.."

repository=${MCP_SPEC_REPOSITORY:-https://github.com/modelcontextprotocol/modelcontextprotocol.git}
temp=$(mktemp -d)
trap 'rm -rf "$temp"' EXIT

git clone --quiet --depth=1 --filter=blob:none --sparse "$repository" "$temp/spec"
git -C "$temp/spec" sparse-checkout set schema

cp -R tools/schema/spec "$temp/before"
php tools/schema/update.php "$temp/spec"

# The commit alone is no reason for a change: most commits to the specification leave the schema as it is.
if diff -r --exclude=COMMIT "$temp/before" tools/schema/spec > /dev/null; then
    echo "The schema did not change."
else
    git -C "$temp/spec" rev-parse HEAD > tools/schema/spec/COMMIT
fi

if [ "${1:-}" != --fetch ]; then
    vendor/bin/json2php generate tools/schema/spec -c tools/schema/config.php -o src/Schema
fi
