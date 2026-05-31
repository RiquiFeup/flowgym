<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/auth/register.php' . ($query !== '' ? '?' . $query : ''));
exit;
