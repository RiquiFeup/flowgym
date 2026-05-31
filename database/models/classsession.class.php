<?php

declare(strict_types=1);

class ClassSession
{
    public const GRID_BASE_HOUR   = 7;
    public const GRID_TOTAL_SLOTS = 60;

    public int $id;
    public int $class_type_id;
    public int $trainer_id;
    public int $room_id;
    public string $start_time;
    public string $end_time;
    public int $capacity;
    public string $status;

    // Joined fields for easy display
    public ?string $class_name;
    public ?string $category;
    public ?string $trainer_name;
    public ?string $room_name;

    // Booking-specific fields (set after construction)
    public ?string $difficulty_level         = null;
    public ?int    $enrolled_count           = null;
    public ?string $user_enrollment_status   = null;
    public ?int    $default_duration_minutes = null;

    // Full trainer details (populated only by getByIdFull)
    public ?string $type_description        = null;
    public ?string $trainer_bio             = null;
    public ?string $trainer_specializations = null;
    public ?int    $trainer_years_exp       = null;
    public ?string $trainer_photo           = null;

    public function getSpotsLeft(): int
    {
        return $this->capacity - ($this->enrolled_count ?? 0);
    }

    public function __construct(
        int $id,
        int $class_type_id,
        int $trainer_id,
        int $room_id,
        string $start_time,
        string $end_time,
        int $capacity,
        string $status,
        ?string $class_name = null,
        ?string $category = null,
        ?string $trainer_name = null,
        ?string $room_name = null
    ) {
        $this->id = $id;
        $this->class_type_id = $class_type_id;
        $this->trainer_id = $trainer_id;
        $this->room_id = $room_id;
        $this->start_time = $start_time;
        $this->end_time = $end_time;
        $this->capacity = $capacity;
        $this->status = $status;

        $this->class_name = $class_name;
        $this->category = $category;
        $this->trainer_name = $trainer_name;
        $this->room_name = $room_name;
    }

