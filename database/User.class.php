<?php

declare(strict_types=1);

class User {
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $password_hash;
    public string $role;
    public int $is_active;
    public ?string $photo;

    public function __construct(int $id, string $name, string $username, string $email, string $password_hash, string $role, int $is_active, ?string $photo = null) {
      $this->id = $id;
      $this->name = $name;
      $this->username = $username;
      $this->email = $email;
      $this->password_hash = $password_hash;
      $this->role = $role;
      $this->is_active = $is_active;
      $this->photo = $photo;
    }

    static function getUserWithPassword(PDO $db, string $identifier, string $password) : ?User {
      $stmt = $db->prepare('
        SELECT id, name, username, email, password_hash, role, is_active, photo
        FROM users
        WHERE (lower(email) = ? OR lower(username) = ?) AND is_active = 1
      ');

      $stmt->execute(array(strtolower($identifier), strtolower($identifier)));
  
      if ($user = $stmt->fetch()) {
        if (password_verify($password, $user['password_hash'])) {
          return new User(
            (int)$user['id'],
            $user['name'],
            $user['username'],
            $user['email'],
            $user['password_hash'],
            $user['role'],
            (int)$user['is_active'],
            $user['photo']
          );
        }
      }
      
      return null;
    }

    static function registerUser(PDO $db, string $name, string $username, string $email, string $password): int {
      $passwordHash = password_hash($password, PASSWORD_BCRYPT);

      $stmt = $db->prepare('
        INSERT INTO users (name, username, email, password_hash, role, is_active)
        VALUES (?, ?, ?, ?, ?, ?)
      ');

      $stmt->execute(array($name, $username, $email, $passwordHash, 'member', 1));

      return (int)$db->lastInsertId();
    }
  }
