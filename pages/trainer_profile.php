<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: /pages/trainer/trainer_profile.php' . ($query !== '' ? '?' . $query : ''));
exit;
