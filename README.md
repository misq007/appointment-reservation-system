# Appointments Reservation System

A system for booking and managing client appointments. Appointments can be created, viewed, edited, and cancelled through a web interface, and each booking automatically sends the client a confirmation by email or SMS. The same data is exposed through a versioned REST API.

**Built with:** Laravel 13 · MySQL · Blade + Bootstrap · [Pest](https://pestphp.com/) for testing.

## Installation Instructions

**Requirements:** PHP 8.3+, Composer, and a MySQL database.

> Create the MySQL database (default name `appointment_reservation_system`) and adjust the `DB_*` values in `.env` before the migrations run — otherwise use the manual steps below so you can edit `.env` first.

```sql
CREATE DATABASE IF NOT EXISTS `appointment_reservation_system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

```bash
composer install           # install PHP dependencies
cp .env.example .env       # create the environment file
php artisan key:generate   # generate the application key
php artisan migrate        # create the database schema
```

### Sample data (development only)

To populate the database with sample clients and appointments for local testing:

```bash
php artisan db:seed
```

This runs `DatabaseSeeder`, creating 10 clients each with 1–4 upcoming appointments. To wipe and reseed from scratch, use `php artisan migrate:fresh --seed`.

> **Development only** — the seeder inserts fake data and should never be run against a production database.

### Environment variables (local)

After copying `.env.example` to `.env`, set these values for local development:

```dotenv
APP_ENV=local
APP_DEBUG=true
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=appointment_reservation_system
DB_USERNAME=root
DB_PASSWORD=

# Runs jobs inline — no queue worker needed locally
QUEUE_CONNECTION=sync

# Rebuilds the Swagger docs on every request
L5_SWAGGER_GENERATE_ALWAYS=true
```

### Local development

Serve the app, queue worker, logs, and Vite together with:

```bash
composer dev
```

## Queue Worker (Development)

`.env.example` ships with `QUEUE_CONNECTION=sync`, which processes jobs inline — no worker needed. To test real queued behaviour locally, switch to the database driver and run a worker:

1. Set `QUEUE_CONNECTION=database` in your `.env`.
2. Run the worker:

```bash
php artisan queue:work database --tries=3
```

Use `queue:listen` instead if you want the worker to pick up code changes without restarting:

```bash
php artisan queue:listen database --tries=3
```

> `composer dev` already starts a `queue:listen` process alongside the web server, so no separate terminal is needed when using that command.

## Queue Worker (Production)

Appointment confirmation notifications (email and SMS) implement `ShouldQueue`, so they are dispatched to the queue and delivered by a worker rather than during the web request. This keeps booking responses fast and gives notifications automatic retries.

- **Local development:** `.env.example` ships with `QUEUE_CONNECTION=sync`, which runs notifications inline — no worker required.
- **Production:** set `QUEUE_CONNECTION=database` (the `jobs`, `job_batches`, and `failed_jobs` tables ship with the default migrations) and run a worker process. Permanently failed jobs land in `failed_jobs` and can be inspected with `php artisan queue:failed`.

### Supervisor

[Supervisor](http://supervisord.org/) keeps the worker running and restarts it if it dies. Install it (`sudo apt install supervisor`) and create `/etc/supervisor/conf.d/appointment-worker.conf`:

```ini
[program:appointment-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/appointment-reservation-system/artisan queue:work database --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/appointment-reservation-system/storage/logs/worker.log
stopwaitsecs=3600
```

Then load and start it:

```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start appointment-worker:*
```

After every deploy, tell the running workers to restart so they pick up the new code:

```bash
php artisan queue:restart
```

## API Documentation (Swagger)

The API docs are served by [l5-swagger](https://github.com/DEDOC/l5-swagger) at `/api/docs`, built from the `#[OA\*]` annotations in `app/`. The generated `storage/api-docs/api-docs.json` is **not** committed — it is a build artifact.

- **Local development:** `.env.example` ships with `L5_SWAGGER_GENERATE_ALWAYS=true`, so the docs are rebuilt on every request — no manual step needed.
- **Production:** set `L5_SWAGGER_GENERATE_ALWAYS=false` and regenerate the docs once on each deploy, otherwise `/api/documentation` will error because the JSON file is missing:

```bash
php artisan l5-swagger:generate
```

## Testing

The test suite uses [Pest](https://pestphp.com/). Run all tests with:

```bash
php artisan test
```

Useful variations:

- **Compact output:** `php artisan test --compact`
- **A single file or test by name:** `php artisan test --filter=AppointmentRateLimitTest`
- **Only the feature/unit suite:** `php artisan test tests/Feature`

Tests run against an in-memory SQLite database (configured in `phpunit.xml`), so they never touch your local data.

---

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.
