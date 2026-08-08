<?php
define('MOVIEHUB_EXEC', true);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/app/middleware/Auth.php';
require_once __DIR__ . '/app/middleware/Admin.php';

// Route Dispatcher
$page = isset($_GET['page']) ? sanitize($_GET['page']) : 'home';

switch ($page) {
    case 'home':
        require_once __DIR__ . '/app/controllers/HomeController.php';
        (new HomeController())->index();
        break;

    case 'movie':
        $slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
        require_once __DIR__ . '/app/controllers/MovieController.php';
        (new MovieController())->show($slug);
        break;

    case 'watch':
        $slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
        $ep = isset($_GET['ep']) ? (int)$_GET['ep'] : 1;
        require_once __DIR__ . '/app/controllers/MovieController.php';
        (new MovieController())->watch($slug, $ep);
        break;

    case 'category':
        $slug = isset($_GET['slug']) ? sanitize($_GET['slug']) : '';
        require_once __DIR__ . '/app/controllers/CategoryController.php';
        (new CategoryController())->show($slug);
        break;

    case 'search':
        require_once __DIR__ . '/app/controllers/SearchController.php';
        (new SearchController())->index();
        break;

    case 'login':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->login();
        break;

    case 'register':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->register();
        break;

    case 'logout':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->logout();
        break;

    case 'profile':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->profile();
        break;

    case 'favorites':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->favorites();
        break;

    case 'history':
        require_once __DIR__ . '/app/controllers/UserController.php';
        (new UserController())->history();
        break;

    // Admin Panel Routes
    case 'admin-dashboard':
        require_once __DIR__ . '/app/controllers/AdminController.php';
        (new AdminController())->dashboard();
        break;

    case 'admin-movies':
        require_once __DIR__ . '/app/controllers/AdminController.php';
        (new AdminController())->moviesList();
        break;

    case 'admin-movie-add':
        require_once __DIR__ . '/app/controllers/AdminController.php';
        (new AdminController())->movieAdd();
        break;

    case 'admin-movie-edit':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        require_once __DIR__ . '/app/controllers/AdminController.php';
        (new AdminController())->movieEdit($id);
        break;

    case 'admin-movie-delete':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        require_once __DIR__ . '/app/controllers/AdminController.php';
        (new AdminController())->movieDelete($id);
        break;

    default:
        header("HTTP/1.0 404 Not Found");
        require_once __DIR__ . '/includes/header.php';
        echo "<div style='text-align:center; padding:5rem 2rem;'><h1>404 Page Not Found</h1><p><a href='" . SITE_URL . "' class='btn btn-primary' style='margin-top:1rem;'>Return Home</a></p></div>";
        require_once __DIR__ . '/includes/footer.php';
        break;
}
