<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: public/equipment.php' . ($query !== '' ? '?' . $query : ''));
exit;
