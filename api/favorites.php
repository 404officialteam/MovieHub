<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../app/models/User.php';

header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode(['status' => 'error', 'message' => 'Please log in to add favorites.']);
    exit();
}

$movieId = (int)($_POST['movie_id'] ?? 0);
if ($movieId <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid movie ID.']);
    exit();
}

$userModel = new User();
$userId = $_SESSION['user_id'];

if ($userModel->isFavorite($userId, $movieId)) {
    $userModel->removeFavorite($userId, $movieId);
    echo json_encode(['status' => 'success', 'is_favorite' => false]);
} else {
    $userModel->addFavorite($userId, $movieId);
    echo json_encode(['status' => 'success', 'is_favorite' => true]);
}
