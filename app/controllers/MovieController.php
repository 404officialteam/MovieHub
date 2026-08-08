<?php
require_once BASE_PATH . '/app/models/Movie.php';
require_once BASE_PATH . '/app/models/Episode.php';
require_once BASE_PATH . '/app/models/Comment.php';
require_once BASE_PATH . '/app/models/User.php';

class MovieController {
    public function show($slug) {
        $movieModel = new Movie();
        $episodeModel = new Episode();
        $commentModel = new Comment();
        $userModel = new User();

        $movie = $movieModel->getBySlug($slug);
        if (!$movie) {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Movie Not Found</h1>";
            exit();
        }

        $categories = $movieModel->getCategories($movie['id']);
        $episodes = $episodeModel->getByMovieId($movie['id']);
        $comments = $commentModel->getByMovieId($movie['id']);
        $relatedMovies = $movieModel->getRelated($movie['id'], 6);

        $isFavorite = false;
        if (isLoggedIn()) {
            $isFavorite = $userModel->isFavorite($_SESSION['user_id'], $movie['id']);
        }

        require_once BASE_PATH . '/pages/movie.php';
    }

    public function watch($slug, $ep = 1) {
        $movieModel = new Movie();
        $episodeModel = new Episode();
        $commentModel = new Comment();
        $userModel = new User();

        $movie = $movieModel->getBySlug($slug);
        if (!$movie) {
            header("HTTP/1.0 404 Not Found");
            echo "<h1>404 Movie Not Found</h1>";
            exit();
        }

        // Increment view count
        $movieModel->incrementViews($movie['id']);

        // Log watch history if logged in
        if (isLoggedIn()) {
            $userModel->addWatchHistory($_SESSION['user_id'], $movie['id']);
        }

        $episodes = $episodeModel->getByMovieId($movie['id']);
        $currentEpisode = null;
        if (!empty($episodes)) {
            foreach ($episodes as $e) {
                if ($e['episode'] == $ep) {
                    $currentEpisode = $e;
                    break;
                }
            }
            if (!$currentEpisode) {
                $currentEpisode = $episodes[0];
            }
        }

        $activeEmbedUrl = $currentEpisode ? $currentEpisode['embed_url'] : $movie['embed_url'];
        $categories = $movieModel->getCategories($movie['id']);
        $comments = $commentModel->getByMovieId($movie['id']);
        $relatedMovies = $movieModel->getRelated($movie['id'], 6);

        $isFavorite = false;
        if (isLoggedIn()) {
            $isFavorite = $userModel->isFavorite($_SESSION['user_id'], $movie['id']);
        }

        require_once BASE_PATH . '/pages/watch.php';
    }
}
