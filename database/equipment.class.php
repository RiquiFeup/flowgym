<?php

declare(strict_types=1);

class Equipment
{
    public int $id;
    public string $name;
    public string $type;
    public ?string $description;
    public ?string $photo;
    public string $status;
    public int $total_quantity;

    public function __construct(
        int $id,
        string $name,
        string $type,
        ?string $description,
        ?string $photo,
        string $status,
        int $total_quantity
    ) {
        $this->id             = $id;
        $this->name           = $name;
        $this->type           = $type;
        $this->description    = $description;
        $this->photo          = $photo;
        $this->status         = $status;
        $this->total_quantity = $total_quantity;
    }

    public static function getAllWithRooms(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT e.id, e.name, e.type, e.description, e.photo, e.status,
                   COALESCE(SUM(re.quantity), 0) AS total_quantity
            FROM equipment e
            LEFT JOIN room_equipment re ON re.equipment_id = e.id
            GROUP BY e.id
            ORDER BY e.type, e.name
        ');
        $stmt->execute();

        $entries = array();
        while ($row = $stmt->fetch()) {
            $entries[(int)$row['id']] = array(
                'item'  => new Equipment(
                    (int)$row['id'],
                    $row['name'],
                    $row['type'],
                    $row['description'],
                    $row['photo'],
                    $row['status'],
                    (int)$row['total_quantity']
                ),
                'rooms' => array(),
            );
        }

        $stmt2 = $db->prepare('
            SELECT re.equipment_id, r.name AS room_name, re.quantity
            FROM room_equipment re
            JOIN rooms r ON r.id = re.room_id
            WHERE re.quantity > 0
            ORDER BY re.equipment_id, r.name
        ');
        $stmt2->execute();

        while ($row = $stmt2->fetch()) {
            $id = (int)$row['equipment_id'];
            if (isset($entries[$id])) {
                $entries[$id]['rooms'][] = array(
                    'name'     => $row['room_name'],
                    'quantity' => (int)$row['quantity'],
                );
            }
        }

        return array_values($entries);
    }

    public static function search(PDO $db, string $search, string $type, string $status): array
    {
        $where  = array('1=1');
        $params = array();

        if ($search !== '') {
            $where[]  = 'e.name LIKE ?';
            $params[] = '%' . $search . '%';
        }
        if ($type !== '') {
            $where[]  = 'e.type = ?';
            $params[] = $type;
        }
        if ($status !== '') {
            $where[]  = 'e.status = ?';
            $params[] = $status;
        }

        $sql = '
            SELECT e.id, e.name, e.type, e.description, e.photo, e.status,
                   COALESCE(SUM(re.quantity), 0) AS total_quantity
            FROM equipment e
            LEFT JOIN room_equipment re ON re.equipment_id = e.id
            WHERE ' . implode(' AND ', $where) . '
            GROUP BY e.id
            ORDER BY e.type, e.name
        ';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        $entries = array();
        while ($row = $stmt->fetch()) {
            $entries[(int)$row['id']] = array(
                'id'             => (int)$row['id'],
                'name'           => $row['name'],
                'type'           => $row['type'],
                'description'    => $row['description'],
                'photo'          => $row['photo'],
                'status'         => $row['status'],
                'total_quantity' => (int)$row['total_quantity'],
                'rooms'          => array(),
            );
        }

        if (!empty($entries)) {
            $ids         = implode(',', array_keys($entries));
            $stmt2       = $db->prepare('
                SELECT re.equipment_id, r.name AS room_name, re.quantity
                FROM room_equipment re
                JOIN rooms r ON r.id = re.room_id
                WHERE re.equipment_id IN (' . $ids . ') AND re.quantity > 0
                ORDER BY re.equipment_id, r.name
            ');
            $stmt2->execute();
            while ($row = $stmt2->fetch()) {
                $id = (int)$row['equipment_id'];
                $entries[$id]['rooms'][] = array(
                    'name'     => $row['room_name'],
                    'quantity' => (int)$row['quantity'],
                );
            }
        }

        return array_values($entries);
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->prepare('
            SELECT e.id, e.name, e.type, e.description, e.photo, e.status,
                   COALESCE(SUM(re.quantity), 0) AS total_quantity
            FROM equipment e
            LEFT JOIN room_equipment re ON re.equipment_id = e.id
            GROUP BY e.id
            ORDER BY e.type, e.name
        ');
        $stmt->execute();

        $items = array();
        while ($row = $stmt->fetch()) {
            $items[] = new Equipment(
                (int)$row['id'],
                $row['name'],
                $row['type'],
                $row['description'],
                $row['photo'],
                $row['status'],
                (int)$row['total_quantity']
            );
        }
        return $items;
    }

    public static function getById(PDO $db, int $id): ?Equipment
    {
        $stmt = $db->prepare('
            SELECT e.id, e.name, e.type, e.description, e.photo, e.status,
                   COALESCE(SUM(re.quantity), 0) AS total_quantity
            FROM equipment e
            LEFT JOIN room_equipment re ON re.equipment_id = e.id
            WHERE e.id = ?
            GROUP BY e.id
        ');
        $stmt->execute(array($id));

        $row = $stmt->fetch();
        if (!$row) return null;

        return new Equipment(
            (int)$row['id'],
            $row['name'],
            $row['type'],
            $row['description'],
            $row['photo'],
            $row['status'],
            (int)$row['total_quantity']
        );
    }

    public static function getRoomAssignments(PDO $db, int $equipmentId): array
    {
        $stmt = $db->prepare('
            SELECT r.id, r.name, COALESCE(re.quantity, 0) AS quantity
            FROM rooms r
            LEFT JOIN room_equipment re ON re.room_id = r.id AND re.equipment_id = ?
            WHERE r.status = \'active\'
            ORDER BY r.name
        ');
        $stmt->execute(array($equipmentId));
        return $stmt->fetchAll();
    }

    public static function create(PDO $db, string $name, string $type, ?string $description, string $status): int
    {
        $stmt = $db->prepare('
            INSERT INTO equipment (name, type, description, status)
            VALUES (?, ?, ?, ?)
        ');
        $stmt->execute(array($name, $type, $description, $status));
        return (int)$db->lastInsertId();
    }

    public static function update(
        PDO $db,
        int $id,
        string $name,
        string $type,
        ?string $description,
        string $status
    ): void {
        $stmt = $db->prepare('
            UPDATE equipment SET name = ?, type = ?, description = ?, status = ? WHERE id = ?
        ');
        $stmt->execute(array($name, $type, $description, $status, $id));
    }

    public static function updatePhoto(PDO $db, int $id, string $photo): void
    {
        $stmt = $db->prepare('UPDATE equipment SET photo = ? WHERE id = ?');
        $stmt->execute(array($photo, $id));
    }

    public static function delete(PDO $db, int $id): void
    {
        $stmt = $db->prepare('DELETE FROM equipment WHERE id = ?');
        $stmt->execute(array($id));
    }

    public static function upsertRoomQuantity(PDO $db, int $roomId, int $equipmentId, int $qty): void
    {
        if ($qty <= 0) {
            $stmt = $db->prepare('DELETE FROM room_equipment WHERE room_id = ? AND equipment_id = ?');
            $stmt->execute(array($roomId, $equipmentId));
        } else {
            $stmt = $db->prepare('
                INSERT INTO room_equipment (room_id, equipment_id, quantity) VALUES (?, ?, ?)
                ON CONFLICT(room_id, equipment_id) DO UPDATE SET quantity = excluded.quantity
            ');
            $stmt->execute(array($roomId, $equipmentId, $qty));
        }
    }
}
