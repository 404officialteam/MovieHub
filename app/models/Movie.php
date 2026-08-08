<?php
require_once BASE_PATH . '/includes/database.php';

class Movie {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($limit = 20, $offset = 0, $orderBy = 'created_at DESC') {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE status = 'published' ORDER BY {$orderBy} LIMIT ? OFFSET ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getFeatured() {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE status = 'published' ORDER BY rating DESC, views DESC LIMIT 5");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTrending($limit = 10) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE status = 'published' ORDER BY views DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getTopRated($limit = 10) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE status = 'published' ORDER BY rating DESC LIMIT ?");
        $stmt->bindValue(1, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE slug = ? LIMIT 1");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM movies WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function getByCategorySlug($categorySlug, $limit = 20, $offset = 0) {
        $stmt = $this->db->prepare("
            SELECT m.* FROM movies m 
            JOIN movie_categories mc ON m.id = mc.movie_id 
            JOIN categories c ON mc.category_id = c.id 
            WHERE c.slug = ? AND m.status = 'published'
            ORDER BY m.created_at DESC LIMIT ? OFFSET ?
        ");
        $stmt->bindValue(1, $categorySlug, PDO::PARAM_STR);
        $stmt->bindValue(2, (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(3, (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getRelated($movieId, $limit = 6) {
        $stmt = $this->db->prepare("
            SELECT DISTINCT m.* FROM movies m 
            JOIN movie_categories mc ON m.id = mc.movie_id 
            WHERE mc.category_id IN (SELECT category_id FROM movie_categories WHERE movie_id = ?) 
            AND m.id != ? AND m.status = 'published'
            LIMIT ?
        ");
        $stmt->bindValue(1, (int)$movieId, PDO::PARAM_INT);
        $stmt->bindValue(2, (int)$movieId, PDO::PARAM_INT);
        $stmt->bindValue(3, (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function search($query, $genre = '', $year = '', $country = '', $language = '', $limit = 24, $offset = 0) {
        $sql = "SELECT DISTINCT m.* FROM movies m LEFT JOIN movie_categories mc ON m.id = mc.movie_id LEFT JOIN categories c ON mc.category_id = c.id WHERE m.status = 'published'";
        $params = [];

        if (!empty($query)) {
            $sql .= " AND (m.title LIKE ? OR m.description LIKE ?)";
            $params[] = '%' . $query . '%';
            $params[] = '%' . $query . '%';
        }
        if (!empty($genre)) {
            $sql .= " AND c.slug = ?";
            $params[] = $genre;
        }
        if (!empty($year)) {
            $sql .= " AND m.year = ?";
            $params[] = (int)$year;
        }
        if (!empty($country)) {
            $sql .= " AND m.country LIKE ?";
            $params[] = '%' . $country . '%';
        }
        if (!empty($language)) {
            $sql .= " AND m.language LIKE ?";
            $params[] = '%' . $language . '%';
        }

        $sql .= " ORDER BY m.created_at DESC LIMIT " . (int)$limit . " OFFSET " . (int)$offset;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function incrementViews($id) {
        $stmt = $this->db->prepare("UPDATE movies SET views = views + 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO movies (title, slug, description, poster, banner, year, country, language, duration, quality, rating, embed_url, trailer_url, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['poster'],
            $data['banner'],
            $data['year'],
            $data['country'],
            $data['language'],
            $data['duration'],
            $data['quality'],
            $data['rating'],
            $data['embed_url'],
            $data['trailer_url'],
            $data['status'] ?? 'published'
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE movies SET title = ?, slug = ?, description = ?, poster = ?, banner = ?, year = ?, country = ?, language = ?, duration = ?, quality = ?, rating = ?, embed_url = ?, trailer_url = ?, status = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['description'],
            $data['poster'],
            $data['banner'],
            $data['year'],
            $data['country'],
            $data['language'],
            $data['duration'],
            $data['quality'],
            $data['rating'],
            $data['embed_url'],
            $data['trailer_url'],
            $data['status'],
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM movies WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getTotalCount() {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM movies");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function getTotalViews() {
        $stmt = $this->db->query("SELECT SUM(views) as total FROM movies");
        return $stmt->fetch()['total'] ?? 0;
    }

    public function setCategories($movieId, $categoryIds) {
        $this->db->prepare("DELETE FROM movie_categories WHERE movie_id = ?")->execute([$movieId]);
        if (!empty($categoryIds)) {
            $stmt = $this->db->prepare("INSERT INTO movie_categories (movie_id, category_id) VALUES (?, ?)");
            foreach ($categoryIds as $catId) {
                $stmt->execute([$movieId, $catId]);
            }
        }
    }

    public function getCategories($movieId) {
        $stmt = $this->db->prepare("
            SELECT c.* FROM categories c 
            JOIN movie_categories mc ON c.id = mc.category_id 
            WHERE mc.movie_id = ?
        ");
        $stmt->execute([$movieId]);
        return $stmt->fetchAll();
    }
}
