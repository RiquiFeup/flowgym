<?php

declare(strict_types=1);

class UserProfile
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $role;
    public ?string $date_of_birth;
    public ?string $photo;
    public ?string $phone;
    public string $created_at;
    public ?float $weight_kg;
    public ?float $height_cm;
    public ?float $body_fat_pct;
    public ?string $physical_stats_updated_at;
    public ?string $plan_name;
    public ?string $plan_access_level;
    public ?string $subscription_end_date;
    public ?string $subscription_status;
    public int $classes_attended; 
    public int $active_bookings;
    public int $reviews_left;

    public function __construct(
        int $id,
        string $name,
        string $username,
        string $email,
        string $role,
        ?string $date_of_birth,
        ?string $photo,
        ?string $phone,
        string $created_at,
        ?float $weight_kg,
        ?float $height_cm,
        ?float $body_fat_pct,
        ?string $physical_stats_updated_at,
        ?string $plan_name,
        ?string $plan_access_level,
        ?string $subscription_end_date,
        ?string $subscription_status,
        int $classes_attended,
        int $active_bookings,
        int $reviews_left
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->role = $role;
        $this->date_of_birth = $date_of_birth;
        $this->photo = $photo;
        $this->phone = $phone;
        $this->created_at = $created_at;
        $this->weight_kg = $weight_kg;
        $this->height_cm = $height_cm;
        $this->body_fat_pct = $body_fat_pct;
        $this->physical_stats_updated_at = $physical_stats_updated_at;
        $this->plan_name = $plan_name;
        $this->plan_access_level = $plan_access_level;
        $this->subscription_end_date = $subscription_end_date;
        $this->subscription_status = $subscription_status;
        $this->classes_attended = $classes_attended;
        $this->active_bookings = $active_bookings;
        $this->reviews_left = $reviews_left;
    }

}

class UserClassBooking
{
    public int $id;
    public string $class_name;
    public string $trainer_name;
    public string $room_name;
    public string $start_time;
    public string $end_time;
    public string $status;

    public function __construct(
        int $id,
        string $class_name,
        string $trainer_name,
        string $room_name,
        string $start_time,
        string $end_time,
        string $status
    ) {
        $this->id = $id;
        $this->class_name = $class_name;
        $this->trainer_name = $trainer_name;
        $this->room_name = $room_name;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->status = $status;
    }

}

class UserTrainingBooking
{
    public int $id;
    public string $trainer_name;
    public string $start_time;
    public string $end_time;
    public string $status;
    public ?string $notes;

    public function __construct(
        int $id,
        string $trainer_name,
        string $start_time,
        string $end_time,
        string $status,
        ?string $notes
    ) {
        $this->id = $id;
        $this->trainer_name = $trainer_name;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->status = $status;
        $this->notes = $notes;
    }

}

