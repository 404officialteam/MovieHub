<?php
require_once BASE_PATH . '/app/models/Movie.php';
require_once BASE_PATH . '/app/models/Category.php';

class SearchController {
    public function index() {
        $movieModel = new Movie();
        $categoryModel = new Category();

        $query = isset($_GET['q']) ? trim($_GET['q']) : '';
        $genre = isset($_GET['genre']) ? trim($_GET['genre']) : '';
        $year = isset($_GET['year']) ? trim($_GET['year']) : '';
        $country = isset($_GET['country']) ? trim($_GET['country']) : '';
        $language = isset($_GET['language']) ? trim($_GET['language']) : '';

        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 24;
        $offset = ($page - 1) * $limit;

        $movies = $movieModel->search($query, $genre, $year, $country, $language, $limit, $offset);
        $categories = $categoryModel->getAll();

        require_once BASE_PATH . '/pages/search.php';
    }
}
