<?php

declare(strict_types=1);

require_once __DIR__ . '/userprofile.class.php';
require_once __DIR__ . '/userclassbooking.class.php';
require_once __DIR__ . '/usertrainingbooking.class.php';

class User
{
    public int $id;
    public string $name;
    public string $username;
    public string $email;
    private string $password_hash;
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

    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, array('cost' => 12));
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
            self::hashPassword($password),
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

    public static function getManagedAccounts(PDO $db): array
    {
        $stmt = $db->prepare(<<<'SQL'
            SELECT
                u.id, u.name, u.username, u.email, u.role, u.date_of_birth, u.phone,
                u.photo, u.is_active, u.created_at,
                t.bio, t.specializations, t.certifications, t.years_experience,
                s.membership_plan_id, mp.name AS plan_name
            FROM users u
            LEFT JOIN trainers t ON t.user_id = u.id
            LEFT JOIN subscriptions s ON s.id = (
                SELECT id
                FROM subscriptions
                WHERE member_id = u.id AND status = 'active'
                ORDER BY id DESC
                LIMIT 1
            )
            LEFT JOIN membership_plans mp ON mp.id = s.membership_plan_id
            ORDER BY u.is_active DESC, u.name ASC
        SQL);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function getManagedAccount(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare(<<<'SQL'
            SELECT
                u.id, u.name, u.username, u.email, u.role, u.date_of_birth, u.phone,
                u.photo, u.is_active, u.created_at,
                t.bio, t.specializations, t.certifications, t.years_experience,
                s.membership_plan_id, mp.name AS plan_name
            FROM users u
            LEFT JOIN trainers t ON t.user_id = u.id
            LEFT JOIN subscriptions s ON s.id = (
                SELECT id
                FROM subscriptions
                WHERE member_id = u.id AND status = 'active'
                ORDER BY id DESC
                LIMIT 1
            )
            LEFT JOIN membership_plans mp ON mp.id = s.membership_plan_id
            WHERE u.id = ?
        SQL);
        $stmt->execute(array($id));
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public static function createManagedAccount(
        PDO $db,
        string $name,
        string $username,
        string $email,
        string $passwordHash,
        string $role,
        ?string $dateOfBirth,
        ?string $phone,
        ?string $photo,
        int $isActive,
        ?int $membershipPlanId,
        ?int $membershipDurationMonths,
        ?string $bio,
        ?string $specializations,
        ?string $certifications,
        int $yearsExperience
    ): int {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('
                INSERT INTO users
                    (name, username, email, password_hash, role, date_of_birth, phone, photo, is_active)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute(array(
                $name,
                strtolower($username),
                strtolower($email),
                $passwordHash,
                $role,
                $dateOfBirth,
                $phone,
                $photo,
                $isActive,
            ));
            $id = (int)$db->lastInsertId();

            if ($role === 'trainer') {
                self::saveTrainerDetails(
                    $db,
                    $id,
                    $bio,
                    $specializations,
                    $certifications,
                    $yearsExperience
                );
            }

            if ($role === 'member' && $membershipPlanId !== null && $membershipDurationMonths !== null) {
                self::replaceActiveMembership($db, $id, $membershipPlanId, $membershipDurationMonths);
            }

            $db->commit();
            return $id;
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function updateManagedAccount(
        PDO $db,
        int $id,
        string $role,
        string $name,
        string $username,
        string $email,
        ?string $passwordHash,
        ?string $dateOfBirth,
        ?string $phone,
        ?string $photo,
        int $isActive,
        ?int $membershipPlanId,
        ?int $membershipDurationMonths,
        ?string $bio,
        ?string $specializations,
        ?string $certifications,
        int $yearsExperience
    ): void {
        $fields = array(
            'name = ?',
            'username = ?',
            'email = ?',
            'date_of_birth = ?',
            'phone = ?',
            'is_active = ?',
            'updated_at = CURRENT_TIMESTAMP',
        );
        $values = array($name, strtolower($username), strtolower($email), $dateOfBirth, $phone, $isActive);

        if ($passwordHash !== null) {
            $fields[] = 'password_hash = ?';
            $values[] = $passwordHash;
        }

        if ($photo !== null) {
            $fields[] = 'photo = ?';
            $values[] = $photo;
        }

        $values[] = $id;
        $db->beginTransaction();
        try {
            $stmt = $db->prepare('UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = ?');
            $stmt->execute($values);

            if ($role === 'trainer') {
                self::saveTrainerDetails(
                    $db,
                    $id,
                    $bio,
                    $specializations,
                    $certifications,
                    $yearsExperience
                );
            }

            if ($role === 'member') {
                self::replaceActiveMembership($db, $id, $membershipPlanId, $membershipDurationMonths);
            }

            $db->commit();
        } catch (Throwable $exception) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $exception;
        }
    }

    public static function setManagedAccountActive(PDO $db, int $id, int $isActive): bool
    {
        $stmt = $db->prepare('UPDATE users SET is_active = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?');
        $stmt->execute(array($isActive, $id));
        return $stmt->rowCount() === 1;
    }

    private static function saveTrainerDetails(
        PDO $db,
        int $id,
        ?string $bio,
        ?string $specializations,
        ?string $certifications,
        int $yearsExperience
    ): void {
        $stmt = $db->prepare('
            INSERT INTO trainers (user_id, bio, specializations, certifications, years_experience)
            VALUES (?, ?, ?, ?, ?)
            ON CONFLICT(user_id) DO UPDATE SET
                bio = excluded.bio,
                specializations = excluded.specializations,
                certifications = excluded.certifications,
                years_experience = excluded.years_experience
        ');
        $stmt->execute(array($id, $bio, $specializations, $certifications, $yearsExperience));
    }

    private static function replaceActiveMembership(
        PDO $db,
        int $memberId,
        ?int $membershipPlanId,
        ?int $durationMonths
    ): void {
        $stmt = $db->prepare('
            SELECT membership_plan_id
            FROM subscriptions
            WHERE member_id = ? AND status = \'active\'
            ORDER BY id DESC
            LIMIT 1
        ');
        $stmt->execute(array($memberId));
        $currentPlanId = $stmt->fetchColumn();

        if ($membershipPlanId !== null && $currentPlanId !== false && (int)$currentPlanId === $membershipPlanId) {
            return;
        }

        $stmt = $db->prepare('UPDATE subscriptions SET status = \'cancelled\' WHERE member_id = ? AND status = \'active\'');
        $stmt->execute(array($memberId));

        if ($membershipPlanId === null || $durationMonths === null) {
            return;
        }

        $start = new DateTimeImmutable('today');
        $end = $start->modify('+' . $durationMonths . ' months -1 day');
        $stmt = $db->prepare('
            INSERT INTO subscriptions (member_id, membership_plan_id, start_date, end_date, status)
            VALUES (?, ?, ?, ?, \'active\')
        ');
        $stmt->execute(array(
            $memberId,
            $membershipPlanId,
            $start->format('Y-m-d'),
            $end->format('Y-m-d'),
        ));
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
                mp.description AS plan_description,
                mp.access_level AS plan_access_level,
                mp.monthly_class_limit,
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
            $row['plan_description'],
            $row['plan_access_level'],
            $row['monthly_class_limit'] !== null ? (int)$row['monthly_class_limit'] : null,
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
