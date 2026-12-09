<?php
// html/index.php
require __DIR__ . '/../bootstrap.php';

$router = new Router();

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);