# AgriChain

AgriChain is a Laravel-based marketplace connecting farmers and consumers to list produce, place orders, and track produce lifecycle. The app supports admin, farmer, and consumer roles and includes products, orders, produce tracking, contact messages, and queued jobs.

## Features
- Role-based dashboards for `admin`, `farmer`, and `consumer`
- Product listing and ordering
- Produce tracking and order tracking
- Contact messages and email notifications
- Database migrations and queued jobs (local queue/DB)

## Quick start (local, XAMPP)
1. Copy `.env.example` to `.env` and set DB credentials (default expects MySQL `agrichain_db`).
2. Install PHP dependencies: `composer install`.
3. Generate app key: `php artisan key:generate`.
4. Run migrations: `php artisan migrate` (ensure MySQL is running).
5. Start local server: `php artisan serve` and open `http://127.0.0.1:8000`.

## Notes
- For local dev, `SESSION_DRIVER` and `CACHE_STORE` can be set to `file` if DB-backed sessions/cache are not required.
- Seeders and factories are available in `database/seeders` and `database/factories`.

## License
MIT
