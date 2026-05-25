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
}
