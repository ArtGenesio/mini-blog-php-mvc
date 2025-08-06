<?php
session_start();

require_once __DIR__ . '/core/Database.php';
require_once __DIR__ . '/core/Router.php';
require_once __DIR__ . '/core/View.php';
require_once __DIR__ . '/../src/Controller/BlogController.php';
require_once __DIR__ . '/../src/Controller/AuthController.php';
require_once __DIR__ . '/../src/Model/Post.php';
require_once __DIR__ . '/../src/Model/User.php';

use Core\Router;
use App\Controller\BlogController;
use App\Controller\AuthController;

$blog = new BlogController();
$auth = new AuthController();

$router = new Router();

// GET routes
$router->get('index', [$blog, 'index']);
$router->get('login', [$auth, 'login']);
$router->get('logout', [$auth, 'logout']);
$router->get('create', [$blog, 'create']);
$router->get('delete', fn() => $blog->delete((int)($_GET['id'] ?? 0)));

// POST routes
$router->post('store', [$blog, 'store']);
$router->post('login', [$auth, 'login']);
$router->post('delete', fn() => $blog->delete((int)($_POST['deleteId'] ?? 0)));
$router->dispatch($_GET['action'] ?? 'index');

?>