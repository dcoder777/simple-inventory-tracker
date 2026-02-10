<?php
// Application configuration for shared hosting deployment.
define('APP_NAME', 'Simple Inventory Tracker');
define('BASE_URL', '/');
define('TIMEZONE', 'UTC');

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'simple_inventory_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SESSION_NAME', 'sit_session');
define('DEFAULT_CURRENCY', '$');

date_default_timezone_set(TIMEZONE);
