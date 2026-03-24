# MensalPay

Web system for subscription and billing management, built with Laravel (API) and Vue 3 (SPA).

## Technologies

- PHP 8.2+
- Laravel 12
- Laravel Sanctum (authentication)
- Spatie Laravel Permission (roles and permissions)
- Laravel Telescope
- Vue 3 + Vue Router + Pinia
- Vite + Tailwind CSS

## Requirements

- PHP 8.2 or higher
- Composer
- Node.js 20+ and npm
- Laravel-compatible database (MySQL/MariaDB recommended)

## Installation

1. Clone the repository and enter the project folder.
2. Install PHP dependencies:

```bash
composer install
```

3. Create the environment file:

```bash
cp .env.example .env
```

4. Configure `.env` variables (especially database settings and APP_URL).
5. Generate the application key:

```bash
php artisan key:generate
```

6. Run migrations and seeders (if needed):

```bash
php artisan migrate
php artisan db:seed
```

7. Install front-end dependencies:

```bash
npm install
```

## Running in Development

Recommended approach (starts API, queue, logs, and Vite together):

```bash
composer run dev
```

Manual alternative:

```bash
php artisan serve
php artisan queue:listen --tries=1 --timeout=0
npm run dev
```

## Production Build

```bash
npm run build
```

## Tests

```bash
composer test
```

or

```bash
php artisan test
```

## Architecture

The project follows a layered architecture:

- `app/Http/Controllers`: HTTP entrypoints (API)
- `app/Services`: business rules
- `app/Repositories`: data access
- `app/Models`: Eloquent entities

It also uses helpers in `app/Support/helpers.php` and enums in `app/Enum`.

## Main Modules

- Authentication (`/api/login`, `/api/logout`, `/api/user`)
- Partners (`/api/partners`)
- Charges (`/api/charges`)
- Settings (`/api/settings`)
- Users and roles (`/api/users`, `/api/roles`)

Protected routes use `auth:sanctum`.

## Routes

- API: `routes/api.php`
- Front-end SPA (fallback): `routes/web.php`

## Useful Commands

```bash
php artisan migrate:fresh --seed
php artisan config:clear
php artisan route:list
php artisan telescope:install
```

## Notes

- The front-end runs as an SPA with fallback to the `vue-app` view.
- Ensure write permissions for `storage` and `bootstrap/cache` on Linux environments.

## License

This project is private (internal use). Define the license according to your team's policy.
