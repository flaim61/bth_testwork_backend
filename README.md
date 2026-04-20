# Catalog API (Laravel)

REST API for categories and products, Sanctum token authentication for mutations, and Inertia-powered Vue pages sourced from the sibling `bth_testwork_frontend` repository.

## Requirements

- PHP 8.2+, Composer
- PostgreSQL (see `docker-compose.yml` in the parent folder or use your own instance)
- Node.js **20.19+** (or 22.12+) and npm — required by Vite 7

## Setup

```bash
cd bth_testwork_backend
cp .env.example .env
php artisan key:generate
composer install
npm install
cd ../bth_testwork_frontend && npm install && cd ../bth_testwork_backend
```

Configure `.env` for PostgreSQL (`DB_*`). Start Postgres (optional `docker compose` file in this repository):

```bash
docker compose up -d
```

Then migrate and seed (creates `admin@example.com` / `password`):

```bash
php artisan migrate --seed
npm run build   # or npm run dev while developing
php artisan serve
```

### Development

Run the Laravel server and Vite together:

```bash
composer run dev
```

Or two terminals: `php artisan serve` and `npm run dev`.

The Vue application lives in `../bth_testwork_frontend`; install dependencies there as well so Node can resolve `@inertiajs/vue3` during bundling.

### Tests

Feature tests use SQLite in memory and require the `pdo_sqlite` PHP extension. Without it, product API tests are skipped automatically.

```bash
php artisan test
```
