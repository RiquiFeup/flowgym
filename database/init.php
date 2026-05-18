<?php

declare(strict_types=1);

$dbPath = __DIR__ . '/flowgym.db';
$schema = __DIR__ . '/schema.sql';
$seed   = __DIR__ . '/seed.sql';
$reset  = in_array('--reset', $argv ?? [], true);

if (file_exists($dbPath)) {
    if (!$reset) {
        echo "A base de dados já existe em {$dbPath}\n";
        echo "Para recriar: php database/init.php --reset\n";
        exit(1);
    }
    unlink($dbPath);
    echo "Base de dados anterior removida.\n";
}

$pdo = new PDO('sqlite:' . $dbPath);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->query('PRAGMA foreign_keys = ON');

$pdo->exec(file_get_contents($schema));
echo "Schema criado.\n";

$pdo->exec(file_get_contents($seed));
echo "Dados de teste inseridos.\n";

echo "\nBase de dados pronta: {$dbPath}\n";
echo "Credenciais de teste — email: miguel@email.com / password: password123\n";
