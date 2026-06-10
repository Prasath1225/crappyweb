#!/usr/bin/env bash
# CrappyWeb — one-command launcher
# Usage: ./start.sh

set -e

COMPOSE="docker compose"
# Fall back to docker-compose v1 if needed
if ! docker compose version &>/dev/null 2>&1; then
    COMPOSE="docker-compose"
fi

echo ""
echo "========================================"
echo "  CrappyWeb — OWASP Top 10 Lab"
echo "========================================"
echo ""

# Stop and remove any existing crappyweb containers cleanly
echo "[1/3] Stopping any existing containers..."
$COMPOSE down --remove-orphans --timeout 10 2>/dev/null || true

# Kill any leftover containers attached to our network
NETWORK="crappyweb_crappyweb_net"
STALE=$(docker network inspect "$NETWORK" --format '{{range .Containers}}{{.Name}} {{end}}' 2>/dev/null || true)
if [ -n "$STALE" ]; then
    echo "      Removing stale containers: $STALE"
    for c in $STALE; do
        docker rm -f "$c" 2>/dev/null || true
    done
fi

# Remove the network if it still exists
docker network rm "$NETWORK" 2>/dev/null || true

echo "[2/3] Building and starting containers..."
$COMPOSE up --build -d

echo "[3/3] Waiting for the app to be ready..."
ATTEMPTS=0
until curl -s -o /dev/null -w "%{http_code}" http://localhost:8080 | grep -qE "200|302"; do
    ATTEMPTS=$((ATTEMPTS + 1))
    if [ $ATTEMPTS -ge 30 ]; then
        echo ""
        echo "App is taking longer than usual — check logs with:"
        echo "  docker compose logs app"
        break
    fi
    printf "."
    sleep 3
done

echo ""
echo "========================================"
echo "  App is ready at http://localhost:8080"
echo "========================================"
echo ""
echo "  Default accounts:"
echo "  admin@helpdesk.local  /  Admin@HelpDesk1  (admin)"
echo "  alice@helpdesk.local  /  password123      (user)"
echo "  bob@helpdesk.local    /  qwerty            (user)"
echo ""
echo "  To stop:  docker compose down"
echo "  To reset: docker compose exec app php artisan db:seed --force"
echo ""
