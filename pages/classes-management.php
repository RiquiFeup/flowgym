<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: admin/classes-management.php' . ($query !== '' ? '?' . $query : ''));
exit;
