<?php

declare(strict_types=1);

$query = $_SERVER['QUERY_STRING'] ?? '';
header('Location: trainer/trainer_profile.php' . ($query !== '' ? '?' . $query : ''));
exit;
