<?php

declare(strict_types=1);

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

class Session
{
    public function __construct()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        $this->ensureCsrf();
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

    public function getPhoto(): ?string
    {
        return $_SESSION['photo'] ?? null;
    }

    public function getRole(): string
    {
        return $_SESSION['role'] ?? '';
    }

    public function requireAdmin(): void
    {
        if ($this->getRole() !== 'admin') {
            $this->addMessage('error', 'Acesso negado: privilégios insuficientes.');
            header('Location: /pages/public/home.php');
            exit;
        }
    }

    public function getCsrf(): string
    {
        return $this->ensureCsrf();
    }

    public function ensureCsrf(): string
    {
        if (!isset($_SESSION['csrf']) || !is_string($_SESSION['csrf']) || $_SESSION['csrf'] === '') {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    public function rotateCsrf(): string
    {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }

    public function validateCsrf(string $token): bool
    {
        return hash_equals($this->getCsrf(), $token);
    }

    public function setUser(int $id, string $name, string $role, ?string $photo = null): void
    {
        $_SESSION['user_id'] = $id;
        $_SESSION['name'] = $name;
        $_SESSION['role'] = $role;
        $_SESSION['photo'] = $photo;
    }

    public function updateCurrentUser(string $name, ?string $photo): void
    {
        $_SESSION['name'] = $name;

        if ($photo !== null) {
            $_SESSION['photo'] = $photo;
        }
    }

    public function logout(): void
    {
        unset($_SESSION['user_id'], $_SESSION['name'], $_SESSION['role'], $_SESSION['photo']);
        $this->rotateCsrf();
        session_regenerate_id(true);
    }

    public function addMessage(string $type, string $text): void
    {
        if (!isset($_SESSION['messages']) || !is_array($_SESSION['messages'])) {
            $_SESSION['messages'] = [];
        }

        $_SESSION['messages'][] = [
            'type' => $type,
            'text' => $text,
        ];
    }

    public function getMessages(): array
    {
        $messages = $_SESSION['messages'] ?? [];
        unset($_SESSION['messages']);

        return is_array($messages) ? $messages : [];
    }
}
