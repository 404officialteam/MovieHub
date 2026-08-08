<?php
require_once BASE_PATH . '/app/models/Movie.php';
require_once BASE_PATH . '/app/models/Category.php';

class HomeController {
    public function index() {
        $movieModel = new Movie();
        $categoryModel = new Category();

        $featured = $movieModel->getFeatured();
        $trending = $movieModel->getTrending(10);
        $latest = $movieModel->getAll(12);
        $topRated = $movieModel->getTopRated(10);
        $categories = $categoryModel->getAll();

        // Categorized collections
        $actionMovies = $movieModel->getByCategorySlug('action', 6);
        $comedyMovies = $movieModel->getByCategorySlug('comedy', 6);
        $horrorMovies = $movieModel->getByCategorySlug('horror', 6);
        $animeMovies = $movieModel->getByCategorySlug('anime', 6);
        $tvSeries = $movieModel->getByCategorySlug('tv-series', 6);

        require_once BASE_PATH . '/pages/home.php';
    }
}
