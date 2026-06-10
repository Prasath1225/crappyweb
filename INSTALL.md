# CrappyWeb — Installation Guide

## Requirements

- **Docker Desktop** 4.x+ (includes Docker Compose v2)
- Supports: Windows 10/11, macOS (Intel + Apple Silicon), Linux
- Ports 8080 and 3306 available on your local machine

---

## Quick Start

```bash
git clone https://github.com/your-org/crappyweb.git
cd crappyweb
cp .env.example .env
docker compose up --build
```

Open http://localhost:8080

---

## What Happens on First Start

1. Docker builds the PHP 8.2-FPM image (installs Composer deps, npm deps, builds Vite assets)
2. MySQL 8.0 starts and passes its health check
3. The PHP entrypoint runs:
   - `php artisan key:generate` (if no key set)
   - `php artisan migrate --force`
   - `php artisan db:seed --force`
   - Config/route/view cache
4. Nginx starts and serves the application at port 8080

Total time: ~60–90 seconds on first build, ~10 seconds on subsequent starts.

---

## Stopping & Restarting

```bash
# Stop (preserves data)
docker compose down

# Restart
docker compose up

# Destroy all data (clean start)
docker compose down -v
docker compose up --build
```

---

## Resetting Lab Data

If a challenge has corrupted the database:

**Option 1 — Admin UI:**
1. Log in as `admin@helpdesk.local`
2. Go to Admin → Reset Lab
3. Type `RESET` and confirm

**Option 2 — CLI:**
```bash
docker compose exec app php artisan db:seed --force
```

---

## Ports

| Port | Service |
|------|---------|
| 8080 | Web application (Nginx → PHP-FPM) |
| 3306 | MySQL (for direct DB access with a client like TablePlus) |

The internal mock services (`internal-api`, `metadata.internal`) are Docker-internal only — no external port.

---

## Connecting to MySQL Directly

```
Host:     localhost
Port:     3306
Database: crappyweb
Username: crappyweb
Password: crappyweb_pass
```

---

## Changing Ports

Edit `docker-compose.yml` to change the host-side port binding:

```yaml
webserver:
  ports:
    - "9090:80"  # Change 8080 to 9090 (or any available port)
```

---

## Apple Silicon (M1/M2/M3)

The Docker images used (`php:8.2-fpm`, `nginx:1.25-alpine`, `mysql:8.0`) support both `linux/amd64` and `linux/arm64`. No special configuration needed — Docker Desktop on Apple Silicon handles the translation automatically.

---

## Troubleshooting

**Port 8080 already in use:**
```bash
# Find what's using it
netstat -an | grep 8080   # Windows PowerShell
lsof -i :8080             # macOS/Linux
# Then change the port in docker-compose.yml
```

**MySQL health check failing:**
The app container waits for MySQL to be healthy (up to 50 seconds). If it keeps failing:
```bash
docker compose logs db
```

**Blank page / 500 error:**
```bash
docker compose exec app php artisan config:clear
docker compose exec app php artisan cache:clear
docker compose logs app
```

**Permission errors on storage:**
```bash
docker compose exec app chmod -R 775 /var/www/storage /var/www/bootstrap/cache
docker compose exec app chown -R www-data:www-data /var/www/storage
```

---

## Development Mode

To run with hot-reloading (Vite dev server):

```bash
# Start the containers
docker compose up

# In a separate terminal, on your host machine (requires Node 20+):
npm install
npm run dev
```

Update `config/app.php` `APP_ENV=local` to skip asset caching.

---

## Environment Variables

Key variables in `.env`:

| Variable | Default | Description |
|----------|---------|-------------|
| `APP_DEBUG` | `true` | Keep `true` in dev (needed for A05 challenge) |
| `APP_URL` | `http://localhost:8080` | Change if using a different port |
| `SSRF_INTERNAL_API_URL` | `http://internal-api` | Fake internal API for SSRF lab |
| `SSRF_METADATA_URL` | `http://metadata.internal` | Fake metadata for SSRF lab |
| `ADMIN_EMAIL` | `admin@helpdesk.local` | Admin account email |
| `ADMIN_PASSWORD` | `Admin@CrappyWeb1` | Admin account password |
