<?php
// database/init.php

require __DIR__ . '/../config/database.php';

$schema = file_get_contents(__DIR__ . '/schema.sql');
$pdo->exec($schema);
echo "Tables créées avec succès.\n";

if (file_exists(__DIR__ . '/seed.sql')) {
    $seed = file_get_contents(__DIR__ . '/seed.sql');
    $pdo->exec($seed);
    echo "Données de test insérées.\n";
}