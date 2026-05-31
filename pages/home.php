<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/public/home.php' . ($query !== '' ? '?' . $query : ''));
exit;
