<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/public/trainers.php' . ($query !== '' ? '?' . $query : ''));
exit;
