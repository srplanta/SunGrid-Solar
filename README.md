# SunGrid-Solar
- Sample project, all data is made up.
- Customer service portal: sign-up, service requests and status tracking.

SunGrid Solar lacks tracking for phone/WhatsApp support requests. Ezitech's web team is building a sample portfolio portal where customers sign up, log in, submit fault photos, and track request statuses, while staff view all tickets in one list. All customer details and photos are generated sample data, unconnected to live systems.

## Setup
1. Start Apache and MySQL in XAMPP.
2. Copy `src/config.example.php` to `src/config.php` and enter your database details.
3. In phpMyAdmin, import `sql/schema.sql`.
4. From the project folder, run the seed script:
   `php scripts/seed.php`
   (on Windows you may need `& "C:\xampp\php\php.exe" scripts/seed.php`)

Test accounts (local use only), password `Test@1234`:
- Staff: `admin`
- Customer: `customer1@example.com`

## Folder structure
- `public/` website pages
- `src/` database connection and config (db.php, config.example.php)
- `sql/` database schema (schema.sql)
- `scripts/` seed script (seed.php)
