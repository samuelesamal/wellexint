# Wellex Interiors website

Laravel 12 site for Wellex Interiors Ltd (PHP 8.2+, no database or Node build needed).

## Run locally

- **XAMPP:** open http://localhost/wellex (the root `.htaccess` + `index.php` forward into `public/`).
- **Artisan:** `php artisan serve`, then open http://127.0.0.1:8000.

First time after cloning: `composer install`, `cp .env.example .env`, `php artisan key:generate`.

## Where things live

| What | Where |
| --- | --- |
| Company details, menu, social links, **all service pages** | `config/site.php` |
| Routes | `routes/web.php` |
| Shared layout, header, footer, page banner, call-to-action | `resources/views/layouts`, `resources/views/partials` |
| Pages | `resources/views/pages`, `resources/views/services` |
| CSS, JS, images | `public/assets` |
| Design source files (.ai/.psd, not served) | `design/` |

To add a service, add an entry under `services` in `config/site.php`; it is served at `/services/{key}`.

## Contact form

Posts to `/contact` and is emailed to `CONTACT_RECIPIENT` (or the email in `config/site.php`).
Set the `MAIL_*` values in `.env` to a real mail server; by default (`MAIL_MAILER=log`) messages are written to `storage/logs/laravel.log`.

## Deploying

Point the web server's document root at `public/`. Run `php artisan config:cache route:cache view:cache` after each deploy.
