<?php
require_once __DIR__ . '/config.php';

function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'n-a' : $text;
}

function formatViews($views) {
    if ($views >= 1000000) {
        return round($views / 1000000, 1) . 'M';
    }
    if ($views >= 1000) {
        return round($views / 1000, 1) . 'K';
    }
    return number_format($views);
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $diff = time() - $time;
    if ($diff < 60) return 'Just now';
    if ($diff < 3600) return floor($diff / 60) . ' mins ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hours ago';
    if ($diff < 604800) return floor($diff / 86400) . ' days ago';
    return date('M j, Y', $time);
}

function getJsonLdSchema($movie) {
    $schema = [
        "@context" => "https://schema.org",
        "@type" => "Movie",
        "name" => $movie['title'],
        "description" => $movie['description'] ?? '',
        "image" => $movie['poster'] ?? '',
        "dateCreated" => $movie['year'] ?? '',
        "duration" => $movie['duration'] ?? '',
        "aggregateRating" => [
            "@type" => "AggregateRating",
            "ratingValue" => $movie['rating'] ?? 8.0,
            "bestRating" => "10",
            "worstRating" => "1",
            "ratingCount" => "150"
        ]
    ];
    return json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}

function renderOgTags($title, $description, $image, $url) {
    $html = '<meta property="og:type" content="video.movie" />' . "\n";
    $html .= '<meta property="og:title" content="' . sanitize($title) . '" />' . "\n";
    $html .= '<meta property="og:description" content="' . sanitize($description) . '" />' . "\n";
    $html .= '<meta property="og:image" content="' . sanitize($image) . '" />' . "\n";
    $html .= '<meta property="og:url" content="' . sanitize($url) . '" />' . "\n";
    $html .= '<meta name="twitter:card" content="summary_large_image" />' . "\n";
    return $html;
}

function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

function isAdmin() {
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

function currentUser() {
    if (!isLoggedIn()) return null;
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'] ?? 'User',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? 'user',
        'avatar' => $_SESSION['user_avatar'] ?? ''
    ];
}
