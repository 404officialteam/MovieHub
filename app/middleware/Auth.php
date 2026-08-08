<?php
require_once BASE_PATH . '/includes/functions.php';

class AuthMiddleware {
    public static function check() {
        if (!isLoggedIn()) {
            $_SESSION['flash_error'] = 'Please log in to access this page.';
            header('Location: ' . SITE_URL . '/index.php?page=login');
            exit();
        }
    }
}
