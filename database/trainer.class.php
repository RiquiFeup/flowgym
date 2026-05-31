<?php

declare(strict_types=1);

require_once(__DIR__ . '/personaltraining.class.php');

class Trainer
{
    public int $id;
    public string $name;
    public string $username;
    public ?string $photo;
    public ?string $bio;
    public ?string $specializations;
    public ?string $certifications;
    public int $years_experience;

    public function __construct(
        int $id,
        string $name,
        string $username,
        ?string $photo,
        ?string $bio,
        ?string $specializations,
        ?string $certifications,
        int $years_experience
    ) {
        $this->id                = $id;
        $this->name              = $name;
        $this->username          = $username;
        $this->photo             = $photo;
        $this->bio               = $bio;
        $this->specializations   = $specializations;
        $this->certifications    = $certifications;
        $this->years_experience  = $years_experience;
    }

    public function getSpecialtiesCount(): int
    {
        return count($this->getSpecializations());
    }

    public function getSpecializations(): array
    {
        return self::parseTags($this->specializations);
    }

    public function getCertifications(): array
    {
        return self::parseTags($this->certifications);
    }

    public function formatDate(string $date, string $format): string
    {
        return (new DateTime($date))->format($format);
    }

    private static function parseTags(?string $values): array
    {
        if ($values === null || trim($values) === '') {
            return array();
        }

        return array_values(array_filter(array_map('trim', explode(',', $values)), fn($value) => $value !== ''));
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT
                u.id,
                u.name,
                u.username,
                u.photo,
                t.bio,
                t.specializations,
                t.certifications,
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
                $row['username'],
                $row['photo'],
                $row['bio'],
                $row['specializations'],
                $row['certifications'],
                (int)$row['years_experience']
            );
        }

        return $trainers;
    }

    public static function getById(PDO $db, int $id): ?Trainer
    {
        $stmt = $db->prepare('
            SELECT u.id, u.name, u.username, u.photo, t.bio,
                   t.specializations, t.certifications, t.years_experience
            FROM users u
            JOIN trainers t ON t.user_id = u.id
            WHERE u.id = ? AND u.is_active = 1 AND u.role = \'trainer\'
        ');
        $stmt->execute(array($id));
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Trainer(
            (int)$row['id'],
            $row['name'],
            $row['username'],
            $row['photo'],
            $row['bio'],
            $row['specializations'],
            $row['certifications'],
            (int)$row['years_experience']
        );
    }

    public static function updatePublicProfile(
        PDO $db,
        int $trainerId,
        ?string $bio,
        ?string $specializations,
        ?string $certifications,
        int $yearsExperience
    ): void {
        $stmt = $db->prepare('
            UPDATE trainers
            SET bio = ?, specializations = ?, certifications = ?, years_experience = ?
            WHERE user_id = ?
        ');
        $stmt->execute(array($bio, $specializations, $certifications, $yearsExperience, $trainerId));
    }

    public static function saveDetails(
        PDO $db,
        int $trainerId,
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
        $stmt->execute(array($trainerId, $bio, $specializations, $certifications, $yearsExperience));
    }

    public static function getTaughtClasses(PDO $db, int $trainerId): array
    {
        $stmt = $db->prepare('
            SELECT DISTINCT ct.name, ct.category, ct.difficulty_level, ct.description
            FROM class_sessions cs
            JOIN class_types ct ON ct.id = cs.class_type_id
            WHERE cs.trainer_id = ?
            ORDER BY ct.name ASC
        ');
        $stmt->execute(array($trainerId));
        return $stmt->fetchAll();
    }

    /**
     * Returns a sorted array of unique specialty strings across all trainers.
     * @return string[]
     */
    public static function getAllSpecialties(PDO $db): array
    {
        $allTrainers = self::getAll($db);
        $specialties = array();

        foreach ($allTrainers as $t) {
            foreach ($t->getSpecializations() as $spec) {
                if ($spec !== '' && !in_array($spec, $specialties, true)) {
                    $specialties[] = $spec;
                }
            }
        }

        sort($specialties);
        return $specialties;
    }

    /**
     * Returns trainers filtered by name and/or specialty.
     * @return Trainer[]
     */
    public static function search(PDO $db, string $search = '', string $specialty = ''): array
    {
        $allTrainers = self::getAll($db);
        $filtered = array();

        foreach ($allTrainers as $t) {
            if ($search !== '') {
                if (stripos($t->name ?? '', $search) === false) continue;
            }
            if ($specialty !== '' && $specialty !== 'all') {
                if (!in_array($specialty, $t->getSpecializations(), true)) continue;
            }
            $filtered[] = $t;
        }

        return $filtered;
    }
}
