<?php

declare(strict_types=1);

class Trainer
{
    public int $id;
    public string $name;
    public ?string $photo;
    public ?string $specializations;
    public int $years_experience;

    public function __construct(
        int $id,
        string $name,
        ?string $photo,
        ?string $specializations,
        int $years_experience
    ) {
        $this->id                = $id;
        $this->name              = $name;
        $this->photo             = $photo;
        $this->specializations   = $specializations;
        $this->years_experience  = $years_experience;
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT
                u.id,
                u.name,
                u.photo,
                t.specializations,
                t.years_experience
            FROM users u
            JOIN trainers t ON t.user_id = u.id
            WHERE u.is_active = 1
              AND u.role = \'trainer\'
            ORDER BY u.name ASC
        ');
        $stmt->execute();

        $trainers = [];
        while ($row = $stmt->fetch()) {
            $trainers[] = new Trainer(
                (int)$row['id'],
                $row['name'],
                $row['photo'],
                $row['specializations'],
                (int)$row['years_experience']
            );
        }

        return $trainers;
    }
}
