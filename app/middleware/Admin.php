<?php
require_once BASE_PATH . '/includes/functions.php';

class AdminMiddleware {
    public static function check() {
        if (!isAdmin()) {
            $_SESSION['flash_error'] = 'Access denied. Administrator privileges required.';
            header('Location: ' . SITE_URL . '/index.php?page=home');
            exit();
        }
    }
}
