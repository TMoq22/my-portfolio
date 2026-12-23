<?php
// html/index.php
ini_set('display_errors', '0');
ini_set('display_startup_errors', '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

require __DIR__ . '/../bootstrap.php';

$router = new Router();

// Pages statiques
$router->get('/', fn() => (new PageController($pdo))->home());
$router->get('/a-propos', fn() => (new PageController($pdo))->about());
$router->get('/mentions-legales', fn() => (new PageController($pdo))->legal());

// Tes autres routes (ex: Projets)
$router->get('/projets', fn() => (new ProjectController($pdo))->index());
$router->get('/projets/{slug}', fn($slug) => (new ProjectController($pdo))->details($slug));

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);

//$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);