<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../app/models/Comment.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/index.php?page=login');
        exit();
    }

    $movieId = (int)($_POST['movie_id'] ?? 0);
    $commentText = sanitize($_POST['comment'] ?? '');

    if ($movieId > 0 && !empty($commentText)) {
        $commentModel = new Comment();
        $commentModel->create($movieId, $_SESSION['user_id'], $commentText);
    }

    // Redirect back to referring page or movie details
    $referer = $_SERVER['HTTP_REFERER'] ?? (SITE_URL . '/index.php');
    header('Location: ' . $referer);
    exit();
}