class User
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    public string $password_hash;
    public string $role;
    public int $is_active;
    public ?string $photo;

    public function __construct(
        int $id,
        string $name,
        string $username,
        string $email,
        string $password_hash,
        string $role,
        int $is_active,
        ?string $photo = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->username = $username;
        $this->email = $email;
        $this->password_hash = $password_hash;
        $this->role = $role;
        $this->is_active = $is_active;
        $this->photo = $photo;
    }

    public static function getUserWithPassword(PDO $db, string $identifier, string $password): ?User
    {
        $stmt = $db->prepare('
            SELECT id, name, username, email, password_hash, role, is_active, photo
            FROM users
            WHERE (lower(email) = ? OR lower(username) = ?)
              AND is_active = 1
        ');
        $identifier = strtolower(trim($identifier));
        $stmt->execute(array($identifier, $identifier));

        $row = $stmt->fetch();
        if (!$row || !password_verify($password, $row['password_hash'])) {
            return null;
        }

        return new User(
            (int)$row['id'],
            $row['name'],
            $row['username'],
            $row['email'],
            $row['password_hash'],
            $row['role'],
            (int)$row['is_active'],
            $row['photo']
        );
    }

    public static function registerUser(PDO $db, string $name, string $username, string $email, string $password): int
    {
        $stmt = $db->prepare('
            INSERT INTO users (name, username, email, password_hash, role, is_active)
            VALUES (?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute(array(
            $name,
            strtolower($username),
            strtolower($email),
            password_hash($password, PASSWORD_BCRYPT),
            'member',
            1,
        ));

        return (int)$db->lastInsertId();
    }

    public static function getPasswordHash(PDO $db, int $id): ?string
    {
        $stmt = $db->prepare('SELECT password_hash FROM users WHERE id = ? AND is_active = 1');
        $stmt->execute(array($id));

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
        $fields = array(
            'name = ?',
            'username = ?',
            'email = ?',
            'phone = ?',
            'updated_at = CURRENT_TIMESTAMP',
        );
        $values = array($name, strtolower($username), strtolower($email), $phone);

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
        $stmt->execute(array($id, $weightKg, $heightCm, $bodyFatPct));
    }

    public static function getProfile(PDO $db, int $id): ?UserProfile
    {
        $stmt = $db->prepare(<<<'SQL'
            SELECT
                u.id,
                u.name,
                u.username,
                u.email,
                u.role,
                u.date_of_birth,
                u.photo,
                u.phone,
                u.created_at,
                ps.weight_kg,
                ps.height_cm,
                ps.body_fat_pct,
                ps.updated_at AS physical_stats_updated_at,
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
                  AND status = 'active'
                ORDER BY end_date DESC
                LIMIT 1
            )
            LEFT JOIN membership_plans mp ON mp.id = s.membership_plan_id
            LEFT JOIN (
                SELECT ce.member_id, COUNT(*) AS classes_attended
                FROM class_enrollments ce
                JOIN class_sessions cs ON cs.id = ce.class_session_id
                WHERE ce.status = 'enrolled'
                  AND cs.status = 'completed'
                GROUP BY ce.member_id
            ) classes ON classes.member_id = u.id
            LEFT JOIN (
                SELECT ce.member_id, COUNT(*) AS active_bookings
                FROM class_enrollments ce
                JOIN class_sessions cs ON cs.id = ce.class_session_id
                WHERE ce.status IN ('enrolled', 'waitlist')
                  AND cs.status IN ('scheduled', 'ongoing')
                GROUP BY ce.member_id
            ) bookings ON bookings.member_id = u.id
            LEFT JOIN (
                SELECT member_id, COUNT(*) AS reviews_left
                FROM reviews
                GROUP BY member_id
            ) reviews ON reviews.member_id = u.id
            WHERE u.id = ?
              AND u.is_active = 1
        SQL);
        $stmt->execute(array($id));

        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }

        return new UserProfile(
            (int)$row['id'],
            $row['name'],
            $row['username'],
            $row['email'],
            $row['role'],
            $row['date_of_birth'],
            $row['photo'],
            $row['phone'],
            $row['created_at'],
            $row['weight_kg'] !== null ? (float)$row['weight_kg'] : null,
            $row['height_cm'] !== null ? (float)$row['height_cm'] : null,
            $row['body_fat_pct'] !== null ? (float)$row['body_fat_pct'] : null,
            $row['physical_stats_updated_at'],
            $row['plan_name'],
            $row['plan_access_level'],
            $row['subscription_end_date'],
            $row['subscription_status'],
            (int)$row['classes_attended'],
            (int)$row['active_bookings'],
            (int)$row['reviews_left']
        );
    }

    public static function getUpcomingClassBookings(PDO $db, int $id): array
    {
        $stmt = $db->prepare('
            SELECT
                ce.id,
                ct.name AS class_name,
                trainer.name AS trainer_name,
                r.name AS room_name,
                cs.start_time,
                cs.end_time,
                ce.status
            FROM class_enrollments ce
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            JOIN class_types ct ON ct.id = cs.class_type_id
            JOIN users trainer ON trainer.id = cs.trainer_id
            JOIN rooms r ON r.id = cs.room_id
            WHERE ce.member_id = ?
              AND ce.status IN (\'enrolled\', \'waitlist\')
              AND cs.status IN (\'scheduled\', \'ongoing\')
            ORDER BY cs.start_time ASC
            LIMIT 4
        ');
        $stmt->execute(array($id));

        $bookings = array();
        while ($row = $stmt->fetch()) {
            $bookings[] = new UserClassBooking(
                (int)$row['id'],
                $row['class_name'],
                $row['trainer_name'],
                $row['room_name'],
                $row['start_time'],
                $row['end_time'],
                $row['status']
            );
        }

        return $bookings;
    }

    public static function getTrainingBookings(PDO $db, int $id): array
    {
        $stmt = $db->prepare('
            SELECT
                ptb.id,
                trainer.name AS trainer_name,
                ptb.start_time,
                ptb.end_time,
                ptb.status,
                ptb.notes
            FROM personal_training_bookings ptb
            JOIN users trainer ON trainer.id = ptb.trainer_id
            WHERE ptb.member_id = ?
            ORDER BY ptb.start_time DESC
            LIMIT 3
        ');
        $stmt->execute(array($id));

        $bookings = array();
        while ($row = $stmt->fetch()) {
            $bookings[] = new UserTrainingBooking(
                (int)$row['id'],
                $row['trainer_name'],
                $row['start_time'],
                $row['end_time'],
                $row['status'],
                $row['notes']
            );
        }

        return $bookings;
    }
}
