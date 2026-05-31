<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: auth/register.php' . ($query !== '' ? '?' . $query : ''));
exit;
