<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: public/plans.php' . ($query !== '' ? '?' . $query : ''));
exit;
