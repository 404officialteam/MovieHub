<?php
require_once BASE_PATH . '/includes/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function findByUsernameOrEmail($login) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$login, $login]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($username, $email, $password, $role = 'user') {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$username, $email, $hashed, $role]);
        return $this->db->lastInsertId();
    }

    public function updateProfile($id, $username, $email, $avatar = null) {
        if ($avatar) {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, email = ?, avatar = ? WHERE id = ?");
            return $stmt->execute([$username, $email, $avatar, $id]);
        } else {
            $stmt = $this->db->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
            return $stmt->execute([$username, $email, $id]);
        }
    }

    public function updatePassword($id, $newPassword) {
        $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ? WHERE id = ?");
        return $stmt->execute([$hashed, $id]);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT id, username, email, role, avatar, created_at FROM users ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }

    public function getTotalCount() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function addFavorite($userId, $movieId) {
        $stmt = $this->db->prepare("INSERT OR IGNORE INTO favorites (user_id, movie_id) VALUES (?, ?)");
        return $stmt->execute([$userId, $movieId]);
    }

    public function removeFavorite($userId, $movieId) {
        $stmt = $this->db->prepare("DELETE FROM favorites WHERE user_id = ? AND movie_id = ?");
        return $stmt->execute([$userId, $movieId]);
    }

    public function isFavorite($userId, $movieId) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as cnt FROM favorites WHERE user_id = ? AND movie_id = ?");
        $stmt->execute([$userId, $movieId]);
        return ($stmt->fetch()['cnt'] ?? 0) > 0;
    }

    public function getFavorites($userId) {
        $stmt = $this->db->prepare("
            SELECT m.* FROM movies m 
            JOIN favorites f ON m.id = f.movie_id 
            WHERE f.user_id = ? ORDER BY f.id DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function addWatchHistory($userId, $movieId) {
        // SQLite & MySQL compatible replace or insert logic
        $stmt = $this->db->prepare("DELETE FROM watch_history WHERE user_id = ? AND movie_id = ?");
        $stmt->execute([$userId, $movieId]);

        $stmt = $this->db->prepare("INSERT INTO watch_history (user_id, movie_id, watch_time) VALUES (?, ?, CURRENT_TIMESTAMP)");
        return $stmt->execute([$userId, $movieId]);
    }

    public function getWatchHistory($userId) {
        $stmt = $this->db->prepare("
            SELECT m.*, wh.watch_time FROM movies m 
            JOIN watch_history wh ON m.id = wh.movie_id 
            WHERE wh.user_id = ? ORDER BY wh.watch_time DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
}
