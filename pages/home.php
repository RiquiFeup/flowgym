<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: public/home.php' . ($query !== '' ? '?' . $query : ''));
exit;
