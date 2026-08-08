<?php
require_once BASE_PATH . '/app/middleware/Admin.php';
require_once BASE_PATH . '/app/models/Movie.php';
require_once BASE_PATH . '/app/models/Category.php';
require_once BASE_PATH . '/app/models/User.php';
require_once BASE_PATH . '/app/models/Comment.php';
require_once BASE_PATH . '/app/models/Episode.php';

class AdminController {
    public function __construct() {
        AdminMiddleware::check();
    }

    public function dashboard() {
        $movieModel = new Movie();
        $userModel = new User();
        $commentModel = new Comment();

        $stats = [
            'total_movies' => $movieModel->getTotalCount(),
            'total_views' => $movieModel->getTotalViews(),
            'total_users' => $userModel->getTotalCount(),
            'total_comments' => $commentModel->getTotalCount()
        ];

        $recentMovies = $movieModel->getAll(5);
        $recentComments = $commentModel->getAll();

        require_once BASE_PATH . '/admin/dashboard.php';
    }

    public function moviesList() {
        $movieModel = new Movie();
        $movies = $movieModel->getAll(100);
        require_once BASE_PATH . '/admin/movies/list.php';
    }

    public function movieAdd() {
        $categoryModel = new Category();
        $categories = $categoryModel->getAll();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $movieModel = new Movie();
            $title = sanitize($_POST['title'] ?? '');
            $slug = slugify($_POST['slug'] ?? $title);
            
            $data = [
                'title' => $title,
                'slug' => $slug,
                'description' => sanitize($_POST['description'] ?? ''),
                'poster' => sanitize($_POST['poster'] ?? ''),
                'banner' => sanitize($_POST['banner'] ?? ''),
                'year' => (int)($_POST['year'] ?? date('Y')),
                'country' => sanitize($_POST['country'] ?? ''),
                'language' => sanitize($_POST['language'] ?? ''),
                'duration' => sanitize($_POST['duration'] ?? ''),
                'quality' => sanitize($_POST['quality'] ?? 'HD'),
                'rating' => (float)($_POST['rating'] ?? 0.0),
                'embed_url' => trim($_POST['embed_url'] ?? ''),
                'trailer_url' => trim($_POST['trailer_url'] ?? ''),
                'status' => $_POST['status'] ?? 'published'
            ];

            $movieId = $movieModel->create($data);
            if ($movieId) {
                if (isset($_POST['categories']) && is_array($_POST['categories'])) {
                    $movieModel->setCategories($movieId, $_POST['categories']);
                }
                header('Location: ' . SITE_URL . '/index.php?page=admin-movies');
                exit();
            } else {
                $error = 'Failed to create movie record.';
            }
        }

        require_once BASE_PATH . '/admin/movies/add.php';
    }

    public function movieEdit($id) {
        $movieModel = new Movie();
        $categoryModel = new Category();
        $movie = $movieModel->getById($id);

        if (!$movie) {
            header('Location: ' . SITE_URL . '/index.php?page=admin-movies');
            exit();
        }

        $categories = $categoryModel->getAll();
        $selectedCategories = array_column($movieModel->getCategories($id), 'id');
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = sanitize($_POST['title'] ?? '');
            $slug = slugify($_POST['slug'] ?? $title);
            
            $data = [
                'title' => $title,
                'slug' => $slug,
                'description' => sanitize($_POST['description'] ?? ''),
                'poster' => sanitize($_POST['poster'] ?? ''),
                'banner' => sanitize($_POST['banner'] ?? ''),
                'year' => (int)($_POST['year'] ?? date('Y')),
                'country' => sanitize($_POST['country'] ?? ''),
                'language' => sanitize($_POST['language'] ?? ''),
                'duration' => sanitize($_POST['duration'] ?? ''),
                'quality' => sanitize($_POST['quality'] ?? 'HD'),
                'rating' => (float)($_POST['rating'] ?? 0.0),
                'embed_url' => trim($_POST['embed_url'] ?? ''),
                'trailer_url' => trim($_POST['trailer_url'] ?? ''),
                'status' => $_POST['status'] ?? 'published'
            ];

            if ($movieModel->update($id, $data)) {
                $categoryIds = $_POST['categories'] ?? [];
                $movieModel->setCategories($id, $categoryIds);
                header('Location: ' . SITE_URL . '/index.php?page=admin-movies');
                exit();
            } else {
                $error = 'Failed to update movie.';
            }
        }

        require_once BASE_PATH . '/admin/movies/edit.php';
    }

    public function movieDelete($id) {
        $movieModel = new Movie();
        $movieModel->delete($id);
        header('Location: ' . SITE_URL . '/index.php?page=admin-movies');
        exit();
    }
}
