<?php

declare(strict_types=1);

class Room
{
    public int $id;
    public string $name;
    public string $location;
    public int $capacity;
    public string $status;

    public function __construct(int $id, string $name, string $location, int $capacity, string $status)
    {
        $this->id       = $id;
        $this->name     = $name;
        $this->location = $location;
        $this->capacity = $capacity;
        $this->status   = $status;
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->prepare('SELECT id, name, location, capacity, status FROM rooms ORDER BY name');
        $stmt->execute();

        $rooms = [];
        while ($row = $stmt->fetch()) {
            $rooms[] = new Room(
                (int)$row['id'],
                $row['name'],
                $row['location'],
                (int)$row['capacity'],
                $row['status']
            );
        }
        return $rooms;
    }
}
