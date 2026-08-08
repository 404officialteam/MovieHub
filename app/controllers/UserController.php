<?php
require_once BASE_PATH . '/app/models/User.php';

class UserController {
    private $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    public function login() {
        if (isLoggedIn()) {
            header('Location: ' . SITE_URL . '/index.php?page=home');
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByUsernameOrEmail($username);
            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_avatar'] = $user['avatar'];

                header('Location: ' . SITE_URL . '/index.php?page=home');
                exit();
            } else {
                $error = 'Invalid username or password.';
            }
        }

        require_once BASE_PATH . '/pages/login.php';
    }

    public function register() {
        if (isLoggedIn()) {
            header('Location: ' . SITE_URL . '/index.php?page=home');
            exit();
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = sanitize($_POST['username'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if ($password !== $confirmPassword) {
                $error = 'Passwords do not match.';
            } else {
                $existing = $this->userModel->findByUsernameOrEmail($username);
                if ($existing) {
                    $error = 'Username or email already taken.';
                } else {
                    $userId = $this->userModel->create($username, $email, $password);
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['username'] = $username;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_role'] = 'user';
                    $_SESSION['user_avatar'] = '';

                    header('Location: ' . SITE_URL . '/index.php?page=home');
                    exit();
                }
            }
        }

        require_once BASE_PATH . '/pages/register.php';
    }

    public function logout() {
        session_destroy();
        header('Location: ' . SITE_URL . '/index.php?page=home');
        exit();
    }

    public function profile() {
        AuthMiddleware::check();
        $user = $this->userModel->findById($_SESSION['user_id']);
        $message = '';
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['update_profile'])) {
                $email = sanitize($_POST['email'] ?? '');
                $username = sanitize($_POST['username'] ?? '');
                $avatarUrl = sanitize($_POST['avatar'] ?? '');

                if ($this->userModel->updateProfile($user['id'], $username, $email, $avatarUrl)) {
                    $_SESSION['username'] = $username;
                    $_SESSION['user_email'] = $email;
                    $_SESSION['user_avatar'] = $avatarUrl;
                    $message = 'Profile updated successfully!';
                    $user = $this->userModel->findById($_SESSION['user_id']);
                } else {
                    $error = 'Failed to update profile.';
                }
            } elseif (isset($_POST['change_password'])) {
                $current = $_POST['current_password'] ?? '';
                $new = $_POST['new_password'] ?? '';

                if (password_verify($current, $user['password'])) {
                    $this->userModel->updatePassword($user['id'], $new);
                    $message = 'Password changed successfully!';
                } else {
                    $error = 'Current password is incorrect.';
                }
            }
        }

        require_once BASE_PATH . '/pages/profile.php';
    }

    public function favorites() {
        AuthMiddleware::check();
        $favorites = $this->userModel->getFavorites($_SESSION['user_id']);
        require_once BASE_PATH . '/pages/favorites.php';
    }

    public function history() {
        AuthMiddleware::check();
        $history = $this->userModel->getWatchHistory($_SESSION['user_id']);
        require_once BASE_PATH . '/pages/history.php';
    }
}
