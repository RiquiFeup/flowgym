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

    public function __construct(int $id, string $name, string $username, string $email, string $password_hash, string $role, int $is_active) {
      $this->id = $id;
      $this->name = $name;
      $this->username = $username;
      $this->email = $email;
      $this->password_hash = $password_hash;
      $this->role = $role;
      $this->is_active = $is_active;
    }

    static function getUserWithPassword(PDO $db, string $identifier, string $password) : ?User {
      $stmt = $db->prepare('
        SELECT id, name, username, email, password_hash, role, is_active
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
            (int)$user['is_active']
          );
        }
      }
      
      return null;
    }
  }
