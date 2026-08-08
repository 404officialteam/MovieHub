<?php
require_once BASE_PATH . '/includes/database.php';

class Episode {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByMovieId($movieId) {
        $stmt = $this->db->prepare("SELECT * FROM episodes WHERE movie_id = ? ORDER BY episode ASC");
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM episodes WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function create($movieId, $episodeNumber, $title, $embedUrl) {
        $stmt = $this->db->prepare("INSERT INTO episodes (movie_id, episode, title, embed_url) VALUES (?, ?, ?, ?)");
        $stmt->execute([$movieId, $episodeNumber, $title, $embedUrl]);
        return $this->db->lastInsertId();
    }

    public function update($id, $episodeNumber, $title, $embedUrl) {
        $stmt = $this->db->prepare("UPDATE episodes SET episode = ?, title = ?, embed_url = ? WHERE id = ?");
        return $stmt->execute([$episodeNumber, $title, $embedUrl, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM episodes WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
