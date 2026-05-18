<?php

declare(strict_types=1);

class Session
{
    public function __construct()
    {
        session_start();

        if (!isset($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
    }

    public function isLoggedIn(): bool
    {
        return isset($_SESSION['user_id']);
    }

    public function getUserId(): ?int
    {
        return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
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

    public function addMessage(string $type, string $text): void
    {
        $_SESSION['messages'][] = [
            'type' => $type,
            'text' => $text,
        ];
    }
}
