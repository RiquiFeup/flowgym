<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: admin/admin-messages.php' . ($query !== '' ? '?' . $query : ''));
exit;
