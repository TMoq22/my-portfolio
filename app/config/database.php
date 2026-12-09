<?php
// config/database.php

function createPdo(): PDO
{
    $dbPath = getenv('DB_PATH') ?: __DIR__ . '/../database/portfolio.sqlite';
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    return $pdo;
}