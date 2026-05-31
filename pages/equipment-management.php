<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/admin/equipment-management.php' . ($query !== '' ? '?' . $query : ''));
exit;