    public static function syncAutomaticStatuses(PDO $db): void
    {
        $stmt = $db->prepare('
            UPDATE class_sessions
            SET status = \'completed\'
            WHERE status IN (\'scheduled\', \'ongoing\')
              AND end_time <= CURRENT_TIMESTAMP
        ');
        $stmt->execute();

        $stmt = $db->prepare('
            UPDATE class_sessions
            SET status = \'ongoing\'
            WHERE status = \'scheduled\'
              AND start_time <= CURRENT_TIMESTAMP
              AND end_time > CURRENT_TIMESTAMP
        ');
        $stmt->execute();
    }

    /**
     * @return ClassSession[]
     */
    public static function getAllClassSessions(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT
                cs.id, cs.class_type_id, cs.trainer_id, cs.room_id,
                cs.start_time, cs.end_time, cs.capacity, cs.status,
                ct.name AS class_name, ct.category,
                u.name AS trainer_name,
                r.name AS room_name
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            JOIN users u ON cs.trainer_id = u.id
            JOIN rooms r ON cs.room_id = r.id
            ORDER BY cs.start_time ASC
        ');
        $stmt->execute(array());

        $sessions = [];
        while ($row = $stmt->fetch()) {
            $sessions[] = new ClassSession(
                (int)$row['id'],
                (int)$row['class_type_id'],
                (int)$row['trainer_id'],
                (int)$row['room_id'],
                $row['start_time'],
                $row['end_time'],
                (int)$row['capacity'],
                $row['status'],
                $row['class_name'],
                $row['category'],
                $row['trainer_name'],
                $row['room_name']
            );
        }
        return $sessions;
    }

    public static function getClassSession(PDO $db, int $id): ?ClassSession
    {
        $stmt = $db->prepare('
            SELECT 
                cs.id, cs.class_type_id, cs.trainer_id, cs.room_id, 
                cs.start_time, cs.end_time, cs.capacity, cs.status,
                ct.name AS class_name, ct.category,
                u.name AS trainer_name,
                r.name AS room_name
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            JOIN users u ON cs.trainer_id = u.id
            JOIN rooms r ON cs.room_id = r.id
            WHERE cs.id = ?
        ');
        $stmt->execute(array($id));

        $row = $stmt->fetch();
        if (!$row) return null;

        return new ClassSession(
            (int)$row['id'],
            (int)$row['class_type_id'],
            (int)$row['trainer_id'],
            (int)$row['room_id'],
            $row['start_time'],
            $row['end_time'],
            (int)$row['capacity'],
            $row['status'],
            $row['class_name'],
            $row['category'],
            $row['trainer_name'],
            $row['room_name']
        );
    }

    public static function insertClassSession(PDO $db, int $class_type_id, int $trainer_id, int $room_id, string $start_time, string $end_time, int $capacity, string $status): void
    {
        $stmt = $db->prepare('
            INSERT INTO class_sessions (class_type_id, trainer_id, room_id, start_time, end_time, capacity, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ');
        $stmt->execute(array($class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status));
    }

    public static function updateClassSession(PDO $db, int $id, int $class_type_id, int $trainer_id, int $room_id, string $start_time, string $end_time, int $capacity, string $status): void
    {
        $stmt = $db->prepare('
            UPDATE class_sessions
            SET class_type_id = ?, trainer_id = ?, room_id = ?, start_time = ?, end_time = ?, capacity = ?, status = ?
            WHERE id = ?
        ');
        $stmt->execute(array($class_type_id, $trainer_id, $room_id, $start_time, $end_time, $capacity, $status, $id));
    }

    public static function deleteClassSession(PDO $db, int $id): void
    {
        $stmt = $db->prepare('DELETE FROM class_sessions WHERE id = ?');
        $stmt->execute(array($id));
    }

    public static function getByIdFull(PDO $db, int $id): ?ClassSession
    {
        $stmt = $db->prepare('
            SELECT cs.id, cs.class_type_id, cs.trainer_id, cs.room_id,
                   cs.start_time, cs.end_time, cs.capacity, cs.status,
                   ct.name AS class_name, ct.description AS type_description,
                   ct.category, ct.difficulty_level, ct.default_duration_minutes,
                   u.name AS trainer_name, u.photo AS trainer_photo,
                   t.bio AS trainer_bio, t.specializations AS trainer_specializations,
                   t.years_experience AS trainer_years_exp,
                   r.name AS room_name,
                   (SELECT COUNT(*) FROM class_enrollments
                    WHERE class_session_id = cs.id AND status = \'enrolled\') AS enrolled_count
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            JOIN users u ON cs.trainer_id = u.id
            LEFT JOIN trainers t ON t.user_id = u.id
            JOIN rooms r ON cs.room_id = r.id
            WHERE cs.id = ?
        ');
        $stmt->execute(array($id));
        $row = $stmt->fetch();
        if (!$row) return null;

        $s = new ClassSession(
            (int)$row['id'],
            (int)$row['class_type_id'],
            (int)$row['trainer_id'],
            (int)$row['room_id'],
            $row['start_time'],
            $row['end_time'],
            (int)$row['capacity'],
            $row['status'],
            $row['class_name'],
            $row['category'],
            $row['trainer_name'],
            $row['room_name']
        );
        $s->type_description        = $row['type_description'];
        $s->difficulty_level        = $row['difficulty_level'];
        $s->default_duration_minutes = (int)$row['default_duration_minutes'];
        $s->enrolled_count          = (int)$row['enrolled_count'];
        $s->trainer_bio             = $row['trainer_bio'];
        $s->trainer_specializations = $row['trainer_specializations'];
        $s->trainer_years_exp       = $row['trainer_years_exp'] !== null ? (int)$row['trainer_years_exp'] : null;
        $s->trainer_photo           = $row['trainer_photo'];
        return $s;
    }

    /**
     * @return ClassSession[]
     */
    public static function getWeekSessions(PDO $db, string $mondayDate): array
    {
        $sundayDate = date('Y-m-d', strtotime($mondayDate . ' +6 days'));
        $stmt = $db->prepare('
            SELECT cs.id, cs.class_type_id, cs.trainer_id, cs.room_id,
                   cs.start_time, cs.end_time, cs.capacity, cs.status,
                   ct.name AS class_name, ct.category, ct.difficulty_level,
                   ct.default_duration_minutes,
                   u.name AS trainer_name,
                   r.name AS room_name,
                   (SELECT COUNT(*) FROM class_enrollments
                    WHERE class_session_id = cs.id AND status = \'enrolled\') AS enrolled_count
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            JOIN users u ON cs.trainer_id = u.id
            JOIN rooms r ON cs.room_id = r.id
            WHERE cs.start_time >= ? AND cs.start_time <= ?
              AND cs.status != \'cancelled\'
            ORDER BY cs.start_time ASC
        ');
        $stmt->execute(array($mondayDate . ' 00:00:00', $sundayDate . ' 23:59:59'));

        $sessions = array();
        while ($row = $stmt->fetch()) {
            $s = new ClassSession(
                (int)$row['id'],
                (int)$row['class_type_id'],
                (int)$row['trainer_id'],
                (int)$row['room_id'],
                $row['start_time'],
                $row['end_time'],
                (int)$row['capacity'],
                $row['status'],
                $row['class_name'],
                $row['category'],
                $row['trainer_name'],
                $row['room_name']
            );
            $s->difficulty_level         = $row['difficulty_level'];
            $s->default_duration_minutes = (int)$row['default_duration_minutes'];
            $s->enrolled_count           = (int)$row['enrolled_count'];
            $sessions[] = $s;
        }
        return $sessions;
    }

    public static function buildWeeklyGrid(array $sessions, array $days): array
    {
        $grid = array();
        for ($d = 0; $d < 7; $d++) {
            $grid[$d] = array_fill(0, self::GRID_TOTAL_SLOTS, null);
        }

        foreach ($sessions as $s) {
            $startDt    = new DateTime($s->start_time);
            $sessionDay = $startDt->format('Y-m-d');
            $dayCol     = array_search($sessionDay, $days);
            if ($dayCol === false) continue;

            $endDt        = new DateTime($s->end_time);
            $startMinutes = (int)$startDt->format('H') * 60 + (int)$startDt->format('i');
            $endMinutes   = (int)$endDt->format('H') * 60   + (int)$endDt->format('i');
            $startSlot    = (int)(($startMinutes - self::GRID_BASE_HOUR * 60) / 15);
            $endSlot      = (int)ceil(($endMinutes - self::GRID_BASE_HOUR * 60) / 15);
            $rowspan      = max(1, $endSlot - $startSlot);

            if ($startSlot < 0 || $startSlot >= self::GRID_TOTAL_SLOTS) continue;

            $grid[$dayCol][$startSlot] = array('session' => $s, 'rowspan' => $rowspan);
            for ($slot = $startSlot + 1; $slot < min($endSlot, self::GRID_TOTAL_SLOTS); $slot++) {
                $grid[$dayCol][$slot] = 'skip';
            }
        }

        return $grid;
    }

    public static function getWeekStats(PDO $db, string $mondayDate): array
    {
        $sundayDate = date('Y-m-d', strtotime($mondayDate . ' +6 days'));
        $range = array($mondayDate . ' 00:00:00', $sundayDate . ' 23:59:59');

        $stmt = $db->prepare('SELECT COUNT(*) FROM class_sessions WHERE start_time >= ? AND start_time <= ? AND status != \'cancelled\'');
        $stmt->execute($range);
        $total = (int)$stmt->fetchColumn();

        $stmt = $db->prepare('
            SELECT strftime(\'%H\', start_time) AS hour, COUNT(*) AS cnt
            FROM class_sessions
            WHERE start_time >= ? AND start_time <= ? AND status != \'cancelled\'
            GROUP BY hour ORDER BY cnt DESC LIMIT 1
        ');
        $stmt->execute($range);
        $peakRow  = $stmt->fetch();
        $peakTime = '—';
        if ($peakRow) {
            $h = (int)$peakRow['hour'];
            $peakTime = sprintf('%02d:00 - %02d:00', $h, $h + 2);
        }

        $stmt = $db->prepare('
            SELECT DISTINCT ct.category
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            WHERE cs.start_time >= ? AND cs.start_time <= ? AND cs.status != \'cancelled\'
        ');
        $stmt->execute($range);
        $categories = array();
        while ($row = $stmt->fetch()) {
            $categories[] = ucfirst($row['category']);
        }

        return array('total' => $total, 'peakTime' => $peakTime, 'categories' => $categories);
    }

    public static function getFilterOptions(PDO $db, string $mondayDate): array
    {
        $sundayDate = date('Y-m-d', strtotime($mondayDate . ' +6 days'));
        $range = array($mondayDate . ' 00:00:00', $sundayDate . ' 23:59:59');

        $stmt = $db->prepare('
            SELECT DISTINCT u.id, u.name
            FROM class_sessions cs JOIN users u ON cs.trainer_id = u.id
            WHERE cs.start_time >= ? AND cs.start_time <= ? AND cs.status != \'cancelled\'
            ORDER BY u.name
        ');
        $stmt->execute($range);
        $trainers = array();
        while ($row = $stmt->fetch()) {
            $trainers[] = array('id' => (int)$row['id'], 'name' => $row['name']);
        }

        $stmt = $db->prepare('
            SELECT DISTINCT ct.category
            FROM class_sessions cs JOIN class_types ct ON cs.class_type_id = ct.id
            WHERE cs.start_time >= ? AND cs.start_time <= ? AND cs.status != \'cancelled\'
            ORDER BY ct.category
        ');
        $stmt->execute($range);
        $categories = array();
        while ($row = $stmt->fetch()) {
            $categories[] = $row['category'];
        }

        $stmt = $db->prepare('
            SELECT DISTINCT ct.difficulty_level
            FROM class_sessions cs JOIN class_types ct ON cs.class_type_id = ct.id
            WHERE cs.start_time >= ? AND cs.start_time <= ? AND cs.status != \'cancelled\'
            ORDER BY ct.difficulty_level
        ');
        $stmt->execute($range);
        $levels = array();
        while ($row = $stmt->fetch()) {
            $levels[] = $row['difficulty_level'];
        }

        return array('trainers' => $trainers, 'categories' => $categories, 'levels' => $levels);
    }

    /**
     * @return ClassSession[]
     */
    public static function getUpcomingSessionsWithEnrollment(PDO $db, ?int $memberId): array
    {
        $stmt = $db->prepare('
            SELECT
                cs.id, cs.class_type_id, cs.trainer_id, cs.room_id,
                cs.start_time, cs.end_time, cs.capacity, cs.status,
                ct.name AS class_name, ct.category, ct.difficulty_level,
                u.name AS trainer_name,
                r.name AS room_name,
                (SELECT COUNT(*) FROM class_enrollments
                 WHERE class_session_id = cs.id AND status != \'cancelled\') AS enrolled_count,
                (SELECT status FROM class_enrollments
                 WHERE class_session_id = cs.id AND member_id = ? LIMIT 1) AS user_enrollment_status
            FROM class_sessions cs
            JOIN class_types ct ON cs.class_type_id = ct.id
            JOIN users u ON cs.trainer_id = u.id
            JOIN rooms r ON cs.room_id = r.id
            WHERE cs.status IN (\'scheduled\', \'ongoing\')
              AND cs.start_time >= CURRENT_TIMESTAMP
            ORDER BY cs.start_time ASC
        ');
        $stmt->execute(array($memberId));

        $sessions = array();
        while ($row = $stmt->fetch()) {
            $s = new ClassSession(
                (int)$row['id'],
                (int)$row['class_type_id'],
                (int)$row['trainer_id'],
                (int)$row['room_id'],
                $row['start_time'],
                $row['end_time'],
                (int)$row['capacity'],
                $row['status'],
                $row['class_name'],
                $row['category'],
                $row['trainer_name'],
                $row['room_name']
            );
            $s->difficulty_level       = $row['difficulty_level'];
            $s->enrolled_count         = (int)$row['enrolled_count'];
            $s->user_enrollment_status = $row['user_enrollment_status'];
            $sessions[] = $s;
        }
        return $sessions;
    }

    /**
     * Returns week sessions filtered by coach, level, category and search text.
     * @return ClassSession[]
     */
    public static function searchWeekSessions(
        PDO $db,
        string $weekStart,
        int $coach = 0,
        string $level = '',
        string $category = '',
        string $search = ''
    ): array {
        $allSessions = self::getWeekSessions($db, $weekStart);
        $filtered = array();

        foreach ($allSessions as $s) {
            if ($coach > 0 && $s->trainer_id !== $coach) continue;
            if ($level !== '' && $s->difficulty_level !== $level) continue;
            if ($category !== '' && $s->category !== $category) continue;
            if ($search !== '') {
                $needle   = mb_strtolower($search);
                $haystack = mb_strtolower(($s->class_name ?? '') . ' ' . ($s->trainer_name ?? ''));
                if (strpos($haystack, $needle) === false) continue;
            }
            $filtered[] = $s;
        }

        return $filtered;
    }

    public static function updateTrainerOwnedStatus(PDO $db, int $trainerId, int $sessionId, string $newStatus): bool
    {
        $stmt = $db->prepare('SELECT status FROM class_sessions WHERE id = ? AND trainer_id = ?');
        $stmt->execute(array($sessionId, $trainerId));
        $current = $stmt->fetchColumn();

        $allowed = array(
            'scheduled' => array('ongoing', 'cancelled'),
            'ongoing'   => array('completed', 'cancelled'),
        );

        if (!is_string($current) || !isset($allowed[$current]) || !in_array($newStatus, $allowed[$current], true)) {
            return false;
        }

        $stmt = $db->prepare('UPDATE class_sessions SET status = ? WHERE id = ? AND trainer_id = ?');
        $stmt->execute(array($newStatus, $sessionId, $trainerId));
        return true;
    }

    public static function getAssignedScheduleForTrainer(PDO $db, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT cs.id, cs.start_time, cs.end_time, cs.status, cs.capacity,
                   ct.name AS class_name, r.name AS room_name,
                   (SELECT COUNT(*) FROM class_enrollments ce
                    WHERE ce.class_session_id = cs.id AND ce.status = \'enrolled\') AS enrolled_count
            FROM class_sessions cs
            JOIN class_types ct ON ct.id = cs.class_type_id
            JOIN rooms r ON r.id = cs.room_id
            WHERE cs.trainer_id = ?
            ORDER BY cs.start_time DESC
        ');
        $stmt->execute(array($trainerId));
        return $stmt->fetchAll();
    }

    public static function getRosterForTrainer(PDO $db, int $trainerId, int $classSessionId): array
    {
        $stmt = $db->prepare('
            SELECT ce.status, u.name, u.email
            FROM class_enrollments ce
            JOIN users u ON u.id = ce.member_id
            JOIN class_sessions cs ON cs.id = ce.class_session_id
            WHERE cs.id = ? AND cs.trainer_id = ? AND ce.status != \'cancelled\'
            ORDER BY ce.status ASC, u.name ASC
        ');
        $stmt->execute(array($classSessionId, $trainerId));
        return $stmt->fetchAll();
    }

    public static function getRosterForAdmin(PDO $db, int $classSessionId): array
    {
        $stmt = $db->prepare('
            SELECT ce.status, ce.waitlist_position, u.name, u.email,
                   mp.name AS plan_name, mp.access_level
            FROM class_enrollments ce
            JOIN users u ON u.id = ce.member_id
            LEFT JOIN subscriptions s ON s.id = (
                SELECT id
                FROM subscriptions
                WHERE member_id = u.id
                  AND status = \'active\'
                  AND start_date <= DATE(\'now\')
                  AND end_date >= DATE(\'now\')
                ORDER BY end_date DESC
                LIMIT 1
            )
            LEFT JOIN membership_plans mp ON mp.id = s.membership_plan_id
            WHERE ce.class_session_id = ?
              AND ce.status IN (\'enrolled\', \'waitlist\')
            ORDER BY CASE ce.status WHEN \'enrolled\' THEN 0 ELSE 1 END,
                     ce.waitlist_position ASC,
                     u.name ASC
        ');
        $stmt->execute(array($classSessionId));
        return $stmt->fetchAll();
    }
}
