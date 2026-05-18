<?php

declare(strict_types=1);

class UserProfile
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $role;
    public ?string $photo;
    public ?string $phone;
    public string $created_at;
    public ?float $weight_kg;
    public ?float $height_cm;
    public ?float $body_fat_pct;
    public ?string $plan_name;
    public ?string $plan_access_level;
    public ?string $subscription_end_date;
    public ?string $subscription_status;
    public int $classes_attended;
    public int $active_bookings;
    public int $reviews_left;

    public function __construct(array $row)
    {
        $this->id                    = (int)$row['id'];
        $this->name                  = $row['name'];
        $this->username              = $row['username'];
        $this->email                 = $row['email'];
        $this->role                  = $row['role'];
        $this->photo                 = $row['photo'];
        $this->phone                 = $row['phone'];
        $this->created_at            = $row['created_at'];
        $this->weight_kg             = $row['weight_kg'] !== null ? (float)$row['weight_kg'] : null;
        $this->height_cm             = $row['height_cm'] !== null ? (float)$row['height_cm'] : null;
        $this->body_fat_pct          = $row['body_fat_pct'] !== null ? (float)$row['body_fat_pct'] : null;
        $this->plan_name             = $row['plan_name'];
        $this->plan_access_level     = $row['plan_access_level'];
        $this->subscription_end_date = $row['subscription_end_date'];
        $this->subscription_status   = $row['subscription_status'];
        $this->classes_attended      = (int)$row['classes_attended'];
        $this->active_bookings       = (int)$row['active_bookings'];
        $this->reviews_left          = (int)$row['reviews_left'];
    }

    public function getFirstName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);
        return $parts[0] ?? '';
    }

    public function getLastName(): string
    {
        $parts = preg_split('/\s+/', trim($this->name), 2);
        return $parts[1] ?? '';
    }

    public function getPlanDisplayName(): string
    {
        return $this->plan_name ?? 'No active plan';
    }

    public function getPlanTier(): string
    {
        return $this->plan_access_level !== null
            ? ucfirst($this->plan_access_level)
            : 'Member';
    }

    public function getFormattedCreatedAt(): string
    {
        return self::formatDate($this->created_at, 'F Y');
    }

    public function getFormattedSubscriptionEndDate(): string
    {
        if ($this->subscription_end_date === null) {
            return 'No renewal scheduled';
        }

        return 'Renews ' . self::formatDate($this->subscription_end_date, 'j F Y');
    }

    private static function formatDate(string $date, string $format): string
    {
        $dateTime = new DateTime($date);
        return $dateTime->format($format);
    }
}

class User
{
    public static function getPasswordHash(PDO $db, int $id): ?string
    {
        $stmt = $db->prepare('SELECT password_hash FROM users WHERE id = ? AND is_active = 1');
        $stmt->execute([$id]);

        $row = $stmt->fetch();
        return $row ? $row['password_hash'] : null;
    }

    public static function updateProfile(
        PDO $db,
        int $id,
        string $name,
        string $username,
        string $email,
        ?string $phone,
        ?string $passwordHash,
        ?string $photo
    ): void {
        $fields = [
            'name = ?',
            'username = ?',
            'email = ?',
            'phone = ?',
            'updated_at = CURRENT_TIMESTAMP',
        ];
        $values = [$name, $username, $email, $phone];

        if ($passwordHash !== null) {
            $fields[] = 'password_hash = ?';
            $values[] = $passwordHash;
        }

        if ($photo !== null) {
            $fields[] = 'photo = ?';
            $values[] = $photo;
        }

        $values[] = $id;

        $stmt = $db->prepare('UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?');
        $stmt->execute($values);
    }

    public static function updatePhysicalStats(
        PDO $db,
        int $id,
        ?float $weightKg,
        ?float $heightCm,
        ?float $bodyFatPct
    ): void {
        $stmt = $db->prepare('
            INSERT INTO physical_stats (user_id, weight_kg, height_cm, body_fat_pct, updated_at)
            VALUES (?, ?, ?, ?, CURRENT_TIMESTAMP)
            ON CONFLICT(user_id) DO UPDATE SET
                weight_kg = excluded.weight_kg,
                height_cm = excluded.height_cm,
                body_fat_pct = excluded.body_fat_pct,
                updated_at = CURRENT_TIMESTAMP
        ');
        $stmt->execute([$id, $weightKg, $heightCm, $bodyFatPct]);
    }

    public static function getProfile(PDO $db, int $id): ?UserProfile
    {
        $stmt = $db->prepare('
            SELECT
                u.id,
                u.name,
                u.username,
                u.email,
                u.role,
                u.photo,
                u.phone,
                u.created_at,
                ps.weight_kg,
                ps.height_cm,
                ps.body_fat_pct,
                mp.name AS plan_name,
                mp.access_level AS plan_access_level,
                s.end_date AS subscription_end_date,
                s.status AS subscription_status,
                COALESCE(classes.classes_attended, 0) AS classes_attended,
                COALESCE(bookings.active_bookings, 0) AS active_bookings,
                COALESCE(reviews.reviews_left, 0) AS reviews_left
            FROM users u
            LEFT JOIN physical_stats ps ON ps.user_id = u.id
            LEFT JOIN subscriptions s ON s.id = (
                SELECT id
                FROM subscriptions
                WHERE member_id = u.id
                  AND status = \'active\'
                ORDER BY end_date DESC
                LIMIT 1
            )
            LEFT JOIN membership_plans mp ON mp.id = s.membership_plan_id
            LEFT JOIN (
                SELECT ce.member_id, COUNT(*) AS classes_attended
                FROM class_enrollments ce
                JOIN class_sessions cs ON cs.id = ce.class_session_id
                WHERE ce.status = \'enrolled\'
                  AND cs.status = \'completed\'
                GROUP BY ce.member_id
            ) classes ON classes.member_id = u.id
            LEFT JOIN (
                SELECT ce.member_id, COUNT(*) AS active_bookings
                FROM class_enrollments ce
                JOIN class_sessions cs ON cs.id = ce.class_session_id
                WHERE ce.status IN (\'enrolled\', \'waitlist\')
                  AND cs.status IN (\'scheduled\', \'ongoing\')
                GROUP BY ce.member_id
            ) bookings ON bookings.member_id = u.id
            LEFT JOIN (
                SELECT member_id, COUNT(*) AS reviews_left
                FROM reviews
                GROUP BY member_id
            ) reviews ON reviews.member_id = u.id
            WHERE u.id = ?
              AND u.is_active = 1
        ');
        $stmt->execute([$id]);

        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return new UserProfile($row);
    }
}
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
