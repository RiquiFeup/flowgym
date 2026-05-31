<?php

declare(strict_types=1);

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

    public static function getUpcomingForMember(PDO $db, int $memberId): array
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
        $stmt->execute(array($memberId));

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
}
