<?php
// bootstrap.php

session_start();

spl_autoload_register(function (string $class): void {
    
    foreach (['controllers', 'models', 'core'] as $dir) {
        
        $file = __DIR__ . "/$dir/$class.php";
        
        if (is_file($file)) {
            require $file;
            return;
        }
    }
});

require __DIR__ . '/config/database.php';

require __DIR__ . '/core/View.php';

$pdo = createPdo();