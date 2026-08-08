<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/database.php';
require_once __DIR__ . '/../app/models/Movie.php';

header('Content-Type: application/json');

$query = isset($_GET['q']) ? trim($_GET['q']) : '';
if (empty($query)) {
    echo json_encode([]);
    exit();
}

$movieModel = new Movie();
$results = $movieModel->search($query, '', '', '', '', 8);

$response = [];
foreach ($results as $m) {
    $response[] = [
        'id' => $m['id'],
        'title' => $m['title'],
        'slug' => $m['slug'],
        'poster' => $m['poster'],
        'year' => $m['year'],
        'quality' => $m['quality'],
        'rating' => $m['rating']
    ];
}

echo json_encode($response);
