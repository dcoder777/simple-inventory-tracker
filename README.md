# Simple Inventory Tracker

Production-ready PHP + MySQL inventory tracker for small retail businesses.

## Features
- Login/logout authentication with owner/staff roles.
- Product CRUD with SKU/category search and filtering.
- Stock IN/OUT movement logging with reason, note, and timestamp.
- Low-stock alerts on dashboard and reports.
- Daily/monthly stock movement summaries.
- CSV inventory export.
- Mobile-first responsive UI using plain HTML/CSS and minimal JavaScript.

## Folder Structure
- `config/` - app settings and DB credentials.
- `includes/` - shared PHP includes (`auth`, `db`, helpers, layout).
- `public/` - web root pages and static assets.
- `sql/` - SQL schema and default admin account.

## Setup (Shared Hosting Ready)
1. Create a MySQL database.
2. Import `sql/schema.sql` in phpMyAdmin.
3. Update `config/config.php` DB credentials and base URL.
4. Point your hosting document root to `public/`.
5. Login with:
   - Username: `admin`
   - Password: `admin1234`

## Security Notes
- Passwords are hashed with `password_hash()`.
- Prepared statements used for DB writes/reads with user input.
- Output escaped with `htmlspecialchars`.

