<?php
require_once BASE_PATH . '/includes/database.php';

class Comment {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByMovieId($movieId) {
        $stmt = $this->db->prepare("
            SELECT c.*, u.username, u.avatar 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.movie_id = ? 
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    }

    public function create($movieId, $userId, $comment) {
        $stmt = $this->db->prepare("INSERT INTO comments (movie_id, user_id, comment) VALUES (?, ?, ?)");
        $stmt->execute([$movieId, $userId, $comment]);
        return $this->db->lastInsertId();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM comments WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getAll() {
        $stmt = $this->db->query("
            SELECT c.*, u.username, m.title as movie_title 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            JOIN movies m ON c.movie_id = m.id 
            ORDER BY c.created_at DESC
        ");
        return $stmt->fetchAll();
    }

    public function getTotalCount() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM comments");
        return $stmt->fetch()['total'] ?? 0;
    }
}
