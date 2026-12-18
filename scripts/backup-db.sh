#!/bin/sh
set -eu

cd "$(dirname "$0")/.."

mkdir -p database/backups

timestamp="$(date +%Y%m%d-%H%M%S)"
output="database/backups/herramientasya-${timestamp}.dump"

docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" -d "$POSTGRES_DB" --format=custom' > "$output"

printf 'Backup created: %s\n' "$output"
