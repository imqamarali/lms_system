# School Management System (LMS)

Yii 2 (basic template) application: PHP 8, MySQL 8, Ace Admin theme. Multi-role school ERP covering academics, students, fees, HR and payroll, examinations, syllabus, online classes, online payments, CRM, recruitment, noticeboard, chat and reports.

## Setup

1. `composer install`
2. Copy `config/secrets.example.php` to `config/secrets.php` and fill it in. `cookieValidationKey` must not be empty.
3. Copy `settings.example.php` to `settings.php`.
4. Create a database named `webixpkc_lms_system` (or edit `config/db.php`), then import `database/schema.sql` followed by `database/seed.sql`.
5. Make `runtime/`, `web/assets/` and the upload folders under `web/` writable.
6. Open `web/index.php` and sign in as `admin` / `change-me`. Change the password immediately.

Payment, WhatsApp, SMS, SMTP and Facebook keys are stored per school in the `api_settings` table and are entered in System Settings.

## Layout

| Path | Contents |
| --- | --- |
| `controllers/` | One controller per module; most SQL lives here |
| `components/` | `Components` (session, school, logging), `Permissions` (menus, route access), `ExaminationService`, `MetaLeadsService` |
| `models/` | Login and user models only |
| `views/` | One folder per module |
| `database/` | Current schema and seed data |
| `DB/`, `migrations/`, `sql/` | Historical SQL scripts and notes |
| `cron/` | Monthly fee generation and overdue marking |
| `web/` | Public entry point, static assets, uploads |
| `mobile_app/` | Flutter WebView wrapper for the student portal |
