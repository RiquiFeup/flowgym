<?php

declare(strict_types=1);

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

    public static function getRecentForMember(PDO $db, int $memberId): array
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
              AND ptb.status != \'cancelled\'
            ORDER BY ptb.start_time DESC
            LIMIT 3
        ');
        $stmt->execute(array($memberId));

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
