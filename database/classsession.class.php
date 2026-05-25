<?php

declare(strict_types=1);

class ClassSession
{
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
    public ?string $difficulty_level        = null;
    public ?int    $enrolled_count          = null;
    public ?string $user_enrollment_status  = null;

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
}
