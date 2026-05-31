<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: admin/account-management.php' . ($query !== '' ? '?' . $query : ''));
exit;
