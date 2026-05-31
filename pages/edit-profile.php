<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/member/edit-profile.php' . ($query !== '' ? '?' . $query : ''));
exit;
