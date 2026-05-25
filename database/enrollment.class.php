<?php

declare(strict_types=1);

class Enrollment
{
    public static function enroll(PDO $db, int $memberId, int $sessionId): string
    {
        $stmt = $db->prepare('
            SELECT status FROM class_enrollments
            WHERE member_id = ? AND class_session_id = ? AND status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $existing = $stmt->fetch();
        if ($existing) return $existing['status'];

        $stmt = $db->prepare('
            SELECT cs.capacity,
                   (SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = cs.id AND status = \'enrolled\') AS enrolled
            FROM class_sessions cs WHERE cs.id = ?
        ');
        $stmt->execute(array($sessionId));
        $row = $stmt->fetch();
        if (!$row) return 'error';

        if ((int)$row['enrolled'] < (int)$row['capacity']) {
            $stmt = $db->prepare('INSERT INTO class_enrollments (member_id, class_session_id, status) VALUES (?, ?, \'enrolled\')');
            $stmt->execute(array($memberId, $sessionId));
            return 'enrolled';
        }

        $stmt = $db->prepare('SELECT COUNT(*) FROM class_enrollments WHERE class_session_id = ? AND status = \'waitlist\'');
        $stmt->execute(array($sessionId));
        $pos = (int)$stmt->fetchColumn() + 1;

        $stmt = $db->prepare('INSERT INTO class_enrollments (member_id, class_session_id, status, waitlist_position) VALUES (?, ?, \'waitlist\', ?)');
        $stmt->execute(array($memberId, $sessionId, $pos));
        return 'waitlist';
    }

    public static function cancel(PDO $db, int $memberId, int $sessionId): void
    {
        $stmt = $db->prepare('UPDATE class_enrollments SET status = \'cancelled\' WHERE member_id = ? AND class_session_id = ?');
        $stmt->execute(array($memberId, $sessionId));
    }

    public static function getStatusForWeek(PDO $db, int $memberId, string $mondayDate): array
    {
        $sundayDate = date('Y-m-d', strtotime($mondayDate . ' +6 days'));
        $stmt = $db->prepare('
            SELECT ce.class_session_id, ce.status
            FROM class_enrollments ce
            JOIN class_sessions cs ON ce.class_session_id = cs.id
            WHERE ce.member_id = ?
              AND cs.start_time >= ? AND cs.start_time <= ?
              AND ce.status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $mondayDate . ' 00:00:00', $sundayDate . ' 23:59:59'));

        $result = array();
        while ($row = $stmt->fetch()) {
            $result[(int)$row['class_session_id']] = $row['status'];
        }
        return $result;
    }

    public static function getStatusForSession(PDO $db, int $memberId, int $sessionId): ?string
    {
        $stmt = $db->prepare('
            SELECT status FROM class_enrollments
            WHERE member_id = ? AND class_session_id = ? AND status != \'cancelled\'
        ');
        $stmt->execute(array($memberId, $sessionId));
        $row = $stmt->fetch();
        return $row ? $row['status'] : null;
    }
}
