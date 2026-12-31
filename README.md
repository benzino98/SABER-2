# Plateau State Ease of Doing Business Portal & Central GRM

A modular Laravel monolith implementing the **Plateau State Ease of Doing Business (EoDB) Portal** and **Central Grievance Redress Mechanism (GRM)** in alignment with `SABER_PRD.md`.

## Technology Stack

- **Backend:** Laravel 12.14.1 (PHP 8.4)
- **Frontend:** Blade server-rendered templates + Tailwind CSS v4 (design tokens in `resources/css/app.css`) + Alpine.js
- **Database:** MySQL 8.0+ (configured in `.env.example`; SQLite `:memory:` used for isolated PHPUnit runs)
- **Assets:** Vite
- **Queues & Scheduling:** Laravel database/Redis queue + Laravel Scheduler

## Local Development Setup

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
# Configure MySQL 8.0+ credentials in .env (DB_CONNECTION=mysql, DB_DATABASE=saber_eodb_grm, ...)
php artisan migrate
php artisan db:seed
npm run build
php artisan serve
```

> **Demo Data Notice:** `LocalDemoSeeder` only runs in `local` and `testing` environments and labels placeholder MDAs, services and users with `[DEMO]`. Never run demo seeders in production. In production, run only `php artisan db:seed --class=RolePermissionSeeder`.

## Queue & Scheduler Configuration (Production)

The Central GRM dispatches acknowledgement emails/SMS asynchronously and monitors SLA escalations hourly:

1. **Queue Worker** (run under Supervisor or systemd):
   ```bash
   php artisan queue:work --tries=3 --backoff=60
   ```
2. **Scheduler Cron** (run every minute):
   ```cron
   * * * * * cd /path/to/app && php artisan schedule:run >> /dev/null 2>&1
   ```
   This executes `php artisan grm:check-escalations` hourly.

## Storage & Private GRM Files

- Published documents are stored on the `public` disk (`storage/app/public/publications`). Run `php artisan storage:link` on deployment.
- GRM complaint attachments are stored on the private `grm_private` disk (`storage/app/private/grm`, `serve => false`), outside the public web root, and served only through `Admin\GrievanceController::downloadAttachment` after policy authorization and audit logging.

## Environment Variables

See `.env.example` for all required variables, including:
- `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`
- `APP_DISPLAY_TIMEZONE=Africa/Lagos`
- `PORTAL_DEMO_BANNER=false` (must be `false` in production)
- `GRM_MAX_ATTACHMENT_KB=5120`
- `GRM_SMS_DRIVER` (`log` for local; configure approved Nigerian SMS gateway adapter for production)
- `GRM_SMS_API_KEY`, `GRM_SMS_SENDER_ID`

## Database Backup & Restore (MySQL 8.0+)

- **Encrypted Backup:**
  ```bash
  mysqldump --single-transaction --routines --triggers -u "$DB_USERNAME" -p "$DB_DATABASE" | gzip > backup-$(date +%F).sql.gz
  ```
- **Restore & Verify:**
  ```bash
  gunzip -c backup-YYYY-MM-DD.sql.gz | mysql -u "$DB_USERNAME" -p "$DB_DATABASE"
  ```
  Test restoration on a staging database before production go-live and store backups off-server with restricted access.

## Running Automated Tests

```bash
php artisan test
```
