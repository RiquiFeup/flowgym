<?php

declare(strict_types=1);

class Session
{
    public function __construct()
    {
        session_start();
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getName(): string
    {
        return $_SESSION['name'] ?? '';
    }

    public function getCsrf(): string
    {
        return $_SESSION['csrf'] ?? '';
    }

    public function getMessages(): array
    {
        $messages = $_SESSION['messages'] ?? [];
        unset($_SESSION['messages']);
        return $messages;
    }
}
