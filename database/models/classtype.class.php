<?php

declare(strict_types=1);

class ClassType
{
    public int $id;
    public string $name;
    public ?string $description;
    public ?string $category;
    public string $difficulty_level;
    public int $default_duration_minutes;

    public function __construct(
        int $id,
        string $name,
        ?string $description,
        ?string $category,
        string $difficulty_level,
        int $default_duration_minutes
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->category = $category;
        $this->difficulty_level = $difficulty_level;
        $this->default_duration_minutes = $default_duration_minutes;
    }

    /**
     * @return ClassType[]
     */
    public static function getAllClassTypes(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT id, name, description, category, difficulty_level, default_duration_minutes
            FROM class_types
            ORDER BY name ASC
        ');
        $stmt->execute(array());

        $types = [];
        while ($row = $stmt->fetch()) {
            $types[] = new ClassType(
                (int)$row['id'],
                $row['name'],
                $row['description'],
                $row['category'],
                $row['difficulty_level'],
                (int)$row['default_duration_minutes']
            );
        }
        return $types;
    }

    public static function getClassType(PDO $db, int $id): ?ClassType
    {
        $stmt = $db->prepare('
            SELECT id, name, description, category, difficulty_level, default_duration_minutes
            FROM class_types
            WHERE id = ?
        ');
        $stmt->execute(array($id));

        $row = $stmt->fetch();
        if (!$row) return null;

        return new ClassType(
            (int)$row['id'],
            $row['name'],
            $row['description'],
            $row['category'],
            $row['difficulty_level'],
            (int)$row['default_duration_minutes']
        );
    }

    public static function insertClassType(PDO $db, string $name, ?string $description, ?string $category, string $difficulty_level, int $default_duration_minutes): void
    {
        $stmt = $db->prepare('
            INSERT INTO class_types (name, description, category, difficulty_level, default_duration_minutes)
            VALUES (?, ?, ?, ?, ?)
        ');
        $stmt->execute(array($name, $description, $category, $difficulty_level, $default_duration_minutes));
    }

    public static function updateClassType(PDO $db, int $id, string $name, ?string $description, ?string $category, string $difficulty_level, int $default_duration_minutes): void
    {
        $stmt = $db->prepare('
            UPDATE class_types
            SET name = ?, description = ?, category = ?, difficulty_level = ?, default_duration_minutes = ?
            WHERE id = ?
        ');
        $stmt->execute(array($name, $description, $category, $difficulty_level, $default_duration_minutes, $id));
    }

    public static function deleteClassType(PDO $db, int $id): void
    {
        $stmt = $db->prepare('DELETE FROM class_types WHERE id = ?');
        $stmt->execute(array($id));
    }
}
