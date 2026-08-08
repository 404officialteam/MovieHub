<?php
// Prevent direct access
if (!defined('MOVIEHUB_EXEC')) {
    define('MOVIEHUB_EXEC', true);
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// System Environment & Base URLs
define('SITE_NAME', 'MovieHub');
define('SITE_URL', 'http://localhost:8000');
define('BASE_PATH', dirname(__DIR__));

// Database Configuration (Default: SQLite fallback enabled for zero-config out-of-the-box running)
define('DB_DRIVER', 'sqlite'); // Options: 'mysql' or 'sqlite'
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'moviehub');
define('DB_USER', 'root');
define('DB_PASS', '');
define('SQLITE_FILE', BASE_PATH . '/database/moviehub.sqlite');

// Upload Paths
define('UPLOAD_DIR', BASE_PATH . '/uploads');
define('UPLOAD_POSTERS', SITE_URL . '/uploads/posters');
define('UPLOAD_BANNERS', SITE_URL . '/uploads/banners');
define('UPLOAD_AVATARS', SITE_URL . '/uploads/avatars');

// Default Assets
define('DEFAULT_AVATAR', SITE_URL . '/assets/images/default-avatar.png');
define('DEFAULT_POSTER', SITE_URL . '/assets/images/default-poster.jpg');
define('DEFAULT_BANNER', SITE_URL . '/assets/images/default-banner.jpg');

// Timezone
date_default_timezone_set('UTC');
