# Heart2Heart Blood

Heart2Heart Blood is a web application for coordinating blood donation requests between donors, hospitals, and administrators. Donors can submit requests and follow their status, hospitals can review requests and publish blood-related articles, and administrators can manage hospitals and oversee requests and articles.

## Features

- Donor registration, login, profile and password management
- Donation requests with blood type, hospital, and request status
- Donor request history and inbox
- Hospital dashboards for viewing donation requests and managing blood articles
- Admin tools for managing hospitals and availability, reviewing donation requests, and moderating articles
- Hospital map views
- Password recovery using reset links or OTP

## Technology

- PHP 8.2+
- Laravel 12
- SQLite by default (other Laravel-supported database connections can be configured)
- Node.js and npm for frontend assets
- Vite and Tailwind CSS 4

## Requirements

Install PHP 8.2 or newer with the required Laravel extensions, Composer, and Node.js with npm. See the [Laravel 12 server requirements](https://laravel.com/docs/12.x/deployment#server-requirements) for PHP extension details.

## Getting started

From the project directory, run:

```bash
composer run setup
```

The setup script installs PHP and JavaScript dependencies, creates `.env` from `.env.example` if needed, generates the application key, runs database migrations, and builds frontend assets. SQLite is the default database; configure `.env` first if using another database.

Start the local development services with:

```bash
composer run dev
```

This runs the Laravel development server, queue listener, log viewer, and Vite development server. Open the URL printed by `php artisan serve` (typically `http://127.0.0.1:8000`).

### Email and password recovery

The example environment uses the `log` mailer, so outgoing email is written to the application log instead of being delivered. Configure `MAIL_MAILER` and the relevant mail server settings in `.env` to send password-reset emails and OTP messages.

## Useful commands

```bash
# Run database migrations
php artisan migrate

# Build frontend assets for production
npm run build

# Run the test suite
composer test
```

## Application structure

- `app/Http/Controllers/` — authentication, donations, hospitals, administration, and articles
- `app/Models/` — users, hospitals, donation requests, articles, and password-reset OTPs
- `routes/web.php` — web routes and access control
- `resources/views/` — Blade views for donor, admin, hospital, and authentication pages
- `database/migrations/` — database schema

## Main areas

- **Donors:** register and sign in, manage a profile, find hospitals, submit donation requests, and view request history and inbox.
- **Administrators:** manage hospitals and their donation availability, review donation requests, and approve or reject blood articles.
- **Hospitals:** sign in to review donation requests and create and manage blood articles.

## Testing

Run the PHPUnit suite with `composer test`. The test environment is configured to use an in-memory SQLite database.
