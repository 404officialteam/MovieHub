<?php
require_once BASE_PATH . '/app/models/Category.php';
require_once BASE_PATH . '/app/models/Movie.php';

class CategoryController {
    public function show($slug) {
        $categoryModel = new Category();
        $movieModel = new Movie();

        $category = $categoryModel->getBySlug($slug);
        if (!$category) {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>Category Not Found</h1>";
            exit();
        }

        $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
        $limit = 18;
        $offset = ($page - 1) * $limit;

        $movies = $movieModel->getByCategorySlug($slug, $limit, $offset);
        $categories = $categoryModel->getAll();

        require_once BASE_PATH . '/pages/category.php';
    }
}
